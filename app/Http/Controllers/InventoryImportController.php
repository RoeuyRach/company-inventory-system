<?php

namespace App\Http\Controllers;

use App\Models\InventoryStock;
use App\Models\ItemCategory;
use App\Models\Center;
use App\Models\AuditLog; // 🟢 Imported the AuditLog model
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class InventoryImportController extends Controller
{
    public function index()
{
    $categories = ItemCategory::all();
    return view('import.inventory', compact('categories'));
}
    public function show()
    {
        $categories = ItemCategory::all();
        return view('import.inventory', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'item_category_id' => 'required|exists:item_categories,id',
            'file'             => 'required|file|mimes:csv,txt|max:15360',
        ]);

        $categoryId = $request->input('item_category_id');
        $categoryName = ItemCategory::find($categoryId)->name;

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');
        
        // Clean up headers
        $headers = fgetcsv($handle, 1000, ',');
        $headers = array_map(function($header) {
            return strtolower(trim(preg_replace('/[\x00-\x1F\x7F\xEF\xBB\xBF]/', '', $header)));
        }, $headers);

        $importedCount = 0;

        while (($row = fgetcsv($handle, 1000, ',')) !== FALSE) {
            if (empty($row) || !array_filter($row)) continue;

            $data = array_combine($headers, $row);
            
            // Expected CSV format headers: item_name, qty, center_code, condition, status, sku
            $itemName   = isset($data['item_name']) ? trim($data['item_name']) : null;
            $quantity   = isset($data['qty']) ? intval(trim($data['qty'])) : 1;
            $centerCode = isset($data['center_code']) ? trim($data['center_code']) : '';
            $condition  = isset($data['condition']) ? trim($data['condition']) : 'New';
            $status     = isset($data['status']) ? trim($data['status']) : 'in_stock';
            $sku        = isset($data['sku']) ? trim($data['sku']) : null;

            if (empty($itemName)) continue;

            // Resolve location
            $centerId = null;
            if (!empty($centerCode) && !in_array(strtoupper($centerCode), ['NULL', 'X', '-'])) {
                $center = Center::where('code', strtoupper($centerCode))->first();
                if ($center) {
                    $centerId = $center->id;
                }
            }

            // Create or update stock records
            InventoryStock::create([
                'item_category_id' => $categoryId,
                'center_id'        => $centerId,
                'item_name'        => $itemName,
                'sku_or_tag'       => $sku,
                'condition'        => $condition,
                'status'           => $status,
                'quantity'         => $quantity,
            ]);

            $importedCount++;
        }

        fclose($handle);

        // 🟢 CREATE LOG TRIGGER: Capture the bulk import event context
        AuditLog::create([
            'module'  => 'Inventory',
            'action'  => 'CREATE',
            'user_id' => auth()->id(),
            'details' => "Bulk imported {$importedCount} inventory records via CSV parsing engine into the '{$categoryName}' pool allocation."
        ]);

        return redirect()->back()
            ->with('success', "Successfully imported {$importedCount} records into the '{$categoryName}' pool!");
    }
}