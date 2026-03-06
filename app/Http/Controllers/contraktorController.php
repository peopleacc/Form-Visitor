<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class contraktorController extends Controller
{
    public function formContraktor()
    {
        return view('form.form-contraktor');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'company_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
        ]);
    }
}
