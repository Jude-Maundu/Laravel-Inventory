<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $statusFilter = $request->input('status');
        $locationFilter = $request->input('location');

        $query = Item::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%");
        }

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        if ($locationFilter) {
            $query->where('location', $locationFilter);
        }

        $items = $query->orderBy('last_updated_at', 'desc')->paginate(10);

        // Get distinct statuses and locations for filters
        $statuses = ['Available', 'Assigned', 'In Use', 'Under Inspection', 'Cleaning', 'Cleaned', 'Under Repair', 'Repaired', 'Damaged', 'Irreparable'];
        $locations = ['Warehouse', 'Site A', 'Site B'];

        return view('inventory.index', compact('items', 'statuses', 'locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $statuses = ['Available', 'Assigned', 'In Use', 'Under Inspection', 'Cleaning', 'Cleaned', 'Under Repair', 'Repaired', 'Damaged', 'Irreparable'];
        $locations = ['Warehouse', 'Site A', 'Site B'];
        return view('inventory.create', compact('statuses', 'locations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'status' => 'required|in:Available,Assigned,In Use,Under Inspection,Cleaning,Cleaned,Under Repair,Repaired,Damaged,Irreparable',
            'location' => 'required|in:Warehouse,Site A,Site B',
            'assigned_to' => 'nullable|string|max:255',
            'assigned_by' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $validated['last_updated_by'] = session('current_user_role', 'Admin');
        $validated['last_updated_at'] = now();

        $item = Item::create($validated);

        $this->logActivity($item, 'created', "Item created by " . session('current_user_role', 'Admin'));

        return redirect()->route('inventory.index')
            ->with('success', 'Item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = Item::findOrFail($id);
        $activityLogs = $item->activityLogs()->latest()->get();

        return view('inventory.show', compact('item', 'activityLogs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Item::findOrFail($id);
        $statuses = ['Available', 'Assigned', 'In Use', 'Under Inspection', 'Cleaning', 'Cleaned', 'Under Repair', 'Repaired', 'Damaged', 'Irreparable'];
        $locations = ['Warehouse', 'Site A', 'Site B'];

        return view('inventory.edit', compact('item', 'statuses', 'locations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'status' => 'required|in:Available,Assigned,In Use,Under Inspection,Cleaning,Cleaned,Under Repair,Repaired,Damaged,Irreparable',
            'location' => 'required|in:Warehouse,Site A,Site B',
            'assigned_to' => 'nullable|string|max:255',
            'assigned_by' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $validated['last_updated_by'] = session('current_user_role', 'Admin');
        $validated['last_updated_at'] = now();

        $item->update($validated);

        $this->logActivity($item, 'updated', "Item updated by " . session('current_user_role', 'Admin'));

        return redirect()->route('inventory.index')
            ->with('success', 'Item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        $this->logActivity($item, 'deleted', "Item deleted by " . session('current_user_role', 'Admin'));

        return redirect()->route('inventory.index')
            ->with('success', 'Item deleted successfully.');
    }

    /**
     * Change the status of an item with validation.
     */
    public function changeStatus(Request $request, string $id)
    {
        $item = Item::findOrFail($id);
        $newStatus = $request->input('status');

        $validTransitions = [
            'Available' => ['Assigned', 'In Use'],
            'Assigned' => ['In Use', 'Under Inspection'],
            'In Use' => ['Under Inspection', 'Cleaning'],
            'Under Inspection' => ['Cleaning', 'Damaged'],
            'Cleaning' => ['Cleaned'],
            'Cleaned' => ['Available'],
            'Under Repair' => ['Repaired'],
            'Repaired' => ['Available'],
            'Damaged' => ['Under Repair'],
            'Irreparable' => []
        ];

        $currentStatus = $item->status;
        if (!in_array($newStatus, $validTransitions[$currentStatus] ?? [])) {
            return back()->with('error', 'Invalid status transition from ' . $currentStatus . ' to ' . $newStatus);
        }

        // Business rule: damaged items cannot be assigned
        if ($item->status == 'Damaged' && $newStatus == 'Assigned') {
            return back()->with('error', 'Cannot assign a damaged item.');
        }

        $item->update([
            'status' => $newStatus,
            'last_updated_by' => session('current_user_role', 'Admin'),
            'last_updated_at' => now()
        ]);

        $this->logActivity($item, 'status_changed', "Status changed from {$currentStatus} to {$newStatus}");

        return back()->with('success', 'Status changed successfully.');
    }

    /**
     * Assign an item to a user.
     */
    public function assign(Request $request, string $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'assigned_to' => 'required|string|max:255',
        ]);

        // Cannot assign damaged items
        if ($item->status == 'Damaged') {
            return back()->with('error', 'Cannot assign a damaged item.');
        }

        $item->update([
            'assigned_to' => $validated['assigned_to'],
            'assigned_by' => session('current_user_role', 'Admin'),
            'status' => 'Assigned',
            'last_updated_by' => session('current_user_role', 'Admin'),
            'last_updated_at' => now()
        ]);

        $this->logActivity($item, 'assigned', "Assigned to {$validated['assigned_to']}");

        return back()->with('success', 'Item assigned successfully.');
    }

    /**
     * Return an item (set status to Available and clear assignment).
     */
    public function returnItem(string $id)
    {
        $item = Item::findOrFail($id);

        $item->update([
            'status' => 'Available',
            'assigned_to' => null,
            'assigned_by' => null,
            'last_updated_by' => session('current_user_role', 'Admin'),
            'last_updated_at' => now()
        ]);

        $this->logActivity($item, 'returned', 'Item returned to available');

        return back()->with('success', 'Item returned successfully.');
    }

    /**
     * Log activity for an item.
     */
    protected function logActivity(Item $item, string $action, ?string $description = null): void
    {
        ActivityLog::create([
            'item_id' => $item->id,
            'action' => $action,
            'description' => $description,
            'user_id' => session('current_user_role', 'Admin'),
        ]);
    }
}
