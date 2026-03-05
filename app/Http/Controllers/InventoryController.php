<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::latest()->paginate(10);
        return view('inventory.index', compact('inventories'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'category' => 'required|max:100',
            'quantity' => 'required|integer|min:0',
            'location' => 'required|max:255',
            'purchase_date' => 'nullable|date',
            'price' => 'nullable|numeric|min:0',
            'notes' => 'nullable'
        ]);

        Inventory::create($validated);
        return redirect()->route('inventory.index')->with('success', 'Item berhasil ditambahkan!');
    }

    public function edit(Inventory $inventory)
    {
        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'category' => 'required|max:100',
            'quantity' => 'required|integer|min:0',
            'location' => 'required|max:255',
            'purchase_date' => 'nullable|date',
            'price' => 'nullable|numeric|min:0',
            'notes' => 'nullable'
        ]);

        $inventory->update($validated);
        return redirect()->route('inventory.index')->with('success', 'Item berhasil diupdate!');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventory.index')->with('success', 'Item berhasil dihapus!');
    }
}
