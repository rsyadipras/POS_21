<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function foodBeverages() {
        return view('food-beverages');
    }

    public function beautyHealth() {
        return view('beauty-health');
    }

    public function homeCare(){
        return view('home-care');
    }

    public function babyKid() {
        return view('baby-kid');
    }
};
