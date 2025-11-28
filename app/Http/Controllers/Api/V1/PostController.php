<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user =request()->user();
        $posts = $user->posts()->with('author')->paginate();
        return PostResource::collection($posts);
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $data = $request->validated();
        $data['author_id'] = $request->user()->id;

        $post = Post::create($data);

        //return response()->json( new PostResource($post), 201);
        return new PostResource($post);

    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {

        abort_if(Auth::id() !== $post->author_id, 403, 'You are not authorized to access this post.');

        return 
            new PostResource($post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
   
    {
         abort_if(Auth::id() !== $post->author_id, 403, 'You are not authorized to access this post.');

        $data = $request->validate([
            "title" => 'required|string|min:2',
            "body" => ['required', 'string', 'min:2']
        ]);

        $post->update($data);

        return new PostResource($post);
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
         abort_if(Auth::id() !== $post->author_id, 403, 'You are not authorized to access this post.');

        $post->delete();

        return response()->noContent();
    }
}
