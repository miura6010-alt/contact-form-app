<?php

namespace Tests\Unit\Api\V1;

use App\Http\Requests\Api\V1\StoreContactRequest;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreContactRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_正常な入力値を受け付ける(): void
    {
        $tag = Tag::factory()->create();

        $data = Contact::factory()->raw([
            'tag_ids' => [$tag->id],
        ]);

        $request = new StoreContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->passes());
    }

    public function test_必須項目が未入力の場合、拒否する(): void
    {
        $data = [];

        $request = new StoreContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->errors()->has('first_name'));
        $this->assertTrue($validator->errors()->has('last_name'));
        $this->assertTrue($validator->errors()->has('gender'));
        $this->assertTrue($validator->errors()->has('email'));
        $this->assertTrue($validator->errors()->has('tel'));
        $this->assertTrue($validator->errors()->has('address'));
        $this->assertTrue($validator->errors()->has('category_id'));
        $this->assertTrue($validator->errors()->has('detail'));
    }

    public function test_性別が不正な場合、拒否する(): void
    {
        $data = Contact::factory()->raw([
            'gender' => '4',
        ]);

        $request = new StoreContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('gender'));
    }

    public function test_メールアドレスが不正な場合、拒否する(): void
    {
        $data = Contact::factory()->raw([
            'email' => 'test_mail',
        ]);

        $request = new StoreContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('email'));
    }

    public function test_電話番号が不正な場合、拒否する(): void
    {
        $data = Contact::factory()->raw([
            'tel' => 'test_tel',
        ]);

        $request = new StoreContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('tel'));
    }

    public function test_存在しないカテゴリの場合、拒否する(): void
    {
        $data = Contact::factory()->raw([
            'category_id' => '999999999',
        ]);

        $request = new StoreContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('category_id'));
    }

    public function test_お問い合わせ内容が120文字を超える場合、拒否する(): void
    {
        $data = Contact::factory()->raw([
            'detail' => str_repeat('a', 121),
        ]);

        $request = new StoreContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('detail'));
    }

    public function test_存在しないタグの場合、拒否する(): void
    {
        $data = Contact::factory()->raw([
            'tag_ids' => [999999],
        ]);

        $request = new StoreContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('tag_ids.0'));
    }

    public function test_タグが配列ではない場合、拒否する(): void
    {
        $data = Contact::factory()->raw([
            'tag_ids' => '1',
        ]);

        $request = new StoreContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('tag_ids'));
    }

    public function test_任意項目が未入力の場合、受け付ける(): void
    {
        $data = Contact::factory()->raw([
            'building' => null,
            'tag_ids' => null,
        ]);

        $request = new StoreContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->passes());
    }
}
