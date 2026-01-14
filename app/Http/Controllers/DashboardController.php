<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\Tiket;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Get statistics
        $totalEvents = Event::count();
        $totalCategories = Kategori::count();
        $activeEvents = Event::whereDate('tanggal', '>=', now())->count();
        $totalTickets = Tiket::count();

        // Get recent events
        $recentEvents = Event::with(['kategori', 'tikets'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('pages.admin.dashboard', compact(
            'totalEvents',
            'totalCategories',
            'activeEvents',
            'totalTickets',
            'recentEvents'
        ));
    }
}