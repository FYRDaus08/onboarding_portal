<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\DeviceHandover;
use App\Models\IssueReport;
use App\Models\KbArticle;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            // One query for all device counts
            $byStatus = Device::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

            // Each card: [label, number, page it links to]
            $cards = [
                ['Total devices', $byStatus->sum(), route('devices.index')],
                ['Available', $byStatus['available'] ?? 0, route('devices.index', ['status' => 'available'])],
                ['Assigned', $byStatus['assigned'] ?? 0, route('devices.index', ['status' => 'assigned'])],
                ['In repair', $byStatus['repair'] ?? 0, route('devices.index', ['status' => 'repair'])],
                ['Open issues', IssueReport::where('status', 'open')->count(), route('issues.index', ['status' => 'open'])],
                ['Issues in progress', IssueReport::where('status', 'in_progress')->count(), route('issues.index', ['status' => 'in_progress'])],
                ['Resolved issues', IssueReport::where('status', 'resolved')->count(), route('issues.index', ['status' => 'resolved'])],
                ['Awaiting acknowledgement', DeviceHandover::whereNull('acknowledged_at')->whereNull('return_date')->count(), route('handovers.index', ['state' => 'pending'])],
            ];

            return view('dashboard', [
                'cards'           => $cards,
                'recentIssues'    => IssueReport::with(['user', 'device'])->latest()->take(5)->get(),
                'recentHandovers' => DeviceHandover::with(['employee', 'device'])->latest()->take(5)->get(),
            ]);
        }

        // Employee view
        $handovers = DeviceHandover::with('device')
            ->where('employee_id', $user->id)
            ->whereNull('return_date')
            ->latest()
            ->get();

        return view('dashboard', [
            'handovers'    => $handovers,
            'pendingAck'   => $handovers->whereNull('acknowledged_at'),
            'openIssues'   => IssueReport::where('user_id', $user->id)->where('status', '!=', 'resolved')->count(),
            'latestGuides' => KbArticle::with('category')->where('status', 'published')->latest()->take(4)->get(),
        ]);
    }
}