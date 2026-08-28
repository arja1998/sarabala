<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;

class BlogController extends Controller
{
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $previousBlog = Blog::where('status', 1)
            ->where('id', '<', $blog->id)
            ->latest('id')
            ->first();

        $nextBlog = Blog::where('status', 1)
            ->where('id', '>', $blog->id)
            ->oldest('id')
            ->first();

        $relatedBlogs = Blog::where('status', 1)
            ->where('id', '!=', $blog->id)
            ->latest('publish_date')
            ->take(3)
            ->get();

        return view(
            'frontend.blog.show',
            compact(
                'blog',
                'previousBlog',
                'nextBlog',
                'relatedBlogs'
            )
        );
    }
}