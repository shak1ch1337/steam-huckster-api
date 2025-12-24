<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use Illuminate\Support\Facades\Validator;

class InventotyController extends Controller
{
    public function index(Request $request)
    {
        return Inventory::where("user_id", $request->user()->id)->get();
    }

    public function show(Inventory $item)
    {
        return Inventory::find($item);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "skin_name" => "required",
            "cost" => "required",
            "price" => "required"
        ]);

        if ($validator->fails())
        {
            return response()->json([
                "Error" => $validator->errors()
            ], 422);
        }

        $item = Inventory::create([
            "user_id" => $request->user()->id,
            "buy_date" => date("Y-m-h")
        ] + $validator->validate());

        return response()->json([
            "status" => true,
            "message" => $item
        ], 200);
    }

    public function update(Inventory $item, Request $request)
    {
        $item->update([
            "sell_date" => $request->sell_date
        ]);
        return response()->json([
            "status" => true,
            "message" => "Sell date updated"
        ], 200);
    }
}
