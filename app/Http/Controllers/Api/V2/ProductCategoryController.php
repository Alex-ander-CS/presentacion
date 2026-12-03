<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductCategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless(
            $request->user()->can(Permissions::INVENTORY_VIEW),
            403,
            'No tiene permisos para consultar el inventario.'
        );

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
            'sort' => ['nullable', 'in:id,name,created_at'],
            'order' => ['nullable', 'in:asc,desc'],
        ]);

        $categories = ProductCategory::query()
            ->withCount('products')
            ->when(
                !empty($validated['search']),
                fn ($query) => $query->where(
                    'name',
                    'ilike',
                    '%'.$validated['search'].'%'
                )
            )
            ->orderBy(
                $validated['sort'] ?? 'name',
                $validated['order'] ?? 'asc'
            )
            ->orderBy('id')
            ->paginate($validated['per_page'] ?? 10)
            ->withQueryString();

        $data = $categories->getCollection()->map(
            fn ($category) => [
                'id' => $category->id,
                'nombre' => $category->name,
                'descripcion' => $category->description,
                'total_productos' => (int) $category->products_count,
            ]
        );

        return response()->json([
            'success' => true,
            'version' => '2.0.0',
            'message' => 'Categorias obtenidas correctamente.',
            'data' => $data,
            'meta' => [
                'total' => $categories->total(),
                'pagina_actual' => $categories->currentPage(),
                'por_pagina' => $categories->perPage(),
                'total_paginas' => $categories->lastPage(),
            ],
            'links' => [
                'primera' => $categories->url(1),
                'ultima' => $categories->url(
                    $categories->lastPage()
                ),
                'anterior' => $categories->previousPageUrl(),
                'siguiente' => $categories->nextPageUrl(),
            ],
        ], 200);
    }
}
