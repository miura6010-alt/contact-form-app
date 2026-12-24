<?php

namespace Tests\Unit;

use App\Http\Requests\IndexContactRequest;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class IndexContactRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_正常な検索条件を受け付ける(): void
    {
        $category = Category::factory()->create();

        $data = [
            'keyword' => '山田',
            'gender' => 1,
            'category_id' => $category->id,
            'date' => '2026-12-24',
        ];

        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->passes());

    }

    public function test_不正な性別を拒否する(): void
    {
        $data = ['gender' => 4];

        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('gender'));

    }
}
