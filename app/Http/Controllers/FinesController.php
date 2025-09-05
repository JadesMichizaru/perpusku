<?php

namespace App\Http\Controllers;

use App\Http\Resources\FinesResource;
use App\Models\Fines;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FinesController extends Controller
{
    public function index() {
        $fines = Fines::with('orders')->get();

        if ($fines->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Data Fines Not Found'
            ], 404);
        }

        return response()->json(FinesResource::collection($fines));
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exist:orders,id',
            'amount' => 'required|integer|min:15000',
            'paid_at' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Errors',
                'messages' => 'Validation Errors',
                'errors' => $validator->errors()
            ]);
        }

        $fine = Fines::create([
            'order_id' => $request->order_id,
            'amount' => $request->amount,
            'paid_at' => $request->paid_at
        ]);

        return response()->json([
            new FinesResource($fine)
        ], 201);
    }

    public function update(Request $request, $id) {
        $fine = Fines::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'order_id' => 'required|orders,id',
            'amount' => 'sometimes|integer|min:15000',
            'paid_at' => 'required|date'  
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'Errors',
                'messages' => 'Validation Errors',
                'errors' => $validator->errors()
            ]);
        }

        $fine = Fines::update($request->all());

        return response()->json([
            new FinesResource($fine)
        ], 200);
    }

    public function destroy($id) {
        $fine = Fines::findOrFail($id);

        $fine->delete();

        return response()->json([
            'message' => 'Fine deleted successfully',
            'status' => 'success'
        ], 200);
    }
}
