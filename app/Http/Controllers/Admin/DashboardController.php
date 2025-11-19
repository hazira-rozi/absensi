<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $presences = Presence::with('user')
            ->whereDate('date', $today)
            ->orderBy('arrived_at')
            ->get();

        $total = $presences->count();
        $arrived = $presences->whereNotNull('arrived_at')->count();
        $left = $presences->whereNotNull('left_at')->count();

        return view('admin.dashboard', compact('presences', 'total', 'arrived', 'left', 'today'));
    }
}
