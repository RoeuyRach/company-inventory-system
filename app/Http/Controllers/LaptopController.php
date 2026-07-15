<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use App\Models\Center;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class LaptopController extends Controller
{
    public function index(Request $request)
    {
        $query = Laptop::query();

        // 🔍 Standard textual filtering
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('tag_number', 'LIKE', '%' . $search . '%')
                  ->orWhere('brand', 'LIKE', '%' . $search . '%')
                  ->orWhere('model', 'LIKE', '%' . $search . '%');
            });
        }

        // 🎯 RLC Shortcode Filter based on Center Dropdown Choice
        if ($request->filled('center_id')) {
            $center = Center::find($request->center_id);
            if ($center) {
                // Strips spaces and matches the center shorthand code in the string column
                $query->where('rlc', 'LIKE', '%' . trim($center->code) . '%');
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('rlc')) {
            $query->where('rlc', $request->rlc);
        }

        // Dropdown options data pipelines
        $centers = Center::all();
        $statuses = Laptop::select('status')->whereNotNull('status')->distinct()->pluck('status');
        $rlcs = Laptop::whereNotNull('rlc')->distinct()->pluck('rlc');
        
        $laptops = $query->paginate(50);

        return view('laptops.index', compact('laptops', 'centers', 'statuses', 'rlcs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tag_number' => 'required|string|max:255|unique:laptops,tag_number',
            'brand'      => 'required|string|max:255',
            'model'      => 'nullable|string|max:255',
            'condition'  => 'required|string|max:255',
            'status'     => 'required|string|max:255',
            'center_id'  => 'nullable|exists:centers,id',
            'rlc'        => 'nullable|string|max:255', 
            'remark'     => 'nullable|string',
        ]);

        // ⚡ Auto-Map structural Center ID reference if RLC text is passed
        if (!empty($validated['rlc']) && empty($validated['center_id'])) {
            $validated['center_id'] = $this->resolveCenterIdFromRlc($validated['rlc']);
        }

        $laptop = Laptop::create($validated);

        // 🟢 CREATE LOG TRIGGER
        AuditLog::create([
            'module'  => 'Laptops',
            'action'  => 'CREATE',
            'user_id' => auth()->id(),
            'details' => "Registered asset unit {$laptop->tag_number} ({$laptop->brand} {$laptop->model}) in '{$laptop->condition}' condition allocated to RLC: " . ($laptop->rlc ?? 'Warehouse Pool')
        ]);

        return redirect()
            ->route('laptops.index')
            ->with('success', 'Laptop added successfully.');
    }

    public function edit($id)
    {
        return redirect()->route('laptops.index');
    }

public function update(Request $request, $id)
    {
        $laptop = Laptop::findOrFail($id);

        // 1. Validate form fields (Added 'rlc' as optional since it updates via dropdown sync)
        $validated = $request->validate([
            'tag_number' => 'required|string|max:255',
            'brand'      => 'required|string|max:255',
            'model'      => 'nullable|string|max:255',
            'condition'  => 'required|string|max:255',
            'status'     => 'required|string|max:255',
            'center_id'  => 'nullable|exists:centers,id',
            'rlc'        => 'nullable|string|max:255',
            'remark'     => 'nullable|string',
        ]);

        // 2. 🔄 TWO-WAY SYNC: Check what was changed to keep charts and relations identical
        if (!empty($validated['center_id'])) {
            // Dropdown was selected -> Find center code and sync it to RLC for charts
            $center = Center::find($validated['center_id']);
            if ($center) {
                $validated['rlc'] = strtoupper(trim($center->code));
            }
        } elseif (!empty($validated['rlc'])) {
            // Raw text fallback -> Resolve center relation backwards
            $validated['center_id'] = $this->resolveCenterIdFromRlc($validated['rlc']);
        } else {
            // If completely unassigned, mark it clearly so charts aren't broken
            $validated['rlc'] = 'Storage';
        }

        // 3. Update data rows safely
        $laptop->update($validated);

        // 4. Update Audit log tracking trigger
        AuditLog::create([
            'module'  => 'Laptops',
            'action'  => 'UPDATE',
            'user_id' => auth()->id(),
            'details' => "Updated profile parameters for asset tag {$laptop->tag_number}. Current RLC Location: " . ($laptop->rlc ?? 'Warehouse') . " | Status: {$laptop->status}."
        ]);

        return redirect()
            ->route('laptops.index')
            ->with('success', 'Laptop updated successfully and dashboard charts synced.');
    }
    public function destroy($id)
    {
        $laptop = Laptop::findOrFail($id);
        $tagNumber = $laptop->tag_number;
        
        $laptop->delete();

        AuditLog::create([
            'module'  => 'Laptops',
            'action'  => 'DELETE',
            'user_id' => auth()->id(),
            'details' => "Purged asset registration data row for unit tag number: {$tagNumber}."
        ]);

        return redirect()
            ->route('laptops.index')
            ->with('success', 'Laptop deleted successfully.');
    }

    public function show($id)
    {
        $laptop = Laptop::with('center')->findOrFail($id);
       
        return view('laptops.show', compact('laptop'));
    }

    /**
     * Internal helper to extract structural center codes out of RLC string fields
     */
    private function resolveCenterIdFromRlc(?string $rlcString): ?int
    {
        if (!$rlcString) return null;

        // Extract first continuous letters string grouping (e.g. "CTEC 1" -> "CTEC")
        preg_match('/^[A-Za-z\s]+/i', trim($rlcString), $matches);
        
        if (!empty($matches[0])) {
            $cleanCode = trim($matches[0]);
            $center = Center::where('code', $cleanCode)->first();
            if ($center) {
                return $center->id;
            }
        }

        return null;
    }
}