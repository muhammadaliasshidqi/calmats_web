<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductIndexRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request)
    {
        $v = $request->validated();
        $query = Product::query()->published();

        if (! empty($v['q'])) {
            $term = '%'.addcslashes($v['q'], '%_\\').'%';
            $query->where(fn ($q) => $q
                ->where('name', 'like', $term)
                ->orWhere('category', 'like', $term)
                ->orWhere('material', 'like', $term)
                ->orWhere('description', 'like', $term));
        }

        if (! empty($v['category'])) {
            $query->where('category', $v['category']);
        }

        if (isset($v['min_price'])) {
            $query->where('price', '>=', $v['min_price']);
        }

        if (isset($v['max_price'])) {
            $query->where('price', '<=', $v['max_price']);
        }

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        match ($v['sort'] ?? 'default') {
            'latest' => $query->orderByDesc('published_at')->orderByDesc('id'),
            'name' => $query->orderBy('name'),
            'price_asc' => $query->orderBy('price')->orderBy('name'),
            'price_desc' => $query->orderByDesc('price')->orderBy('name'),
            default => $query->orderBy('sort_order')->orderBy('name'),
        };

        $perPage = (int) ($v['per_page'] ?? 12);

        if ($request->boolean('in_stock')) {
            $page = max(1, (int) ($v['page'] ?? 1));
            $ready = $query->get()
                ->filter(fn (Product $product): bool => $product->hasReadyStock())
                ->values();

            $paginator = new LengthAwarePaginator(
                $ready->forPage($page, $perPage)->values(),
                $ready->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            return ProductResource::collection($paginator);
        }

        return ProductResource::collection(
            $query->paginate($perPage)->withQueryString()
        );
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active && $product->published_at, 404);

        return new ProductResource($product);
    }

    public function categories()
    {
        return response()->json([
            'data' => Product::query()
                ->published()
                ->orderBy('category')
                ->distinct()
                ->pluck('category'),
        ]);
    }
}
