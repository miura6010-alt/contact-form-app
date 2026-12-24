<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_タグを新規登録できる(): void
    {
        $user = User::factory()->create();

        $data = Tag::factory()->raw();

        $response = $this->actingAs($user)->post('/admin/tags', $data);

        $response->assertRedirect('/admin');

        $this->assertDatabaseHas('tags', $data);

    }

    public function test_タグの編集画面が表示される(): void
    {
        $user = User::factory()->create();

        $tag = Tag::factory()->create();

        $response = $this->actingAs($user)
            ->get("/admin/tags/{$tag->id}/edit");

        $response->assertStatus(200);
        $response->assertViewIs('admin.tags.edit');
        $response->assertSee($tag->name);
    }

    public function test_タグを更新できる(): void
    {
        $user = User::factory()->create();

        $tag = Tag::factory()->create([
            'name' => '質問',
        ]);

        $data = ['name' => '要望'];

        $response = $this->actingAs($user)
            ->put("/admin/tags/{$tag->id}", $data);

        $response->assertRedirect('/admin');

        $this->assertDatabaseHas('tags', [
            'id' => $tag->id,
            'name' => $data['name'],
        ]);
    }

    public function test_タグを削除できる(): void
    {
        $user = User::factory()->create();

        $tag = Tag::factory()->create();
        $contact = Contact::factory()->create();

        $contact->tags()->attach($tag->id);

        $response = $this->actingAs($user)
            ->delete("/admin/tags/{$tag->id}");

        $response->assertRedirect('/admin');

        $this->assertDatabaseMissing('tags', [
            'id' => $tag->id,
        ]);

        $this->assertDatabaseMissing('contact_tag', [
            'tag_id' => $tag->id,
        ]);

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
        ]);
    }

    public function test_未認証ユーザーはアクセスできない(): void
    {
        $tag = Tag::factory()->create();

        $data = ['name' => '新しいタグ'];

        $this->post('/admin/tags', $data)
            ->assertRedirect('/login');

        $this->get("/admin/tags/{$tag->id}/edit")
            ->assertRedirect('/login');

        $this->put("/admin/tags/{$tag->id}", $data)
            ->assertRedirect('/login');

        $this->delete("/admin/tags/{$tag->id}")
            ->assertRedirect('/login');
    }
}
