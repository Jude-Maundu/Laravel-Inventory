<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $available = Item::where('status', 'Available')->count();
        $damaged = Item::where('status', 'Damaged')->count();
        $underRepair = Item::where('status', 'Under Repair')->count();
        $assigned = Item::where('status', 'Assigned')->count();

        $recentItems = Item::orderBy('last_updated_at', 'desc')->limit(5)->get();

        return view('dashboard.index', compact(
            'totalItems', 'available', 'damaged', 'underRepair', 'assigned', 'recentItems'
        ));
    }
}
