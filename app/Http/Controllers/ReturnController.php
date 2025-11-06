<?php

namespace App\Http\Controllers;
use App\Models\{ReturnItem, Product};
use Illuminate\Http\Request;

class ReturnController extends Controller {
    public function store(Request $request){
        $request->validate([
            'product_id'=>'required|exists:products,id',
            'quantity'=>'required|integer|min:1',
            'type'=>'required|in:return,damage'
        ]);

        ReturnItem::create($request->all());
        $product = Product::find($request->product_id);
        $product->decrement('quantity',$request->quantity);

        return back()->with('success','Return/Damage recorded.');
    }
}
