<?php

namespace App\Http\Controllers;

use App\Models\UserInfo;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        return view("clinet.home");
    }

    public function about(){
        return view("clinet.bio");
    }

    public function store(Request $request){
        // dd($request->all());
        $validate = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:120'
        ]);

        UserInfo::create([
            'first_name' => $validate['first_name'],
            'last_name' => $validate['last_name'],
            'age' => $validate['age']
        ]);

        return back()->with('success', 'Data saved successfully!');
    }
}
