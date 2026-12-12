<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class DeviceController extends Controller
{
    private const STATUSES = ['available', 'assigned', 'repair', 'retired'];

    // List all devices, with search and status filter
    public function index(Request $request)
    {
        $devices = Device::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('asset_tag', 'like', "%{$search}%")
                      ->orWhere('serial_no', 'like', "%{$search}%")
                      ->orWhere('model', 'like', "%{$search}%");
                });
            })
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('devices.index', ['devices' => $devices, 'statuses' => self::STATUSES]);
    }

    public function create()
    {
        return view('devices.create', ['statuses' => self::STATUSES]);
    }

    public function store(Request $request)
    {
        Device::create($this->validated($request));

        return redirect()->route('devices.index')->with('status', 'Device added.');
    }

    public function show(Device $device)
    {
        return view('devices.show', ['device' => $device]);
    }

    public function edit(Device $device)
    {
        return view('devices.edit', ['device' => $device, 'statuses' => self::STATUSES]);
    }

    public function update(Request $request, Device $device)
    {
        $device->update($this->validated($request, $device));

        return redirect()->route('devices.index')->with('status', 'Device updated.');
    }

    public function destroy(Device $device)
    {
        try {
            $device->delete();
        } catch (QueryException $e) {
            // A device already used in a handover or issue report cannot be deleted
            return redirect()->route('devices.index')
                ->with('error', 'This device is linked to other records and cannot be deleted.');
        }

        return redirect()->route('devices.index')->with('status', 'Device deleted.');
    }

    // Shared validation rules for create and update
    private function validated(Request $request, ?Device $device = null): array
    {
        return $request->validate([
            'asset_tag'    => ['required', 'string', 'max:50', Rule::unique('devices')->ignore($device)],
            'serial_no'    => ['required', 'string', 'max:100', Rule::unique('devices')->ignore($device)],
            'brand'        => ['required', 'string', 'max:100'],
            'model'        => ['required', 'string', 'max:100'],
            'os'           => ['nullable', 'string', 'max:100'],
            'status'       => ['required', Rule::in(self::STATUSES)],
            'warranty_end' => ['nullable', 'date'],
        ]);
    }
}
