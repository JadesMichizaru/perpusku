<?php

namespace App\Http\Controllers;

use App\Http\Resources\BooksResource;
use App\Models\Books;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BooksController extends Controller
{
    public function index() {
        $books = Books::with('users', 'categories')->get();

        if ($books->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No Books Found!'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => BooksResource::collection($books)
        ], 200);
    }

    public function show($id) {
        $book = Books::with('users', 'categories')->limit(5)->get();

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Items not found'
            ], 404);
        }

        return response()->json([
            new BooksResource($book)
        ], 200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exist:users,id',
            'category_id' => 'required|exist:category,id',
            'publisher' => 'required|string|max:255',
            'title' => 'required|string|min:8',
            'author' => 'required|string|max:255',
            'publish_date' => 'required|date'
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'Error',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $book = Books::create([
            'user_id' => $request->user_id,
            'category_id' => $request->category_id,
            'publisher' => $request->publisher,
            'title' => $request->title,
            'author' => $request->author,
            'publish_date' => $request->publish_date
        ]);

        return response()->json([
            new BooksResource($book)
        ], 201);
    }

    public function update(Request $request, $id) {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|users,id',
            'category_id' => 'required|category,id',
            'publisher' => 'sometimes|string|max:255',
            'title' => 'sometimes|string|min:8',
            'author' => 'sometimes|string|max:255',
            'publish_date' => 'sometimes|date'
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'Error',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $book = Books::find($id);
        if(!$book) {
            return response()->json([
                'status' => 'errors',
                'message' => 'Books Not Found!'
            ], 404);
        }

        $book->update($request->all());

        return response()->json(new BooksResource($book), 200);
    }

public function destroy($id)
{
    $book = Books::find($id);
    if (!$book) {
        return response()->json([
            'status' => 'errors',
            'message' => 'Books Not Found!'
        ], 404);
    }

    $book->delete();

    return response()->json([
        'status' => 'success',
        'message' => 'Book deleted successfully.'
    ], 200);
}
}
