<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\Product;


class ProductController extends Controller
{
    public function createView()
    {
        return view('product.create');
    }

    public function createProduct(Request $request, Response $response)
    {
        try {
            return view('product.index');
        } catch (\Exception $e) {
        }
    }

    public function jsonResponse()
    {
        return response()->json(['name' => 'Product Name', 'price' => 100])->header('Content-Type', 'application/json');
    }

    public function downloadPDFFile()
    {
        return response()->download(public_path('pdfs/test.txt'));
    }

    public function insertProductData()
    {
        try {
            $product = new Product();
            $product->name = 'Product 1';
            $product->save();
            return "Product created successfully";
        } catch (\Exception $e) {
            
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
