<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;

class PurchaseController extends Controller
{
    public function index()
    {
        return Purchase::with('user')->latest()->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'item' => 'required'
        ]);

        $purchase = Purchase::create([
            'user_id' => $request->user()->id,
            'item' => $request->item
        ]);

        return response()->json($purchase);
    }
}
