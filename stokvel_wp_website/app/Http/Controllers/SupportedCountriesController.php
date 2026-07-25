<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SupportedCountriesController extends Controller
{
    public function supported_countries() {

        return view('supported_countries' , [ 
        ]);
    }

}
