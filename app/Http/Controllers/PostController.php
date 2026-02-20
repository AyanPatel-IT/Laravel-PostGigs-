<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\UserPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller


{
    public function index()
    {
        return response()->json(Post::all());
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return response()->json($post, 200);
    }

    public function store(Request $request)
    {
        $formFields = $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);
        // dd($formFields);
        // DB::enableQueryLog();
        $post = Post::create($formFields);
        // dd(DB::getQueryLog());
        return response()->json($post, 201);
    }

    public function update(Request $request,$id)
    {
        $post = Post::findOrFail($id);

        $formFields = $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);
        $post->update($formFields);

        return response()->json($post,200);
    }


    public function destroy($id) {
        $post = Post::findOrFail($id);
        $post->delete();
        return response()->json(['message'=>'post deleted'],200);

    }
}
