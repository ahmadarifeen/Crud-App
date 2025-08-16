<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
   public function create()
   {
       return view('create'); // Assuming you have a 'create.blade.php' view for creating posts
   }
   public function store(Request $request)
   {
    $validatedData = $request->validate([
        'name' => 'required|string|max:100',
        'description' => 'required|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048', // Adjust validation rules as needed
    ]);
      $imageName = time().'.'.$request->image->extension();
      $request->image->move(public_path('images'), $imageName);

     $post= new Post();  
     $post->name = $request->name;
     $post->description = $request->description;
     $post->image = $imageName;

        $post->save();
    return redirect()->route('home')->with('success', 'Post created successfully!');
   }
   
   public function editData()
   {
      return view('edit'); // Assuming you have an 'edit.blade.php' view for editing posts
   }
}
