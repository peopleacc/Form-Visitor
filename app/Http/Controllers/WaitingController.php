<?php

namespace App\Http\Controllers;

use App\Models\Barcode;
use Illuminate\Http\Request;
use App\Models\Visitor_acc;
use Illuminate\Support\Facades\DB;

class WaitingController extends Controller
{
 public function index()
 {
    return view('form.waiting');
 }
}
