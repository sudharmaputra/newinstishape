<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $blogs = Blog::with('author')->latest()->get();

        return view('admin.blog.index', compact('blogs'));
    }

    public function publicIndex(): View
    {
        $blogs = Blog::with('author')->latest()->paginate(9);

        return view('blog.index', compact('blogs'));
    }

    public function create(): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('admin.blog.form', ['blog' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $data = $request->validate([
            'title'      => 'required|string|max:255',
            'short_desc' => 'required|string',
            'url'        => 'required|url',
        ]);

        Blog::create([...$data, 'user_id' => auth()->id()]);

        return redirect()->route('admin.blog.index')->with('success', 'Blog berhasil ditambahkan.');
    }

    public function edit(Blog $blog): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('admin.blog.form', compact('blog'));
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $data = $request->validate([
            'title'      => 'required|string|max:255',
            'short_desc' => 'required|string',
            'url'        => 'required|url',
        ]);

        $blog->update($data);

        return redirect()->route('admin.blog.index')->with('success', 'Blog berhasil diperbarui.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $blog->delete();

        return redirect()->route('admin.blog.index')->with('success', 'Blog berhasil dihapus.');
    }
}
