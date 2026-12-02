<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostCreateRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::orderBy('created_at', 'DESC')->simplePaginate(5);

        return view('post.index', [
            'posts' => $posts
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::get();

        // dd($categories);

        return view('post.create', [
            'categories' => $categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostCreateRequest $request)
    {
        $data = $request->validated();

        $image = $data['image'];

        $data['user_id'] = Auth::id();

        // $data['slug'] = Str::slug($data['title']);
        $originalSlug = Str::slug($data['title']);
        $slug = $originalSlug;
        $count = 1;

        while (Post::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        $data['slug'] = $slug;

        $data['image'] = $image->store('posts', 'public');

        Post::create($data);

        return redirect()->route('dashboard')
            ->with('success', 'Post created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $username, Post $post)
    {
        $post->load(['user', 'category', 'comments.user']);

        return view('post.show', [
            'post' => $post
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        if ($post->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403);
        }
        $categories = Category::get();
        return view('post.edit', [
            'post' => $post,
            'categories' => $categories
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostCreateRequest $request, Post $post)
    {
        if ($post->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403);
        }
        $data = $request->validated();

        if ($request->hasFile('image')) {

            $oldImage = $post->imageUrl();

            $data['image'] = $request->file('image')->store('posts', 'public');

            if($oldImage){
                Storage::disk('public')->delete($oldImage);
            }
        }
        $post->update($data);

        return redirect()->route('dashboard');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }
        $post->delete();

        return redirect()->route('dashboard');
    }

    public function category(Category $category)
    {
        $posts = $category->posts()->latest()->simplePaginate(5);

        return view('post.index', [
            'posts' => $posts
        ]);
    }

    public function myPost()
    {
        $posts = Post::with(['user', 'category', 'comments.user'])
            ->where('user_id', auth()->id())
            ->latest()
            ->simplePaginate(5);

        return view('post.myPost', [
            'posts' => $posts
        ]);
    }

}
