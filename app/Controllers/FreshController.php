<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class FreshController extends BaseController
{

    public function store()
    {
        $data = [

            'projects' => [
                [
                    'title' => 'tomato',
                    'price' => '5.90$',
                    'image' => 'assets/media/tomato1.png',
                    'select' => ['100g', '500g', '1 kilo']
                ],
                [
                    'title' => 'Garlic',
                    'price' => '2.90$',
                    'image' => 'assets/media/Garlic.webp',
                    'select' => ['100g', '500g', '1 kilo']
                ],
                [
                    'title' => 'Banana',
                    'price' => '3.80$',
                    'image' => 'assets/media/Banana.png',
                    'select' => ['100g', '500g', '1 kilo']

                ],
                [
                    'title' => 'Chilli',
                    'price' => '9.10$',
                    'image' => 'assets/media/Chilli.png',
                    'select' => ['100g', '500g', '1 kilo']


                ],
                [
                    'title' => 'Cauliflower',
                    'price' => '6.00$',
                    'image' => 'assets/media/Cauliflower.png',
                    'select' => ['100g', '500g', '1 kilo']


                ],
                [
                    'title' => 'Ginger',
                    'price' => '6.60$',
                    'image' => 'assets/media/Ginger.png',
                    'select' => ['100g', '500g', '1 kilo']

                ],
                [
                    'title' => 'papaya',
                    'price' => '10.00$',
                    'image' => 'assets/media/papaya.png',
                    'select' => ['100g', '500g', '1 kilo']

                ],
                [
                    'title' => 'Bottle',
                    'price' => '8.90$',
                    'image' => 'assets/media/Bottle.png',
                    'select' => ['100g', '500g', '1 kilo']

                ],
                [
                    'title' => 'sweet potato',
                    'price' => '3.90$',
                    'image' => 'assets/media/sweet-potato.png',
                    'select' => ['100g', '500g', '1 kilo']

                ],
                [
                    'title' => 'Apple',
                    'price' => '2.80$',
                    'image' => 'assets/media/Apple.png',
                    'select' => ['100g', '500g', '1 kilo']

                ],
                [
                    'title' => 'sweet potato',
                    'price' => '8.90$',
                    'image' => 'assets/media/sweet-potato.png',
                    'select' => ['100g', '500g', '1 kilo']

                ],

            ]
        ];

        return view('fresh-harvest', $data);
    }


    public function basket()
    {

        return view('basket');
    }
}
