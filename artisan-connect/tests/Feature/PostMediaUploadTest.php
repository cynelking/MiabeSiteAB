<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PostMediaUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_cannot_publish_posts(): void
    {
        $user = User::factory()->create(['role' => 'client']);
        Sanctum::actingAs($user);

        $this->post('/api/v1/posts', ['caption' => 'Hello'], ['Accept' => 'application/json'])
            ->assertStatus(403)
            ->assertJson(['message' => 'Forbidden']);
    }

    public function test_artisan_can_publish_post_with_image_upload(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'artisan']);
        Sanctum::actingAs($user);

        $file = UploadedFile::fake()->create('photo.jpg', 250, 'image/jpeg');

        $response = $this->post('/api/v1/posts', [
            'caption' => 'Nouvelle rÃ©alisation',
            'media' => $file,
        ], ['Accept' => 'application/json']);

        $response->assertStatus(201);

        $post = Post::query()->firstOrFail();
        $this->assertSame('image', $post->media_type->value);
        $this->assertNotNull($post->media_path);
        $this->assertNotNull($post->media_url);

        Storage::disk('public')->assertExists($post->media_path);
    }
}
