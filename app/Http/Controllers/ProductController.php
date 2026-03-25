<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\UpdateProductRequest;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    public function index(Request $request){
        $perPage = $request->query("per_page", 10);
        $page = $request->query("page", 1);
        $offSet = $page * $perPage;

        $products = Product::skip($offSet)->take($perPage)->get();

        return response()->json($products);
    }

    public function create(){

    }

    public function store(Request $request){
        try{
            $validated = $request->validate([
            'sku' => 'required|string|max:64|unique:products,sku',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categoria_id' => 'required|exists:categoria,id'
        ],
        [
            "sku.unique" => "El SKU debe ser único.",
            "name.required" => "El nombre es obligatorio.",
            "price.required" => "El precio es obligatorio.",
            "stock.required" => "El stock es obligatorio.",
            "categoria_id.required" => "La categoría es obligatoria."
        ]);

        $product = Product::create($validated);

        return response()->json($product, 201);
        }
        catch(ValidationException $e){
            return response()->json(["error" => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

    }

    public function show(){

    }

    public function edit(){

    }

    public function update(UpdateProductRequest $request, Product $product){
        try{
            $validatedData = $request->validated();
            $product->update($validatedData);
            return response()->json(["message" => "Producto actualizado correctamente.", "product" => $product]);
        }
        catch(Exception $e){
            return response()->json(["error" => $e->getMessage()], 400);
        }
    }

    public function destroy(Product $product){
        $product->delete();
        return response()->json(["message" => "Producto eliminado correctamente."]);

    }
}
