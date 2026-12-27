<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    private function products()
    {
        return [
            ['id'=>1, 'name'=>'Samsung Galaxy', 'price'=>450, 'category'=>'Phones', 'description'=>'Samsung smartphone'],
            ['id'=>2, 'name'=>'iPhone 15', 'price'=>900, 'category'=>'Phones', 'description'=>'Apple smartphone'],
            ['id'=>3, 'name'=>'Headphones', 'price'=>35, 'category'=>'Accessories', 'description'=>'Wireless headphones'],
            ['id'=>4, 'name'=>'Smart Watch', 'price'=>120, 'category'=>'Accessories', 'description'=>'Modern smart watch'],
            ['id'=>5, 'name'=>'Mouse', 'price'=>25, 'category'=>'Accessories', 'description'=>'Wireless mouse']
        ];
    }

    public function index()
    {
        $products = $this->products();

        return view('products.index', compact('products'));
    }

    public function show(string $id)
    {
        $products = $this->products();

        $product = collect($products)->firstWhere('id', (int) $id);

        if (!$product) {
            abort(404);
        }

        return view('products.show', compact('product'));
    }
}

