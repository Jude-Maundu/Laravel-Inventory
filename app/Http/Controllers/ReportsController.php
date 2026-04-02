<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Assignment;
use App\Models\Repair;
use App\Models\ActivityLog;
use App\Models\Checklist;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function index()
    {
        $statuses = [
            "Available", "Assigned", "In Use", "Under Inspection",
            "Cleaning", "Cleaned", "Under Repair", "Repaired", "Damaged", "Irreparable"
        ];

        $itemsByStatus = [];
        foreach ($statuses as $status) {
            $itemsByStatus[$status] = Item::where("status", $status)->count();
        }

        $damagedItems = Item::where("status", "Damaged")->get();
        $underRepairItems = Item::where("status", "Under Repair")->get();
        $assignedItems = Item::whereNotNull("assigned_to")->get();

        return view("reports.index", compact("itemsByStatus", "damagedItems", "underRepairItems", "assignedItems"));
    }

    public function inventoryReport(Request $request)
    {
        $items = Item::all();
        return view("reports.inventory", compact("items"));
    }

    public function assignmentsReport(Request $request)
    {
        $assignments = Assignment::with("item")->get();
        return view("reports.assignments", compact("assignments"));
    }

    public function repairsReport(Request $request)
    {
        $repairs = Repair::with("item")->get();
        $totalEstimated = $repairs->sum("estimated_cost");
        $totalActual = $repairs->where("status", "Completed")->sum("actual_cost");
        return view("reports.repairs", compact("repairs", "totalEstimated", "totalActual"));
    }

    public function activityReport(Request $request)
    {
        $activities = ActivityLog::with("item")->orderBy("created_at", "desc")->limit(100)->get();
        return view("reports.activity", compact("activities"));
    }

    public function inventoryReportPdf(Request $request)
    {
        $items = Item::all();
        $pdf = Pdf::loadView('reports.inventory_pdf', compact('items'));
        return $pdf->download('inventory_report.pdf');
    }

    public function assignmentsReportPdf(Request $request)
    {
        $assignments = Assignment::with("item")->get();
        $pdf = Pdf::loadView('reports.assignments_pdf', compact('assignments'));
        return $pdf->download('assignments_report.pdf');
    }

    public function repairsReportPdf(Request $request)
    {
        $repairs = Repair::with("item")->get();
        $totalEstimated = $repairs->sum("estimated_cost");
        $totalActual = $repairs->where("status", "Completed")->sum("actual_cost");
        $pdf = Pdf::loadView('reports.repairs_pdf', compact('repairs', 'totalEstimated', 'totalActual'));
        return $pdf->download('repairs_report.pdf');
    }

    public function activityReportPdf(Request $request)
    {
        $activities = ActivityLog::with("item")->orderBy("created_at", "desc")->limit(100)->get();
        $pdf = Pdf::loadView('reports.activity_pdf', compact('activities'));
        return $pdf->download('activity_report.pdf');
    }
}
