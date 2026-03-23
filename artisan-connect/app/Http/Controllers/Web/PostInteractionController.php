<?php

namespace App\Http\Controllers\Web;

use App\Enums\PostMediaType;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostComment;
use App\Models\PostFavorite;
use App\Models\PostLike;
use App\Notifications\InAppNotification;
use Illuminate\Http\Request;

class PostInteractionController extends Controller
{
    public function like(Request $request, Post $post)
    {
        PostLike::firstOrCreate([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
        ]);

        if ($post->user_id !== $request->user()->id) {
            $post->author?->notify(new InAppNotification(
                'Nouveau like',
                $request->user()->name . ' a aime votre publication.',
                route('posts.index'),
                'like'
            ));
        }

        return back()->with('status', 'Publication aimée.');
    }

    public function unlike(Request $request, Post $post)
    {
        PostLike::query()
            ->where('post_id', $post->id)
            ->where('user_id', $request->user()->id)
            ->delete();

        return back()->with('status', 'Like retiré.');
    }

    public function favorite(Request $request, Post $post)
    {
        PostFavorite::firstOrCreate([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Publication ajoutée aux favoris.');
    }

    public function unfavorite(Request $request, Post $post)
    {
        PostFavorite::query()
            ->where('post_id', $post->id)
            ->where('user_id', $request->user()->id)
            ->delete();

        return back()->with('status', 'Publication retirée des favoris.');
    }

    public function comment(Request $request, Post $post)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:1500'],
        ]);

        PostComment::create([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        if ($post->user_id !== $request->user()->id) {
            $post->author?->notify(new InAppNotification(
                'Nouveau commentaire',
                $request->user()->name . ' a commente votre publication.',
                route('posts.index'),
                'comment'
            ));
        }

        return back()->with('status', 'Commentaire ajouté.');
    }

    public function share(Request $request, Post $post)
    {
        $data = $request->validate([
            'caption' => ['nullable', 'string', 'max:1500'],
        ]);

        Post::create([
            'user_id' => $request->user()->id,
            'caption' => $data['caption'] ?? null,
            'media_type' => PostMediaType::None,
            'shared_post_id' => $post->id,
        ]);

        return back()->with('status', 'Publication partagée.');
    }
}
