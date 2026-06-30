<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Dữ liệu giả lập
        $products = [
            ['id' => 1, 'name' => 'Guitar Acoustic', 'price' => 2500000],
            ['id' => 2, 'name' => 'Piano Điện', 'price' => 15000000],
            ['id' => 3, 'name' => 'Ukulele', 'price' => 500000],
        ];

        return response()->json([
            'status' => 'success',
            'data' => $products
        ]);
    }
}