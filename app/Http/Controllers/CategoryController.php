<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // menampilkan view dari folder admin, folder category, dan file indexCategory
    public function indexCategory()
    {
        return view('admin.category,indexCategory');
    }
}
