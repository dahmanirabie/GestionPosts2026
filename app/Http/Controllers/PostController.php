<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    //methode index
    public function index(){
        return view('home',[
            'articles'=>(new Post())->all(),
            // 'articles'=>(new Post())->getArticles()
        ]);
    }
    public function show($id){
        return view('show',[
            'article'=>(Post::find($id))
            ]);
    }
}
