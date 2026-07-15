<?php

namespace App\Http\Controllers;

use App\Models\InventoryStock;
use App\Models\ItemCategory;
use App\Models\Center;
use Illuminate\Http\Request;

class InventoryStockController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('item_category_id');
        $centerId = $request->input('center_id');

        $stocks = InventoryStock::with(['category', 'center'])
            ->when($search, function ($query, $search) {
                $query->where('item_name', 'like', "%{$search}%")
                      ->orWhere('sku_or_tag', 'like', "%{$search}%");
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('item_category_id', $categoryId);
            })
            ->when($centerId, function ($query, $centerId) {
                $query->where('center_id', $centerId);
            })
            ->orderBy('item_name', 'asc')
            ->paginate(50)
            ->withQueryString();

        $categories = ItemCategory::all();
        $centers = Center::orderBy('name', 'asc')->get();

        return view('inventory.index', compact('stocks', 'categories', 'centers'));
    }
}