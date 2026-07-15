<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use App\Models\Maintenance;
use App\Models\AuditLog; // 🟢 Imported the AuditLog model
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $maintenances = Maintenance::with('laptop')
            ->latest()
            ->paginate(15);

        $laptops = Laptop::orderBy('tag_number')->get();

        return view('maintenances.index', compact(
            'maintenances',
            'laptops'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'laptop_id' => 'required|exists:laptops,id',
            'maintenance_date' => 'required|date',
            'issue' => 'required|string',
            'action_taken' => 'nullable|string',
            'cost' => 'nullable|numeric',
            'technician' => 'nullable|string',
            'status' => 'required|string',
            'remark' => 'nullable|string',
        ]);

        $maintenance = Maintenance::create($validated);
        $laptop = Laptop::find($validated['laptop_id']);

        // Update laptop status based on maintenance state
        if ($validated['status'] == 'Pending') {
            $laptop->update(['status' => 'Broken']);
        }

        if ($validated['status'] == 'Repairing') {
            $laptop->update(['status' => 'Under Repair']);
        }

        if ($validated['status'] == 'Completed') {
            $laptop->update(['status' => 'Storage - CTEP']);
        }

        // 🟢 CREATE LOG TRIGGER
        AuditLog::create([
            'module'  => 'Maintenance',
            'action'  => 'CREATE',
            'user_id' => auth()->id(),
            'details' => "Reported issue for asset {$laptop->tag_number}. Status set to '{$validated['status']}' (Laptop moved to '{$laptop->status}'). Issue: {$validated['issue']}."
        ]);

        return back()->with('success', 'Maintenance record created.');
    }

    public function update(Request $request, Maintenance $maintenance)
    {
        $validated = $request->validate([
            'maintenance_date' => 'required|date',
            'issue' => 'required|string',
            'action_taken' => 'nullable|string',
            'cost' => 'nullable|numeric',
            'technician' => 'nullable|string',
            'status' => 'required|string',
            'remark' => 'nullable|string',
        ]);

        $maintenance->update($validated);
        $laptop = $maintenance->laptop;

        // Update laptop status based on maintenance state
        if ($validated['status'] == 'Pending') {
            $laptop->update(['status' => 'Broken']);
        }

        if ($validated['status'] == 'Repairing') {
            $laptop->update(['status' => 'Under Repair']);
        }

        if ($validated['status'] == 'Completed') {
            $laptop->update(['status' => 'Storage - CTEP']);
        }

        // 🔵 UPDATE LOG TRIGGER
        AuditLog::create([
            'module'  => 'Maintenance',
            'action'  => 'UPDATE',
            'user_id' => auth()->id(),
            'details' => "Updated maintenance record for asset {$laptop->tag_number}. Maintenance Status: '{$validated['status']}' | Technician: " . ($validated['technician'] ?? 'None') . " | Cost: \$" . ($validated['cost'] ?? '0.00') . "."
        ]);

        return back()->with('success', 'Maintenance updated.');
    }

    public function destroy(Maintenance $maintenance)
    {
        $laptop = $maintenance->laptop;
        $tagNumber = $laptop ? $laptop->tag_number : 'Unknown Asset';
        $issueSummary = \Illuminate\Support\Str::limit($maintenance->issue, 30);

        $maintenance->delete();

        // 🔴 DELETE LOG TRIGGER
        AuditLog::create([
            'module'  => 'Maintenance',
            'action'  => 'DELETE',
            'user_id' => auth()->id(),
            'details' => "Removed maintenance ticket record history for asset tag {$tagNumber} (Issue: '{$issueSummary}')."
        ]);

        return back()->with('success', 'Maintenance deleted.');
    }
}