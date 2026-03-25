<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class BackendController extends Controller
{

    private $names = [
        ['name' => 'pepe', 'age' => 30],
        ['name' => 'juan', 'age' => 25],
        ['name' => 'maria', 'age' => 28],
    ];

    public function getAll() {
        return response()->json([
            "message" => "el backend de la mera polla",
            "data" => $this->names
        ], Response::HTTP_OK);
    }

    public function get(int $id = 0) {
        return response()->json([
            "message" => "el backend de la mera polla",
            "id" => $id,
            "data" => $this->names[$id] ?? null
        ], Response::HTTP_OK);
    }

    public function create(Request $request){
        $person = [
            "id" => count($this->names) + 1,
            "name" => $request->input("name"),
            "age" => $request->input("age"),
        ];

        $this->names[$person["id"]] = $person;


        return response([
            "message" => "persona creada",
            "data" => $person
        ], Response::HTTP_CREATED);
    }
}
