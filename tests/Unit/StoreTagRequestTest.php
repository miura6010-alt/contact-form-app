<?php

namespace Tests\Unit;

use App\Http\Requests\StoreTagRequest;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreTagRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_正常なタグを受け付ける(): void
    {
        $tag = Tag::factory()->raw();

        $request = new StoreTagRequest;
        $validator = Validator::make($tag, $request->rules());
        $this->assertTrue($validator->passes());
    }

    public function test_未入力を拒否する(): void
    {
        $tag = Tag::factory()->raw([
            'name' => '',
        ]);

        $request = new StoreTagRequest;
        $validator = Validator::make($tag, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));
    }

    public function test_51文字以上を拒否する(): void
    {
        $tag = Tag::factory()->raw([
            'name' => str_repeat('a', 51),
        ]);

        $request = new StoreTagRequest;
        $validator = Validator::make($tag, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));
    }

    public function test_重複するタグ名を拒否する(): void
    {
        $existingTag = Tag::factory()->create();

        $tag = Tag::factory()->raw([
            'name' => $existingTag->name,
        ]);

        $request = new StoreTagRequest;
        $validator = Validator::make($tag, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));
    }
}
