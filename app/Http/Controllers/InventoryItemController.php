<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\AuditLog; // 🟢 Imported the AuditLog model
use Illuminate\Http\Request;

class InventoryItemController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryItem::query();

        if ($request->filled('search')) {
            $query->where('item_name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $inventoryItems = $query->latest()->paginate(10);
        
        $stats = [
            'books' => InventoryItem::where('category', 'Books')->sum('quantity'),
            'Pens' => InventoryItem::where('category', 'Pens')->sum('quantity'),
            'stationery' => InventoryItem::where('category', 'Stationery')->sum('quantity'),
            'equipment' => InventoryItem::where('category', 'Equipment')->sum('quantity'),
            'total' => InventoryItem::sum('quantity'),
        ];

        return view('inventory.index', compact('inventoryItems', 'stats'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'location' => 'nullable|string|max:255',
            'remark' => 'nullable|string',
        ]);

        $inventoryItem = InventoryItem::create($validated);

        // 🟢 CREATE LOG TRIGGER
        AuditLog::create([
            'module'  => 'Inventory',
            'action'  => 'CREATE',
            'user_id' => auth()->id(),
            'details' => "Added new stock item: {$inventoryItem->item_name} ({$inventoryItem->quantity} {$inventoryItem->unit}) into '{$inventoryItem->category}' category."
        ]);

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Item created successfully.');
    }

    public function show($id)
    {
        $inventory = InventoryItem::findOrFail($id);
        return view('inventory.show', compact('inventory'));
    }

    public function edit($id)
    {
        $inventory = InventoryItem::findOrFail($id);
        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, $id)
    {
        $inventory = InventoryItem::findOrFail($id);

        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category'  => 'required|string|max:255',
            'quantity'  => 'required|integer|min:0',
            'unit'      => 'required|string|max:50',
            'location'  => 'nullable|string|max:255',
            'remark'    => 'nullable|string',
        ]);

        // Capture previous stock balance to explicitly state variations in logs
        $oldQty = $inventory->quantity;
        
        $inventory->update($validated);

        // 🔵 UPDATE LOG TRIGGER
        AuditLog::create([
            'module'  => 'Inventory',
            'action'  => 'UPDATE',
            'user_id' => auth()->id(),
            'details' => "Updated item profile for '{$inventory->item_name}'. Stock volume adjusted from {$oldQty} to {$inventory->quantity} {$inventory->unit}."
        ]);

        return redirect()->route('inventory.index')->with('success', 'Item updated successfully.');
    }

    public function destroy($id)
    {
        $inventory = InventoryItem::findOrFail($id);
        $itemName = $inventory->item_name;
        
        $inventory->delete();

        // 🔴 DELETE LOG TRIGGER
        AuditLog::create([
            'module'  => 'Inventory',
            'action'  => 'DELETE',
            'user_id' => auth()->id(),
            'details' => "Completely dropped inventory registry entry for '{$itemName}' from warehouse stocks."
        ]);

        return redirect()->route('inventory.index')->with('success', 'Item deleted successfully.');
    }
}