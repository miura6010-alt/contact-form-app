<?php

namespace Tests\Unit;

use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class UpdateTagRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_自分自身のタグ名での更新を許可する(): void
    {
        $tag = Tag::factory()->create();

        $request = new UpdateTagRequest;

        $route = new Route('PUT', '/admin/tags/{tag}', []);
        $route->bind($request);
        $route->setParameter('tag', $tag);

        $request->setRouteResolver(fn () => $route);

        $data = ['name' => $tag->name];

        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->passes());
    }

    public function test_重複する更新を拒否する(): void
    {
        $tag = Tag::factory()->create(['name' => '質問']);
        $otherTag = Tag::factory()->create(['name' => '要望']);

        $request = new UpdateTagRequest;

        $route = new Route('PUT', '/admin/tags/{tag}', []);
        $route->bind($request);
        $route->setParameter('tag', $tag);

        $request->setRouteResolver(fn () => $route);

        $data = ['name' => $otherTag->name];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('name'));

    }
}
