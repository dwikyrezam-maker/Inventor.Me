<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StockMovement;
use App\Models\Item;

class StockMovementController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with(['item', 'user'])
            ->latest()
            ->paginate(10); // <-- Wajib paginate supaya links() berfungsi

        return view('admin.stock_movements.index', compact('movements'));
    }

    public function create()
    {
        $items = Item::all();
        return view('admin.stock_movements.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:in,out',
            'qty' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $item = Item::findOrFail($request->item_id);

        // update stock
        if ($request->type === 'in') {
            $item->stock += $request->qty;
        } else {
            if ($item->stock < $request->qty) {
                return back()->with('error', 'Stok tidak mencukupi');
            }
            $item->stock -= $request->qty;
        }

        $item->save();

        // save movement
        StockMovement::create([
            'item_id' => $item->id,
            'type' => $request->type,
            'quantity' => $request->qty,
            'description' => $request->note,
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.stock_movements.index')
            ->with('success','Data stok berhasil disimpan.');
    }
}
