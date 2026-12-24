<?php

namespace Tests\Unit;

use App\Http\Requests\StoreContactRequest;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreContactRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_正常な入力データが通過する()
    {
        $tags = Tag::factory()->count(3)->create();

        $data = Contact::factory()->raw([
            'tag_ids' => $tags->modelKeys(),
        ]);

        $request = new StoreContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->passes());
    }

    public function test_不正な電話番号形式を拒否する()
    {
        $tags = Tag::factory()->count(3)->create();

        $data = Contact::factory()->raw([
            'tel' => '123-4567-890', // 不正な電話番号形式
            'tag_ids' => $tags->modelKeys(),
        ]);

        $request = new StoreContactRequest;
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('tel'));
    }
}
