<?php

namespace App\Http\Controllers;

use App\Models\Basket;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Basket $basket)
    {
        $item = $basket->items()->get();
        return response()->json($item,200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Basket $basket)
    {
        // if($basket->status === 'checked_out'){
        //     return response()->json(['messages'=>'keranjang yang sudah dicheckout tidak bisa dirubah'],422);
        // }
        abort_if($basket->status === 'checked_out',422,'keranjang yang sudah dicheckout tidak bisa dirubah');
        $validated = $request->validate([
            'name'=>'string|required|max:100',
            'qty'=>'numeric|min:1',
            'price'=>'numeric|required|min:1'
        ]);
        $item = $basket->items()->create($validated);
        return response()->json($item,200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        return response()->json($item,200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        // if($basket->status === 'checked_out'){
        //     return response()->json(['messages'=>'keranjang yang sudah dicheckout tidak bisa dirubah'],422);
        // }
        abort_if($item->basket->status === 'checked_out',422,'keranjang yang sudah dicheckout tidak bisa dirubah');
        $validated = $request->validate([
            'name'=>'sometimes|string|required|max:100',
            'qty'=>'numeric|min:1',
            'price'=>'sometimes|numeric|required|min:1'
        ]);
        $item->update($validated);
        return response()->json($item,201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        abort_if($item->basket->status === 'checked_out',422,'keranjang yang sudah dicheckout tidak bisa dihapus');
        $item->delete();
        return response()->json(null,204);
    }
}
