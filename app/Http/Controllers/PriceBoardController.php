<?php

namespace App\Http\Controllers;

use App\Models\GoldPrice;

class PriceBoardController extends Controller
{
    public function index()
    {
        $gold = GoldPrice::where('type', 'gold')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $silver = GoldPrice::where('type', 'silver')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('board', compact('gold', 'silver'));
    }

    public function data()
    {
        $gold = GoldPrice::where('type', 'gold')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name', 'price', 'unit', 'note', 'sort_order']);

        $silver = GoldPrice::where('type', 'silver')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name', 'price', 'unit', 'note', 'sort_order']);

        return response()->json([
            'gold' => $gold,
            'silver' => $silver,
        ]);
    }
}

