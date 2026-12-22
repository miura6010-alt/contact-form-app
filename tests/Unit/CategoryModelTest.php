<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_一つのカテゴリーから、紐づく複数のお問い合わせが正しく取得できる(): void
    {
        // Arrange：準備
        $category = Category::factory()->create();

        $contacts = Contact::factory()->count(5)->create(['category_id' => $category->id]);

        // Assert：検証
        $this->assertCount(5, $category->contacts);

        $this->assertEqualsCanonicalizing(
            $contacts->modelKeys(),
            $category->contacts->modelKeys()
        );

    }
}
