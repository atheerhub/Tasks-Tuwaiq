<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EcommerceController extends Controller
{
    public function List_Car()
    {
        $my_car = [
            [
                'id' => 1,
                'name' => 'تويوتا كامري',
                'price' => 110000, 
                'brand' => 'تويوتا',
                'status' => 'جديدة',
                'image' => 'car1.jfif'
            ],
            [
                'id' => 2,
                'name' => 'نيسان ألتيما',
                'price' => 95000,
                'brand' => 'نيسان',
                'status' => 'مستعملة',
                'image' => 'car2.jfif'
            ],
            [
                'id' => 3,
                'name' => 'فورد موستنق',
                'price' => 180000,
                'brand' => 'فورد',
                'status' => 'جديدة',
                'image' => 'car3.jfif'
            ]
        ];

        return view('cars', compact('my_car'));
    }
}