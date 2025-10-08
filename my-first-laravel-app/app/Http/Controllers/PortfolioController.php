<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'GEBILAGUIN, JHON VIC J.',

            'title' => 'LARAVEL MIDTERM EXAM',

            'email' => 'jhonvicgebilaguin@gmail.com',

            'phone' => '+639074562134',

            'location' => 'PH, Manila',

            'bio' => 'X',

            'profile_image' => 'https://tse4.mm.bing.net/th/id/OIP.h9qGGVkRFBqtI_5r352tUQHaHa?cb=12&pid=ImgDet&w=203&h=203&c=7&o=7&rm=3',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],

            'projects' => [], // Project data

            'experience' => [], // Experience data

            'education' => [], // Education data

            'social_links' => [] // Social media links

        ];

        return view('portfolio.index', compact('portfolio'));

    }

}