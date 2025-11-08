<?php

namespace App\Http\Controllers;

use App\Models\UserInfo;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $userInfo = UserInfo::all();
        return view("clinet.home", ['userInfo' => $userInfo]);
    }

    public function about(){
        return view("clinet.bio");
    }

    public function store(Request $request){
        // dd($request->all());
        $validate = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:120',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        //handle image upload
        $imagePath = null;
        if($request->hasFile('photo')){

            $imagePath = $request->file('photo')->store('photos', 'public'); 
        }

        UserInfo::create([
            'first_name' => $validate['first_name'],
            'last_name' => $validate['last_name'],
            'age' => $validate['age'],
            'photo' => $imagePath
        ]);

        return redirect()->route('home')->with('success', 'Data saved successfully!');
    }

    public function editInfo($id){
        $userInfo = UserInfo::find($id);
        // dd($userInfo);
        return view('clinet.editBio', ['userInfo' => $userInfo]);
    }

    public function editInfoSubmit(Request $request, $id){
        // dd($request->all());
        $validate = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:120'
        ]);

        $userInfo = UserInfo::find($id);
        $userInfo->first_name = $validate['first_name'];
        $userInfo->last_name = $validate['last_name'];
        $userInfo->age = $validate['age'];

        $userInfo->save();

        return redirect()->route('home')->with('success', 'user data updated successfully');
    }

    public function deleteInfo($id){
        $userInfo = UserInfo::find($id);
        $userInfo->delete();
        return redirect()->route('home')->with('success', 'User Info Deleted Successfully');
    }
}
