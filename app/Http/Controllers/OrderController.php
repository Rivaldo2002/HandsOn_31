<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    //
    public function index()
    {
        return ['Order #001', 'Order #002', 'Order #003'];
    }
}
