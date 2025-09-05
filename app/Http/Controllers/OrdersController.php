<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrdersResource;
use App\Models\Orders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrdersController extends Controller
{
    public function index() {
        // Get all Orders Data
        $orders = Orders::with('users', 'books')->get();

        if (!$orders) {
            return response()->json([
                'success' => false,
                'message' => 'Orders Not Found!'
            ]);
        }

        return response()->json(new OrdersResource($orders), 200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exist:users,id',
            'book_id' => 'required|exist:books,id',
            'order_date' => 'nullable|date',
            'status' => 'required|status|in:return,borrow',
            'return_date' => 'required|date'
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'Errors',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ]);
        }

        $order = Orders::create([
            'user_id' => $request->user_id,
            'book_id' => $request->book_id,
            'order_date' => $request->order_date,
            'status' => $request->status,
            'return_date' => $request->return_date
        ]);

        return response()->json([
            new OrdersResource($order)
        ], 201);
    }

    public function show() {
        // Get max 10 Orders Data
        $orders = Orders::with('users', 'books')->limit(10)->get();

        if ($orders->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No orders found!'
            ], 404);
        }
        
        return response()->json(new OrdersResource($orders), 200);
    }

    public function update(Request $request, $id) {
        // Update Orders By ID, if the ID Didn't found return '404 not found' (by default)
        $order = Orders::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|users,id',
            'book_id' => 'required|books,id',
            'order_date' => 'nullable|date',
            'status' => 'sometimes|status|in:return,borrow',
            'return_date' => 'sometimes|date'
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'Errors',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $order->update($request->all());

        return response()->json([
            new OrdersResource($order)
        ], 200);
    }

    // Destroy Orders By ID
    public function destroy($id) {
        $order = Orders::findOrFail($id);

        $order->delete();

        return response()->json([
            'message' => 'Orders Successfully Deleted'
        ], 200);
    }
}
