<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class QueriesController extends Controller
{
    public function get(){
        $products = Product::all();
        return response()->json($products);

    }

    public function getById(int $id){
        $product = Product::find($id);
        if(!$product){
            return response()->json(["message" => "Producto no encontrado"], 404);
        }
        return response()->json($product);
    }

    public function getNames(){
        $products = Product::select("name")->get();
        return response()->json($products);
    }

    public function searchByName(string $name, float $price){
        $products = Product::where("name", "like", "%$name%")
                            ->where("price", ">", $price)
                            ->select("name", "price")
                            ->get();
        return response()->json($products);

    }

    public function advancedSearch(Request $request){
        $products = Product::where(function ($query) use ($request) {
            if($request->input("name")){
                $query->where("name", "like", "%".$request->input("name")."%");
            }
            if($request->input("price_min")){
                $query->where("price", ">=", $request->input("price_min"));
            }
            if($request->input("price_max")){
                $query->where("price", "<=", $request->input("price_max"));
            }
            if($request->input("created_after")){
                $query->where("created_at", ">", $request->input("created_after"));
            }
            if($request->input("created_before")){
                $query->where("created_at", "<", $request->input("created_before"));
            }
            if($request->input("category_id")){
                $query->where("category_id", $request->input("category_id"));
            }
        })
        ->get();

        return response()->json($products);

    }

    public function join(){
        $products = Product::join("categoria", "products.categoria_id", "=", "categoria.id")
            ->select("products.name as producto", "products.price", "categoria.nombre as categoria")
            ->get();

        return response()->json($products);
    }

    public function groupBy(){
        $products = Product::join("categoria", "products.categoria_id", "=", "categoria.id")
            ->select("categoria.id", "categoria.nombre", DB::raw("COUNT(products.id) as total_productos"))
            ->groupBy("categoria.id", "categoria.nombre")
            ->get();

        return response()->json($products);
    }
}
