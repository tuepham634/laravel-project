<?php

namespace App\Http\Actions\Product;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductListAction
{
    public function execute(Request $request)
    {
        // Log cookie để debug
        Log::info("Chạy vào đây.....");
        Log::info('Cookies received từ sản phẩm:', $request->cookies->all());
        $token = $request->cookie('access_token');
        Log::info('Access Token khi call api list sản phẩm:', ['token' => $token]);

        $query = Product::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $query->orderBy('created_at', 'desc');

        $products = $query->paginate(3);

        return [
            'data' => $products->items(),
            'current_page' => $products->currentPage(),
            'last_page' => $products->lastPage(),
            'per_page' => $products->perPage(),
            'total' => $products->total(),
            'next_page_url' => $products->nextPageUrl(),
            'prev_page_url' => $products->previousPageUrl(),
        ];
    }
}
