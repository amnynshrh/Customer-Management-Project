<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{


public function index()
{
       $data_customer = \App\Models\Customer::all();
    return view('index', compact('data_customer'));

}

public function indexall()
{
    $data_customer = \App\Models\Customer::whereYear('birthday', '>', 2000)
        ->orderBy('gender', 'asc')      // sort by gender
        ->orderBy('birthday', 'asc')    // sort by birthday
        ->get();

    return view('indexall', compact('data_customer'));
}

public function indexGender()
{
    $data_customer = \App\Models\Customer::whereYear('birthday', '>', 1000)
        ->orderBy('gender')
        ->get();

    return view('indexGender', compact('data_customer'));
}

public function indexBirthday()
{
    $data_customer = \App\Models\Customer::whereYear('birthday', '>', 2000)
        ->orderBy('birthday')
        ->get();

    return view('indexBirthday', compact('data_customer'));
}
}
