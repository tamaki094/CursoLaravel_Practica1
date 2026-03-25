<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar si ya existen datos
        $count = DB::table("categoria")->count();
        echo "Registros existentes antes del seeder: " . $count . "\n";

        // Solo insertar si la tabla está vacía
        if ($count == 0) {
            // Insertar datos
            $result = DB::table("categoria")->insert([
                [
                    "nombre" => "Motocicletas",
                    "descripcion" => "Categoría de motocicletas disponibles en la tienda."
                ],
                [
                    "nombre" => "Accesorios",
                    "descripcion" => "Categoría de accesorios para motocicletas, como cascos, guantes, etc."
                ],
                [
                    "nombre" => "Repuestos",
                    "descripcion" => "Categoría de repuestos para motocicletas, como frenos, llantas, etc."
                ]
            ]);

            echo "Resultado del insert: " . ($result ? "exitoso" : "falló") . "\n";

            // Verificar después del insert
            $newCount = DB::table("categoria")->count();
            echo "Registros después del seeder: " . $newCount . "\n";
        } else {
            echo "La tabla ya tiene datos, no se insertaron nuevos registros.\n";
        }
    }
}
