<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\DeviceHandover;
use App\Models\IssueCategory;
use App\Models\IssueReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IssueReportController extends Controller
{
    private const PRIORITIES = ['low', 'medium', 'high'];
    private const STATUSES = ['open', 'in_progress', 'resolved'];

    // Admin sees all reports; an employee sees only their own
    public function index(Request $request)
    {
        $user = $request->user();

        $issues = IssueReport::with(['user', 'device', 'category'])
            ->when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('device', fn ($d) => $d->where('asset_tag', 'like', "%{$search}%"));
                });
            })
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->priority, fn ($q, $v) => $q->where('priority', $v))
            ->when($request->category, fn ($q, $v) => $q->where('category_id', $v))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('issues.index', [
            'issues'     => $issues,
            'categories' => IssueCategory::orderBy('name')->get(),
            'statuses'   => self::STATUSES,
            'priorities' => self::PRIORITIES,
        ]);
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->role === 'employee', 403);

        return view('issues.create', $this->formData($request->user()));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user->role === 'employee', 403);

        $data = $request->validate([
            // The device must be one currently assigned to this employee
            'device_id'   => ['required', Rule::in($this->myDevices($user)->pluck('id')->all())],
            'category_id' => ['required', 'exists:issue_categories,id'],
            'title'       => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'priority'    => ['required', Rule::in(self::PRIORITIES)],
        ]);

        IssueReport::create($data + ['user_id' => $user->id, 'status' => 'open']);

        return redirect()->route('issues.index')->with('status', 'Issue reported. IT will review it.');
    }

    public function show(Request $request, IssueReport $issue)
    {
        $this->authorizeView($request, $issue);

        return view('issues.show', ['issue' => $issue->load(['user', 'device', 'category'])]);
    }

    public function edit(Request $request, IssueReport $issue)
    {
        $this->authorizeView($request, $issue);

        if (! $this->canEmployeeModify($request->user(), $issue) && $request->user()->role !== 'admin') {
            return redirect()->route('issues.show', $issue)
                ->with('error', 'This report is already being handled and can no longer be edited.');
        }

        return view('issues.edit', array_merge($this->formData($request->user()), [
            'issue'    => $issue->load(['user', 'device', 'category']),
            'statuses' => self::STATUSES,
        ]));
    }

    public function update(Request $request, IssueReport $issue)
    {
        $user = $request->user();
        $this->authorizeView($request, $issue);

        if ($user->role === 'admin') {
            $data = $request->validate([
                'status'     => ['required', Rule::in(self::STATUSES)],
                'priority'   => ['required', Rule::in(self::PRIORITIES)],
                'resolution' => ['nullable', 'string', 'max:2000', 'required_if:status,resolved'],
            ]);
        } else {
            abort_unless($this->canEmployeeModify($user, $issue), 403);

            $data = $request->validate([
                'category_id' => ['required', 'exists:issue_categories,id'],
                'title'       => ['required', 'string', 'max:150'],
                'description' => ['required', 'string', 'max:2000'],
                'priority'    => ['required', Rule::in(self::PRIORITIES)],
            ]);
        }

        $issue->update($data);

        return redirect()->route('issues.show', $issue)->with('status', 'Report updated.');
    }

    public function destroy(Request $request, IssueReport $issue)
    {
        $user = $request->user();
        abort_unless($user->role === 'admin' || $this->canEmployeeModify($user, $issue), 403);

        $issue->delete();

        return redirect()->route('issues.index')->with('status', 'Report deleted.');
    }

    // Laptops currently assigned to this employee (handover not yet returned)
    private function myDevices(User $user)
    {
        return Device::whereIn(
            'id',
            DeviceHandover::where('employee_id', $user->id)->whereNull('return_date')->select('device_id')
        )->orderBy('asset_tag')->get();
    }

    private function formData(User $user): array
    {
        return [
            'issue'      => null,
            'devices'    => $user->role === 'employee' ? $this->myDevices($user) : collect(),
            'categories' => IssueCategory::orderBy('name')->get(),
            'priorities' => self::PRIORITIES,
        ];
    }

    // Admin may view anything; an employee only their own report
    private function authorizeView(Request $request, IssueReport $issue): void
    {
        abort_unless(
            $request->user()->role === 'admin' || $issue->user_id === $request->user()->id,
            403
        );
    }

    // Owner may change or delete a report only while it is still open
    private function canEmployeeModify(User $user, IssueReport $issue): bool
    {
        return $issue->user_id === $user->id && $issue->status === 'open';
    }
}