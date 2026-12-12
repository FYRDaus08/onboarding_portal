<?php

namespace App\Http\Controllers;

use App\Models\Accessory;
use App\Models\Device;
use App\Models\DeviceHandover;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DeviceHandoverController extends Controller
{
    private const CONDITIONS = ['New', 'Good', 'Fair'];

    // Admin sees all handovers; an employee sees only their own
    public function index(Request $request)
    {
        $user = $request->user();

        $handovers = DeviceHandover::with(['employee', 'device'])
            ->when($user->role !== 'admin', fn ($q) => $q->where('employee_id', $user->id))
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('employee', fn ($e) => $e->where('name', 'like', "%{$search}%"))
                      ->orWhereHas('device', fn ($d) => $d->where('asset_tag', 'like', "%{$search}%")
                                                           ->orWhere('serial_no', 'like', "%{$search}%"));
                });
            })
            ->when($request->state, function ($query, $state) {
                match ($state) {
                    'pending'  => $query->whereNull('acknowledged_at'),
                    'active'   => $query->whereNotNull('acknowledged_at')->whereNull('return_date'),
                    'returned' => $query->whereNotNull('return_date'),
                    default    => null,
                };
            })
            ->latest('handover_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('handovers.index', ['handovers' => $handovers]);
    }

    public function create()
    {
        return view('handovers.create', [
            'handover'    => null,
            'employees'   => User::where('role', 'employee')->orderBy('name')->get(),
            'devices'     => Device::where('status', 'available')->orderBy('asset_tag')->get(),
            'accessories' => Accessory::orderBy('name')->get(),
            'conditions'  => self::CONDITIONS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id'   => ['required', Rule::exists('users', 'id')->where('role', 'employee')],
            'device_id'     => ['required', Rule::exists('devices', 'id')->where('status', 'available')],
            'handover_date' => ['required', 'date'],
            'condition'     => ['required', Rule::in(self::CONDITIONS)],
            'notes'         => ['nullable', 'string', 'max:1000'],
            'accessories'   => ['nullable', 'array'],
            'accessories.*' => ['exists:accessories,id'],
        ]);

        DB::transaction(function () use ($request, $data) {
            $handover = DeviceHandover::create([
                'employee_id'   => $data['employee_id'],
                'device_id'     => $data['device_id'],
                'handover_date' => $data['handover_date'],
                'condition'     => $data['condition'],
                'notes'         => $data['notes'] ?? null,
                'issued_by'     => $request->user()->id,
            ]);
            $handover->accessories()->sync($data['accessories'] ?? []);
            Device::whereKey($data['device_id'])->update(['status' => 'assigned']);
        });

        return redirect()->route('handovers.index')->with('status', 'Handover recorded.');
    }

    public function show(Request $request, DeviceHandover $handover)
    {
        $this->authorizeAccess($request, $handover);

        return view('handovers.show', [
            'handover' => $handover->load(['employee', 'issuer', 'device', 'accessories']),
        ]);
    }

    public function edit(DeviceHandover $handover)
    {
        return view('handovers.edit', [
            'handover'    => $handover->load('accessories'),
            'accessories' => Accessory::orderBy('name')->get(),
            'conditions'  => self::CONDITIONS,
        ]);
    }

    public function update(Request $request, DeviceHandover $handover)
    {
        $data = $request->validate([
            'handover_date' => ['required', 'date'],
            'condition'     => ['required', Rule::in(self::CONDITIONS)],
            'notes'         => ['nullable', 'string', 'max:1000'],
            'return_date'   => ['nullable', 'date', 'after_or_equal:handover_date'],
            'accessories'   => ['nullable', 'array'],
            'accessories.*' => ['exists:accessories,id'],
        ]);

        DB::transaction(function () use ($handover, $data) {
            $handover->update([
                'handover_date' => $data['handover_date'],
                'condition'     => $data['condition'],
                'notes'         => $data['notes'] ?? null,
                'return_date'   => $data['return_date'] ?? null,
            ]);
            $handover->accessories()->sync($data['accessories'] ?? []);

            // Returning the laptop frees the device; clearing the return date assigns it again
            if ($handover->wasChanged('return_date')) {
                $handover->device()->update([
                    'status' => $handover->return_date ? 'available' : 'assigned',
                ]);
            }
        });

        return redirect()->route('handovers.index')->with('status', 'Handover updated.');
    }

    public function destroy(DeviceHandover $handover)
    {
        DB::transaction(function () use ($handover) {
            if (! $handover->return_date) {
                $handover->device()->update(['status' => 'available']);
            }
            $handover->delete(); // accessory links are removed by the cascade
        });

        return redirect()->route('handovers.index')->with('status', 'Handover deleted.');
    }

    // Employee confirms they received the laptop
    public function acknowledge(Request $request, DeviceHandover $handover)
    {
        abort_unless($handover->employee_id === $request->user()->id, 403);

        if (! $handover->acknowledged_at) {
            $handover->update(['acknowledged_at' => now()]);
        }

        return back()->with('status', 'Receipt acknowledged. Thank you.');
    }

    public function pdf(Request $request, DeviceHandover $handover)
    {
        $this->authorizeAccess($request, $handover);
        $handover->load(['employee', 'issuer', 'device', 'accessories']);

        return Pdf::loadView('handovers.pdf', ['handover' => $handover])
            ->download('handover-' . $handover->id . '.pdf');
    }

    // Admin may view anything; an employee only their own record
    private function authorizeAccess(Request $request, DeviceHandover $handover): void
    {
        abort_unless(
            $request->user()->role === 'admin' || $handover->employee_id === $request->user()->id,
            403
        );
    }
}