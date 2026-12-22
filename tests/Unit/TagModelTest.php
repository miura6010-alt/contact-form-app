<?php

namespace Tests\Unit;

use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_一つのタグが複数のお問い合わせと紐づいている(): void
    {
        // Arrange：準備
        $tag = Tag::factory()->create();
        $contacts = Contact::factory()->count(5)->create();

        // Act：実行
        $tag->contacts()->sync($contacts->modelKeys());

        // Assert：検証
        $this->assertCount(5, $tag->contacts);

        $this->assertEqualsCanonicalizing(
            $contacts->modelKeys(),
            $tag->contacts->modelKeys()
        );
    }
}
