<?php

namespace App\Http\Controllers;

use App\Models\Basket;
use Illuminate\Http\Request;

class BasketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $basket = Basket::query()->withCount('items')->get();
        return response()->json($basket,200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'=>'string|required|max:100',
            'note'=>'string|nullable'
        ]);
        $basket = Basket::create($validated);
        return response()->json($basket,200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Basket $basket)
    {
        $basket->load('items');
        $basket->total = $basket->items->sum(fn ($item)=>$item->qty*$item->price);
        return response()->json($basket,200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Basket $basket)
    {
        $validated = $request->validate([
            'name'=>'sometimes|string|required|max:100',
            'note'=>'string|nullable'
        ]);
        $basket->update($validated);
        return response()->json($basket,200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Basket $basket)
    {
        $basket->delete();
        return response()->json(null,204);
    }
    public function checked_out(Basket $basket)
    {
        if($basket->status !== 'open'){
            return response()->json(['messages'=>'basket/keranjang sudah dicheckout'],422);
            }
        if($basket->count()<=0){
            return response()->json(['messages'=>'basket/keranjang belum ada isinya'],422);

        }
        $basket->update(['status'=>'checked_out']);
        return response()->json($basket,200);
    }
}
