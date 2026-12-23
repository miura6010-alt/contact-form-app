<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_認証されたユーザーは管理ダッシュボードにアクセスできる(): void
    {
        // Arrange：準備
        $user = User::factory()->create();

        // Act：実行
        $response = $this->actingAs($user)->get('/admin');

        // Assert：検証
        $response->assertStatus(200);
    }

    public function test_未認証ユーザーはログイン画面にリダイレクトされる(): void
    {
        // Act：実行
        $response = $this->get('/admin');

        // Assert：検証
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }
}
