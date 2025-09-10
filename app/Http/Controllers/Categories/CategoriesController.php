<?php

namespace App\Http\Controllers\Categories;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\job\job;


class CategoriesController extends Controller
{
    




    public function singleCategory ($name){

        $jobs=job::where('category',$name)
        ->take(5)
        ->orderby('created_at','desc')
        ->get();




        return view('categories.single', compact('jobs','name'));
    }
}
