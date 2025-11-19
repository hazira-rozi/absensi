<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Presence;

class PresenceAdminController extends Controller
{
    /**
     * Show all presence records.
     */
    public function index()
    {
        $presences = Presence::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.presences.index', compact('presences'));
    }

    /**
     * Show detail of one record.
     */
    public function show($id)
    {
        $presence = Presence::with('user')->findOrFail($id);
        return view('admin.presences.show', compact('presence'));
    }
}
