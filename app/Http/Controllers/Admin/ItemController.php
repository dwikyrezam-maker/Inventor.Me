<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('category')->get();
        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'item_code' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric'
        ]);

        $photo = null;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('items', 'public');
        }

        Item::create([
            'name' => $request->name,
            'item_code' => $request->item_code,
            'description' => $request->description,
            'stock' => $request->stock,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'photo' => $photo,
        ]);

        return redirect()->route('items.index')->with('success', 'Item created!');
    }
    public function pdf()
    {
        $items = Item::with(['category', 'supplier'])->get();

        $pdf = Pdf::loadView('admin.items.pdf', [
            'items' => $items
        ]);

        return $pdf->download('laporan_data_barang.pdf');
    }
}
