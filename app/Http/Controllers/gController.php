<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class gController extends Controller
{
    public function dbCreate(){

        //Using Query Builder
        //create table 
        // $hash = password_hash('123', PASSWORD_BCRYPT);
        // DB::table('users')->insert([
        //     'name' => 'Tom',
        //     'email' => 'tom@gmail.com',
        //     'password' => $hash,
        // ]);

        
        //Getting data from db
        // $get = DB::table('users')->where('id', '<', 5)->get();
        // return $get;


        //Updating data in db
        // DB::table('users')->where('id','1')->update([
        //     'name' => 'Rita',
        //     'email' => 'rita@yahoo.com'
        // ]);

        //Deleting data from db
        // DB::table('users')->where('email', 'tim@gmail.com')->delete();


       //aggregate
    //    $count = DB::table('products')->pluck('price');
    //    dd($count);

    //ELOQUENT MODEL
        //Creating new data in db
    //     $user = new User();
    //     $user->name = 'Jinny';
    //     $user->email = 'jinny@gmail.com';
    //     $user->password = 'pass';
    //     $user->save();
    //     return view('welcome');
    // }

    //reading/getting data form db
    // $users = User::all();
    // foreach($users as $user){
    //     echo $user->name . '<br>' . 'Email: ' . $user->email;
    //     echo '<br>';
    //     echo '<br>';
    // // };

    //OR

    // $users = User::all()->where('id', '>', 2)->toArray();
    // dd($users);

    // Updating data
    // $user = User::find(1);
    // $user->name = 'drea';
    // $user->save();

    //softdeleting
  
    // $blog = Blog::find(1)->delete();
    // dd($blog);
    //OR
    // $product = Product::where('id',15)->delete();

    //Restore data
    // $product = Product::withTrashed()->restore();
    // dd($product);

    // harddelete
    // $product = Product::withforceDelete();
    }

}
