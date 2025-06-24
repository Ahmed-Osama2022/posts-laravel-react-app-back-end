<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // return Post::all();
        // return PostResource::collection(Post::all());
        /**
         * Returned with (eager loading) => to increase the performance
         */
        return PostResource::collection(Post::with('user')->get());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        // TEST:
        // return $request;
        // return response()->json([
        // 'validated' => $request->validated()
        // ]);
        // Later when creating a new post with a rela login system
        // $post_new = Auth::user()->posts()->create($validated);
        $validated = $request->safe()->only(['title', 'description']);

        // FOR TEST; and It's fake;
        $post_new = User::find(2)->posts()->create($validated);

        return response()->json([
            'message' => 'The post has been created with success',
            'data' => $post_new
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return $post;
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(Post $post)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        $validated = $request->safe()->only(['title', 'description']);
        $post_updated = $post->update($validated);

        return response()->json([
            'message' => 'The post has been updated with success',
            'data' => $post_updated
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return response()->json(['The post has been deleted with success'], 200);
    }
}
