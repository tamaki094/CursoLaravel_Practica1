<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Product extends Model
{
    use HasFactory;

    protected $hidden = ["created_at", "updated_at"];

    protected $table = "products";

    protected $fillable = [
        "sku",
        "name",
        "description",
        "price",
        "stock",
        "categoria_id"
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, "categoria_id");
    }
}
