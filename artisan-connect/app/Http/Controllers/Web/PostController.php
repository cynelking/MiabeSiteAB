<?php

namespace App\Http\Controllers\Web;

use App\Enums\PostMediaType;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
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
        ]);

        $caption = $data['caption'] ?? null;
        $mediaUrl = null;
        $mediaType = PostMediaType::None;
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
                return back()
                    ->withErrors(['media' => 'Type de fichier non supporté (image ou vidéo uniquement).'])
                    ->withInput();
            }

            $mediaDisk = 'public';
            $mediaPath = $file->store('posts/'.date('Y/m'), $mediaDisk);
            $mediaUrl = '/storage/' . ltrim(str_replace('\\', '/', $mediaPath), '/');
        }

        if (!$caption && !$mediaUrl) {
            return back()
                ->withErrors(['caption' => 'Ajoutez un texte ou un média.'])
                ->withInput();
        }

        Post::create([
            'user_id' => $request->user()->id,
            'caption' => $caption,
            'media_url' => $mediaUrl,
            'media_type' => $mediaUrl ? $mediaType : PostMediaType::None,
            'media_disk' => $mediaDisk,
            'media_path' => $mediaPath,
        ]);

        return back()->with('status', 'Post publié.');
    }

    public function destroy(Request $request, Post $post)
    {
        if ($post->user_id !== $request->user()->id) {
            abort(403);
        }

        $post->delete();

        return back()->with('status', 'Post supprimé.');
    }
}
