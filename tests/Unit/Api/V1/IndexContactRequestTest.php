<?php

namespace Tests\Unit\Api\V1;

use App\Http\Requests\Api\V1\IndexContactRequest;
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
            'page' => 1,
            'per_page' => 20,
        ];

        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->passes());
    }

    public function test_キーワードが256文字以上の場合、拒否する(): void
    {
        $data = [
            'keyword' => str_repeat('a', 256),
        ];

        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('keyword'));

    }

    public function test_性別が不正な場合、拒否する(): void
    {
        $data = [
            'gender' => 4,
        ];

        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('gender'));

    }

    public function test_存在しないカテゴリの場合、拒否する(): void
    {
        $data = [
            'category_id' => 99999,
        ];

        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('category_id'));

    }

    public function test_日付が不正な場合、拒否する(): void
    {
        $data = [
            'date' => 'invalid-date',
        ];

        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('date'));

    }

    public function test_取得件数が上限を超える場合、拒否する(): void
    {
        $data = [
            'per_page' => 101,
        ];

        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('per_page'));

    }

    public function test_取得件数が下限を下回る場合、拒否する(): void
    {
        $data = [
            'per_page' => 0,
        ];

        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('per_page'));

    }

    public function test_ページ番号が不正な場合、拒否する(): void
    {
        $data = [
            'page' => 0,
        ];

        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('page'));

    }

    public function test_検索条件が指定されていない場合、受け付ける(): void
    {
        $data = [];

        $request = new IndexContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->passes());
    }
}
