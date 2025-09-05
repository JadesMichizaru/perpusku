<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrdersItemsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'orders' => [
                'id' => $this->orders->id,
                'users' => [
                    'id'=> $this->users->id,
                    'name' => $this->users->name
                ],
                'status' => $this->books->status,
                'return_date' => $this->books->return_date
            ],
            'books' => [
                'id' => $this->books->id,
                'category_id' => [
                    'id' => $this->categories->id,
                    'name' => $this->categories->category_name
                ],
                'title' => $this->books->title,
                'author' => $this->books->author
            ],
            'qty' => $this->qty,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s')
        ];
    }
}
