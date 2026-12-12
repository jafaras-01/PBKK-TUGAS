<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'ShopEase - Electronics Store',
            'products' => [
                ['name' => 'Smartphone Pro X', 'category' => 'Smartphones', 'rating' => '4.9', 'price' => '$899.00', 'img' => 'product-phone.png'],
                ['name' => 'UltraBook Air', 'category' => 'Laptops', 'rating' => '4.8', 'price' => '$1,249.00', 'img' => 'product-laptop.png'],
                ['name' => 'Studio Headphones', 'category' => 'Headphones', 'rating' => '4.9', 'price' => '$299.00', 'img' => 'product-headphone.png'],
                ['name' => 'Mechanical Keyboard', 'category' => 'Keyboards', 'rating' => '4.7', 'price' => '$149.00', 'img' => 'product-keyboard.png'],
            ]
        ];

        return view('landing_page', $data);
    }
}
