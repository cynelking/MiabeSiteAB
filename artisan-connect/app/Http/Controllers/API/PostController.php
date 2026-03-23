<?php

namespace App\Http\Controllers\API;

use App\Enums\PostMediaType;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostComment;
use App\Models\PostFavorite;
use App\Models\PostLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::query()
            ->with(['author', 'likes', 'favorites'])
            ->orderByDesc('id')
            ->paginate(15);

        return response()->json($posts);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'caption' => ['nullable', 'string'],
            'media' => [
                'nullable',
                'file',
                'max:51200', // 50MB
                'mimetypes:image/jpeg,image/png,image/webp,image/avif,image/gif,video/mp4,video/webm,video/quicktime',
            ],
            'media_url' => ['nullable', 'string', 'max:2048'],
            'media_type' => ['nullable', 'string', 'in:image,video,none'],
        ]);

        $caption = $data['caption'] ?? null;
        $mediaUrl = $data['media_url'] ?? null;
        $mediaType = PostMediaType::tryFrom($data['media_type'] ?? 'none') ?? PostMediaType::None;
        $mediaDisk = null;
        $mediaPath = null;

        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $mime = (string) ($file?->getMimeType() ?? '');

            if (str_starts_with($mime, 'image/')) {
                $mediaType = PostMediaType::Image;
            } elseif (str_starts_with($mime, 'video/')) {
                $mediaType = PostMediaType::Video;
            } else {
                return response()->json(['message' => 'Unsupported media type'], 422);
            }

            $mediaDisk = 'public';
            $mediaPath = $file->store('posts/'.date('Y/m'), $mediaDisk);
            $mediaUrl = '/storage/' . ltrim(str_replace('\\', '/', $mediaPath), '/');
        }

        if (!$caption && !$mediaUrl) {
            return response()->json(['message' => 'caption or media is required'], 422);
        }

        if (!$mediaUrl) {
            $mediaType = PostMediaType::None;
        }

        $post = Post::create([
            'user_id' => $request->user()->id,
            'caption' => $caption,
            'media_url' => $mediaUrl,
            'media_type' => $mediaType,
            'media_disk' => $mediaDisk,
            'media_path' => $mediaPath,
        ]);

        return response()->json(['post' => $post->load('author')], 201);
    }

    public function show(Post $post)
    {
        return response()->json([
            'post' => $post->load(['author', 'comments.user', 'likes', 'favorites', 'originalPost']),
        ]);
    }

    public function destroy(Request $request, Post $post)
    {
        if ($post->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $post->delete();

        return response()->json(['message' => 'Deleted']);
    }

    public function like(Request $request, Post $post)
    {
        PostLike::firstOrCreate([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
        ]);

        return response()->json(['liked' => true]);
    }

    public function unlike(Request $request, Post $post)
    {
        PostLike::where('post_id', $post->id)
            ->where('user_id', $request->user()->id)
            ->delete();

        return response()->json(['liked' => false]);
    }

    public function favorite(Request $request, Post $post)
    {
        PostFavorite::firstOrCreate([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
        ]);

        return response()->json(['favorited' => true]);
    }

    public function unfavorite(Request $request, Post $post)
    {
        PostFavorite::where('post_id', $post->id)
            ->where('user_id', $request->user()->id)
            ->delete();

        return response()->json(['favorited' => false]);
    }

    public function comment(Request $request, Post $post)
    {
        $data = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $comment = PostComment::create([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        return response()->json(['comment' => $comment->load('user')], 201);
    }

    public function share(Request $request, Post $post)
    {
        $data = $request->validate([
            'caption' => ['nullable', 'string'],
        ]);

        $shared = Post::create([
            'user_id' => $request->user()->id,
            'caption' => $data['caption'] ?? null,
            'media_type' => PostMediaType::None,
            'shared_post_id' => $post->id,
        ]);

        return response()->json(['post' => $shared->load(['author', 'originalPost'])], 201);
    }
}
