<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        return response()->json(Post::all());
    }

    public function getPostByUserId(string $userId)
    {
        $user = User::find($userId);
        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        if (Auth::user()->id !== $userId) {
            return response()->json(['message' => 'You are not authorized to access this post'], 403);
        }

        return response()->json(Post::where('user_id', $userId)->get());
    }

    public function getPostByCategory(string $category)
    {
        return response()->json(Post::where('category', $category)->get());
    }

    public function getPostByTags(string $tags)
    {
        return response()->json(Post::where('tags', $tags)->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:5120'],
            'author' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'tags' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:50'],
            'published_at' => ['required', 'string', 'max:255'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        if ((int) Auth::id() !== (int) $validated['user_id']) {
            return response()->json(['message' => 'You are not authorized to create this post'], 403);
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        $post = Post::create($validated);
        $post->image_url = $post->image ? Storage::url($post->image) : null;

        return response()->json($post, 201);
    }

    public function update(Request $request, string $id)
    {
        $post = Post::find($id);
        if (! $post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        if ((int) Auth::id() !== (int) $post->user_id) {
            return response()->json(['message' => 'You are not authorized to update this post'], 403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:5120'],
            'author' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'tags' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:50'],
            'published_at' => ['required', 'string', 'max:255'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        if ((int) $validated['user_id'] !== (int) $post->user_id) {
            return response()->json(['message' => 'User mismatch for this post'], 422);
        }

        if ($request->hasFile('image')) {
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }
            $validated['image'] = $request->file('image')->store('posts', 'public');
        } else {
            unset($validated['image']);
        }

        $post->update($validated);
        $post->image_url = $post->image ? Storage::url($post->image) : null;

        return response()->json($post);
    }

    public function destroy(string $id)
    {
        $post = Post::find($id);
        if (! $post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        if ((int) Auth::id() !== (int) $post->user_id) {
            return response()->json(['message' => 'You are not authorized to delete this post'], 403);
        }

        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return response()->json($post);
    }
}


?>