<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_キーワードで検索できる(): void
    {
        $user = User::factory()->create();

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
            $response = $this->actingAs($user)
                ->get('/admin?keyword='.urlencode($keyword));

            $response->assertStatus(200);

            $contacts = $response->viewData('contacts');

            $this->assertCount(1, $contacts);
            $this->assertEquals($matched->id, $contacts->first()->id);
        }
    }

    public function test_性別で検索できる(): void
    {
        $user = User::factory()->create();

        $male = Contact::factory()->create([
            'gender' => 1,
        ]);

        Contact::factory()->create([
            'gender' => 2,
        ]);

        $response = $this->actingAs($user)
            ->get('/admin?gender=1');

        $response->assertStatus(200);

        $contacts = $response->viewData('contacts');

        $this->assertCount(1, $contacts);
        $this->assertEquals($male->id, $contacts->first()->id);
    }

    public function test_カテゴリで検索できる(): void
    {
        $user = User::factory()->create();

        $category1 = Category::factory()->create();
        $category2 = Category::factory()->create();

        $matched = Contact::factory()->create([
            'category_id' => $category1->id,
        ]);

        Contact::factory()->create([
            'category_id' => $category2->id,
        ]);

        $response = $this->actingAs($user)
            ->get("/admin?category_id={$category1->id}");

        $response->assertStatus(200);

        $contacts = $response->viewData('contacts');

        $this->assertCount(1, $contacts);
        $this->assertEquals($matched->id, $contacts->first()->id);
    }

    public function test_日付で検索できる(): void
    {
        $user = User::factory()->create();

        $matched = Contact::factory()->create([
            'created_at' => '2026-12-24 10:00:00',
        ]);

        Contact::factory()->create([
            'created_at' => '2026-12-23 10:00:00',
        ]);

        $response = $this->actingAs($user)
            ->get('/admin?date=2026-12-24');

        $response->assertStatus(200);

        $contacts = $response->viewData('contacts');

        $this->assertCount(1, $contacts);
        $this->assertEquals($matched->id, $contacts->first()->id);
    }

    public function test_ページネーションが正常に機能する(): void
    {
        $user = User::factory()->create();

        Contact::factory()->count(10)->create();

        $response = $this->actingAs($user)
            ->get('/admin');

        $response->assertStatus(200);

        $contacts = $response->viewData('contacts');

        $this->assertCount(7, $contacts);
        $this->assertEquals(10, $contacts->total());
        $this->assertEquals(2, $contacts->lastPage());
    }

    public function test_お問い合わせの詳細が表示される(): void
    {
        $user = User::factory()->create();

        $contact = Contact::factory()->create();

        $response = $this->actingAs($user)
            ->get("/admin/contacts/{$contact->id}");

        $response->assertStatus(200);
        $response->assertViewIs('admin.show');

        $response->assertSeeText($contact->first_name);
        $response->assertSeeText($contact->last_name);
        $response->assertSeeText($contact->email);
        $response->assertSeeText($contact->category->content);
    }

    public function test_お問い合わせを削除できる(): void
    {
        $user = User::factory()->create();

        $contact = Contact::factory()->create();

        $response = $this->actingAs($user)
            ->delete("/admin/contacts/{$contact->id}");

        $response->assertRedirect('/admin');

        $this->assertDatabaseMissing('contacts', [
            'id' => $contact->id,
        ]);
    }
}
