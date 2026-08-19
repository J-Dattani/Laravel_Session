<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          
        $b = new Blog();
        $data = $b->get();
        return view("operations.index", compact("data"));
        // return view('operations.index');
        
    }

    /**
     * Show the form for creating a new resource.
     */public function create()
{
    return view('operations.create');
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $b = new Blog();
        $b->title = $request->title;
        $b->slug = Str::slug($request->slug);
        $b->excerpt = $request->excerpt;
        $b->content = $request->input('content');
        $b->save();
        return redirect()->route('blogs.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
     return view('operations.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        return view('operations.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $blog->title = $request->title;
        $blog->slug = Str::slug($request->slug);
        $blog->excerpt = $request->excerpt;
        $blog->content = $request->input('content');
        $blog->save();
        return redirect()->route('blogs.index');
    }

    /**
     * Remove the specified resource from storage.
     */public function destroy(Blog $blog)
    {
        // 1. Delete the record from the database
        $blog->delete();

        // 2. Redirect back to the index page with a success flash message
        return redirect()->route('blogs.index')->with('success', 'Blog post deleted successfully!');
    }
}
