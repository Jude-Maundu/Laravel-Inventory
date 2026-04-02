<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use App\Models\Item;
use Illuminate\Http\Request;

class RepairsController extends Controller
{
    public function index(Request $request)
    {
        $query = Repair::with("item");

        if ($search = $request->get("search")) {
            $query->whereHas("item", function ($q) use ($search) {
                $q->where("name", "like", "%{$search}%");
            });
        }

        if ($status = $request->get("status")) {
            $query->where("status", $status);
        }

        $repairs = $query->orderBy("created_at", "desc")->paginate(15);
        
        return view("repairs.index", compact("repairs"));
    }

    public function create()
    {
        $items = Item::whereIn("status", ["Damaged", "Under Repair"])->get();
        return view("repairs.create", compact("items"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "item_id" => "required|exists:items,id",
            "repair_type" => "nullable|string|in:Scheduled,Emergency",
            "description" => "required|string",
            "estimated_cost" => "nullable|numeric|min:0",
            "technician_name" => "nullable|string|max:255",
            "notes" => "nullable|string",
        ]);

        $item = Item::findOrFail($validated["item_id"]);

        $repair = Repair::create([
            "item_id" => $validated["item_id"],
            "repair_type" => $validated["repair_type"] ?? "Scheduled",
            "description" => $validated["description"],
            "estimated_cost" => $validated["estimated_cost"] ?? null,
            "technician_name" => $validated["technician_name"] ?? null,
            "notes" => $validated["notes"] ?? null,
            "status" => "Pending",
        ]);

        $item->update([
            "status" => "Under Repair",
            "last_updated_by" => session("current_user_role", "Admin"),
            "last_updated_at" => now(),
        ]);

        $item->activityLogs()->create([
            "action" => "sent_for_repair",
            "description" => "Item sent for repair: " . $validated["description"],
            "user_id" => session("current_user_role", "Admin"),
        ]);

        return redirect()->route("repairs.index")->with("success", "Repair record created successfully.");
    }

    public function show(string $id)
    {
        $repair = Repair::with("item")->findOrFail($id);
        return view("repairs.show", compact("repair"));
    }

    public function edit(string $id)
    {
        $repair = Repair::findOrFail($id);
        $items = Item::all();
        return view("repairs.edit", compact("repair", "items"));
    }

    public function update(Request $request, string $id)
    {
        $repair = Repair::findOrFail($id);

        $validated = $request->validate([
            "repair_type" => "nullable|string|in:Scheduled,Emergency",
            "description" => "required|string",
            "estimated_cost" => "nullable|numeric|min:0",
            "actual_cost" => "nullable|numeric|min:0",
            "status" => "required|string|in:Pending,In Progress,Completed,Cancelled",
            "technician_name" => "nullable|string|max:255",
            "notes" => "nullable|string",
        ]);

        $repair->update($validated);

        if ($validated["status"] === "Completed") {
            $repair->update(["completed_at" => now()]);
            $repair->item->update([
                "status" => "Repaired",
                "last_updated_by" => session("current_user_role", "Admin"),
                "last_updated_at" => now(),
            ]);
        }

        return redirect()->route("repairs.index")->with("success", "Repair updated successfully.");
    }

    public function destroy(string $id)
    {
        $repair = Repair::findOrFail($id);
        $repair->delete();

        return redirect()->route("repairs.index")->with("success", "Repair record deleted successfully.");
    }
}
