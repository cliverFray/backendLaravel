<?php

namespace App\Http\Controllers;
use App\Http\Traints\ApiResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponse;
    public function store(Request $r){
        $validated=$r -> validate(
            [
                'name'=> required,
                'price'=>'numeric',
                'stock'=>'integer',
                'category_id'=>'exists:Categories,id'

            ]

            );
            $p = Product::create ($validated);
            return $this->success($p,'Producto creado');
    }
}
