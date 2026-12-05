<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create(Request $request){
        $validate = $request->validate([
            'phone' => 'max:15|required',
            'email' => 'required|email|unique:contacts',
            'password' => 'min:6|required',
        ],[
            'phone.max' => 'Phone number should be less than 15 characters',
            'phone.required' => 'Phone number should not be empty',
            'email.required' => 'email should not be empty',
            'email.email' => 'Please fill in a normal email',
            'email.unique' => 'User already exists',
            'password.min' => 'Password should not be more than less than 6 characters',
            'password.required' => 'password should not be empty',
        ]);
        Contact::create($validate);
        return redirect()->route('welcome');
        
    }
}
