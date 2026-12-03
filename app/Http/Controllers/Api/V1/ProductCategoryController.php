<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ProductCategoryResource;
use App\Models\ProductCategory;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class ProductCategoryController extends Controller
{
    // GET: Listar categorias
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
            ->orderBy('name')
            ->orderBy('id')
            ->paginate($validated['per_page'] ?? 10)
            ->withQueryString();

        $categories->through(
            fn ($category) => new ProductCategoryResource($category)
        );

        return response()->json($categories, 200);
    }

    // GET: Consultar una categoria
    public function show(
        Request $request,
        ProductCategory $category
    ): JsonResponse {
        abort_unless(
            $request->user()->can(Permissions::INVENTORY_VIEW),
            403,
            'No tiene permisos para consultar el inventario.'
        );

        return response()->json(
            new ProductCategoryResource(
                $category->loadCount('products')
            ),
            200
        );
    }

    // POST: Registrar categoria
    public function store(Request $request): JsonResponse
    {
        abort_unless(
            $request->user()->can(Permissions::INVENTORY_MANAGE),
            403,
            'No tiene permisos para administrar el inventario.'
        );

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('product_categories', 'name'),
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $category = ProductCategory::query()
            ->create($validated);

        return response()->json($category, 201)
            ->header(
                'Location',
                url('/api/v1/categorias/'.$category->id)
            );
    }

    // PUT y PATCH: Actualizar categoria
    public function update(
        Request $request,
        ProductCategory $category
    ): JsonResponse {
        abort_unless(
            $request->user()->can(Permissions::INVENTORY_MANAGE),
            403,
            'No tiene permisos para administrar el inventario.'
        );

        $partial = $request->isMethod('PATCH');

        $validated = $request->validate([
            'name' => [
                $partial ? 'sometimes' : 'required',
                'required',
                'string',
                'max:255',
                Rule::unique('product_categories', 'name')
                    ->ignore($category->id),
            ],
            'description' => [
                $partial ? 'sometimes' : 'present',
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $category->update($validated);

        return response()->json(
            $category->fresh(),
            200
        );
    }

    // DELETE: Eliminar categoria
    public function destroy(
        Request $request,
        ProductCategory $category
    ) {
        abort_unless(
            $request->user()->can(Permissions::INVENTORY_MANAGE),
            403,
            'No tiene permisos para administrar el inventario.'
        );

        if ($category->products()->exists()) {
            return response()->json([
                'message' =>
                    'No se puede eliminar una categoria con productos asociados.',
            ], 409);
        }

        $category->delete();

        return response()->noContent();
    }
}
