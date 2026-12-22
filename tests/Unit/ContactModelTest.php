<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_お問い合わせが特定のカテゴリに属している(): void
    {
        // Arrange：準備
        $category = Category::factory()->create();
        $contact = Contact::factory()->create(['category_id' => $category->id]);

        // Assert：検証
        $this->assertInstanceOf(Category::class, $contact->category);
        $this->assertEquals($category->id, $contact->category->id);
    }

    public function test_お問い合わせが複数のタグと同期できる(): void
    {
        // Arrange：準備
        $contact = Contact::factory()->create();
        $tags = Tag::factory()->count(5)->create();

        // Act：実行
        $contact->tags()->sync($tags->modelKeys());

        // Assert：検証
        $this->assertCount(5, $contact->tags);
        
        $this->assertEqualsCanonicalizing(
            $tags->modelKeys(),
            $contact->tags->modelKeys()
        );
    }
}
