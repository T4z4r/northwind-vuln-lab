<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NorthwindApiController extends Controller
{
    public function products(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:60'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'include_discontinued' => ['nullable', 'boolean'],
        ]);

        $products = Product::query()
            ->with(['category:id,category_name', 'supplier:id,company_name'])
            // This is where demos often use DB::raw with request input; the query builder keeps it parameterized.
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where('product_name', 'like', '%'.$search.'%'))
            ->when($filters['category_id'] ?? null, fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->when(! ($filters['include_discontinued'] ?? false), fn ($query) => $query->current())
            ->orderBy('product_name')
            ->limit(25)
            ->get();

        return response()->json($products);
    }

    public function orders(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'customer_id' => ['nullable', 'string', 'size:5', 'exists:customers,id'],
            'ship_country' => ['nullable', 'string', 'max:15'],
        ]);

        $orders = Order::query()
            ->with(['customer:id,company_name', 'employee:id,first_name,last_name', 'shipper:id,company_name'])
            ->when($filters['customer_id'] ?? null, fn ($query, $customerId) => $query->where('customer_id', $customerId))
            ->when($filters['ship_country'] ?? null, fn ($query, $shipCountry) => $query->where('ship_country', $shipCountry))
            ->latest('order_date')
            ->limit(25)
            ->get();

        return response()->json($orders);
    }

    public function customers(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'country' => ['nullable', 'string', 'max:15'],
            'search' => ['nullable', 'string', 'max:60'],
        ]);

        $customers = Customer::query()
            ->withCount('orders')
            ->when($filters['country'] ?? null, fn ($query, $country) => $query->where('country', $country))
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where('company_name', 'like', '%'.$search.'%'))
            ->orderBy('company_name')
            ->limit(25)
            ->get();

        return response()->json($customers);
    }
}
