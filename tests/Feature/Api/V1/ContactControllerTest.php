<?php

namespace Tests\Feature\Api\V1;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_お問い合わせ一覧を取得できる(): void
    {
        Contact::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/contacts');

        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
    }

    public function test_キーワードで検索できる(): void
    {
        $matched = Contact::factory()->create([
            'last_name' => '山田',
            'first_name' => '太郎',
            'email' => 'yamada@example.com',
        ]);

        Contact::factory()->create([
            'last_name' => '佐藤',
            'first_name' => '花子',
            'email' => 'sato@example.com',
        ]);

        foreach (['山', '太', 'yamada'] as $keyword) {
            $response = $this->getJson(
                '/api/v1/contacts?keyword='.urlencode($keyword)
            );

            $response->assertStatus(200);
            $response->assertJsonCount(1, 'data');
            $response->assertJsonPath('data.0.id', $matched->id);
        }
    }

    public function test_性別で検索できる(): void
    {
        $male = Contact::factory()->create([
            'gender' => 1,
        ]);

        Contact::factory()->create([
            'gender' => 2,
        ]);

        $response = $this->getJson('/api/v1/contacts?gender=1');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.id', $male->id);
    }

    public function test_カテゴリで検索できる(): void
    {
        $category1 = Category::factory()->create();
        $category2 = Category::factory()->create();

        $matched = Contact::factory()->create([
            'category_id' => $category1->id,
        ]);

        Contact::factory()->create([
            'category_id' => $category2->id,
        ]);

        $response = $this->getJson(
            "/api/v1/contacts?category_id={$category1->id}"
        );

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.id', $matched->id);
    }

    public function test_日付で検索できる(): void
    {
        $matched = Contact::factory()->create([
            'created_at' => '2026-12-24 10:00:00',
        ]);

        Contact::factory()->create([
            'created_at' => '2026-12-23 10:00:00',
        ]);

        $response = $this->getJson('/api/v1/contacts?date=2026-12-24');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.id', $matched->id);
    }

    public function test_ページネーションが正常に機能する(): void
    {
        Contact::factory()->count(10)->create();

        $response = $this->getJson('/api/v1/contacts?per_page=7');

        $response->assertStatus(200);
        $response->assertJsonCount(7, 'data');
        $response->assertJsonPath('meta.total', 10);
        $response->assertJsonPath('meta.last_page', 2);
        $response->assertJsonPath('meta.per_page', 7);
        $response->assertJsonPath('meta.current_page', 1);

        $response = $this->getJson('/api/v1/contacts?per_page=7&page=2');

        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
        $response->assertJsonPath('meta.current_page', 2);
    }

    public function test_検索条件が不正な場合422を返す(): void
    {
        $response = $this->getJson('/api/v1/contacts?gender=4');

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['gender']);
    }

    public function test_お問い合わせ詳細を取得できる(): void
    {
        $contact = Contact::factory()->create();

        $response = $this->getJson("/api/v1/contacts/{$contact->id}");

        $response->assertStatus(200);
        $response->assertJsonPath('data.id', $contact->id);
        $response->assertJsonPath('data.first_name', $contact->first_name);
        $response->assertJsonPath('data.last_name', $contact->last_name);
        $response->assertJsonPath('data.email', $contact->email);
        $response->assertJsonPath('data.category.content', $contact->category->content);
    }

    public function test_存在しないお問い合わせの詳細取得は404を返す(): void
    {
        $response = $this->getJson('/api/v1/contacts/99999');

        $response->assertStatus(404);
        $response->assertJsonPath(
            'error', 'お問い合わせが見つかりませんでした。'
        );
    }

    public function test_お問い合わせを登録できる(): void
    {
        $tags = Tag::factory()->count(3)->create();

        $data = Contact::factory()->raw([
            'tag_ids' => $tags->modelKeys(),
        ]);

        $response = $this->postJson('/api/v1/contacts', $data);

        $response->assertStatus(201);
        $response->assertJsonPath('data.email', $data['email']);
        $response->assertJsonCount(3, 'data.tags');

        $contactData = $data;
        unset($contactData['tag_ids']);

        $this->assertDatabaseHas('contacts', $contactData);

        $contactId = $response->json('data.id');

        foreach ($tags as $tag) {
            $this->assertDatabaseHas('contact_tag', [
                'contact_id' => $contactId,
                'tag_id' => $tag->id,
            ]);
        }
    }

    public function test_登録時の入力値が不正な場合422を返す(): void
    {
        $data = Contact::factory()->raw([
            'email' => 'invalid-email',
        ]);

        $response = $this->postJson('/api/v1/contacts', $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_お問い合わせを更新できる(): void
    {
        $contact = Contact::factory()->create();

        $oldTag = Tag::factory()->create();
        $contact->tags()->attach($oldTag->id);

        $newTag = Tag::factory()->create();

        $data = Contact::factory()->raw([
            'email' => 'updated@example.com',
            'tag_ids' => [$newTag->id],
        ]);

        $response = $this->putJson(
            "/api/v1/contacts/{$contact->id}", $data
        );

        $response->assertStatus(200);
        $response->assertJsonPath('data.email', $data['email']);
        $response->assertJsonCount(1, 'data.tags');
        $response->assertJsonPath('data.tags.0.id', $newTag->id);

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'email' => $data['email'],
        ]);

        $this->assertDatabaseHas('contact_tag', [
            'contact_id' => $contact->id,
            'tag_id' => $newTag->id,
        ]);

        $this->assertDatabaseMissing('contact_tag', [
            'contact_id' => $contact->id,
            'tag_id' => $oldTag->id,
        ]);
    }

    public function test_存在しないお問い合わせの更新は404を返す(): void
    {
        $data = Contact::factory()->raw();

        $response = $this->putJson('/api/v1/contacts/99999', $data);

        $response->assertStatus(404);
        $response->assertJsonPath(
            'error', 'お問い合わせが見つかりませんでした。'
        );
    }

    public function test_更新時の入力値が不正な場合422を返す(): void
    {
        $contact = Contact::factory()->create();

        $data = Contact::factory()->raw([
            'email' => 'test-email',
        ]);

        $response = $this->putJson(
            "/api/v1/contacts/{$contact->id}", $data
        );

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'email' => $contact->email,
        ]);
    }

    public function test_お問い合わせを削除できる(): void
    {
        $contact = Contact::factory()->create();

        $tag = Tag::factory()->create();
        $contact->tags()->attach($tag->id);

        $response = $this->deleteJson("/api/v1/contacts/{$contact->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('contacts', [
            'id' => $contact->id,
        ]);

        $this->assertDatabaseMissing('contact_tag', [
            'contact_id' => $contact->id,
        ]);
    }

    public function test_存在しないお問い合わせの削除は404を返す(): void
    {
        $response = $this->deleteJson('/api/v1/contacts/99999');

        $response->assertStatus(404);
        $response->assertJsonPath(
            'error', 'お問い合わせが見つかりませんでした。'
        );
    }
}
