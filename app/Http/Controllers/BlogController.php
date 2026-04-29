<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('Blog_Posts')
            ->leftJoin('User_Accounts', 'Blog_Posts.User_ID', '=', 'User_Accounts.User_ID')
            ->select(
                'Blog_Posts.*',
                'User_Accounts.Firstname',
                'User_Accounts.Lastname'
            )
            ->where('Blog_Posts.Status', 'Published');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('Blog_Posts.Title', 'like', '%' . $request->search . '%')
                  ->orWhere('Blog_Posts.Content', 'like', '%' . $request->search . '%')
                  ->orWhere('Blog_Posts.Category', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('Blog_Posts.Category', $request->category);
        }

        $posts = $query
            ->orderBy('Blog_Posts.Post_ID', 'desc')
            ->paginate(6)
            ->appends($request->query());

        $categories = DB::table('Blog_Posts')
            ->select('Category')
            ->whereNotNull('Category')
            ->where('Category', '!=', '')
            ->distinct()
            ->orderBy('Category')
            ->pluck('Category');

        return view('blog.index', compact('posts', 'categories'));
    }

    public function create()
    {
        return view('blog.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Title' => ['required', 'string', 'max:255'],
            'Category' => ['required', 'string', 'max:100'],
            'Content' => ['required', 'string', 'min:20'],
            'Image_Path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = null;

        if ($request->hasFile('Image_Path')) {
            $imagePath = $request->file('Image_Path')->store('blog', 'public');
        }

        DB::table('Blog_Posts')->insert([
            'User_ID' => Auth::user()->User_ID,
            'Title' => $request->Title,
            'Category' => $request->Category,
            'Content' => $request->Content,
            'Image_Path' => $imagePath,
            'Status' => 'Published',
            'Views' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('blog.index')->with('success', 'Your community post has been published.');
    }

    public function show($id)
    {
        $post = DB::table('Blog_Posts')
            ->leftJoin('User_Accounts', 'Blog_Posts.User_ID', '=', 'User_Accounts.User_ID')
            ->select(
                'Blog_Posts.*',
                'User_Accounts.Firstname',
                'User_Accounts.Lastname'
            )
            ->where('Blog_Posts.Post_ID', $id)
            ->where('Blog_Posts.Status', 'Published')
            ->first();

        if (!$post) {
            return redirect()->route('blog.index')->with('error', 'Blog post not found.');
        }

        DB::table('Blog_Posts')
            ->where('Post_ID', $id)
            ->increment('Views');

        $comments = DB::table('Blog_Comments')
            ->leftJoin('User_Accounts', 'Blog_Comments.User_ID', '=', 'User_Accounts.User_ID')
            ->select(
                'Blog_Comments.*',
                'User_Accounts.Firstname',
                'User_Accounts.Lastname'
            )
            ->where('Blog_Comments.Post_ID', $id)
            ->orderBy('Blog_Comments.Comment_ID', 'desc')
            ->get();

        $relatedPosts = DB::table('Blog_Posts')
            ->where('Category', $post->Category)
            ->where('Post_ID', '!=', $post->Post_ID)
            ->where('Status', 'Published')
            ->orderBy('Post_ID', 'desc')
            ->limit(3)
            ->get();

        return view('blog.show', compact('post', 'comments', 'relatedPosts'));
    }

    public function edit($id)
    {
        $post = DB::table('Blog_Posts')
            ->where('Post_ID', $id)
            ->where('User_ID', Auth::user()->User_ID)
            ->first();

        if (!$post) {
            return redirect()->route('blog.index')->with('error', 'You can only edit your own posts.');
        }

        return view('blog.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = DB::table('Blog_Posts')
            ->where('Post_ID', $id)
            ->where('User_ID', Auth::user()->User_ID)
            ->first();

        if (!$post) {
            return redirect()->route('blog.index')->with('error', 'You can only update your own posts.');
        }

        $request->validate([
            'Title' => ['required', 'string', 'max:255'],
            'Category' => ['required', 'string', 'max:100'],
            'Content' => ['required', 'string', 'min:20'],
            'Image_Path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = $post->Image_Path;

        if ($request->hasFile('Image_Path')) {
            if ($post->Image_Path && Storage::disk('public')->exists($post->Image_Path)) {
                Storage::disk('public')->delete($post->Image_Path);
            }

            $imagePath = $request->file('Image_Path')->store('blog', 'public');
        }

        DB::table('Blog_Posts')
            ->where('Post_ID', $id)
            ->update([
                'Title' => $request->Title,
                'Category' => $request->Category,
                'Content' => $request->Content,
                'Image_Path' => $imagePath,
                'updated_at' => now(),
            ]);

        return redirect()->route('blog.show', $id)->with('success', 'Blog post updated successfully.');
    }

    public function destroy($id)
    {
        $post = DB::table('Blog_Posts')
            ->where('Post_ID', $id)
            ->where('User_ID', Auth::user()->User_ID)
            ->first();

        if (!$post) {
            return redirect()->route('blog.index')->with('error', 'You can only delete your own posts.');
        }

        if ($post->Image_Path && Storage::disk('public')->exists($post->Image_Path)) {
            Storage::disk('public')->delete($post->Image_Path);
        }

        DB::table('Blog_Comments')->where('Post_ID', $id)->delete();
        DB::table('Blog_Posts')->where('Post_ID', $id)->delete();

        return redirect()->route('blog.index')->with('success', 'Blog post deleted successfully.');
    }

    public function storeComment(Request $request, $id)
    {
        $request->validate([
            'Comment' => ['required', 'string', 'min:2', 'max:1000'],
        ]);

        $post = DB::table('Blog_Posts')
            ->where('Post_ID', $id)
            ->where('Status', 'Published')
            ->first();

        if (!$post) {
            return redirect()->route('blog.index')->with('error', 'Post not found.');
        }

        DB::table('Blog_Comments')->insert([
            'Post_ID' => $id,
            'User_ID' => Auth::user()->User_ID,
            'Comment' => $request->Comment,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('blog.show', $id)->with('success', 'Comment added successfully.');
    }

    public function destroyComment($id)
    {
        $comment = DB::table('Blog_Comments')
            ->where('Comment_ID', $id)
            ->where('User_ID', Auth::user()->User_ID)
            ->first();

        if (!$comment) {
            return redirect()->back()->with('error', 'You can only delete your own comments.');
        }

        DB::table('Blog_Comments')->where('Comment_ID', $id)->delete();

        return redirect()->back()->with('success', 'Comment deleted successfully.');
    }
}
