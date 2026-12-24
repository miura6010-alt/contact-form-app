<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_お問い合わせ入力画面が正常に表示される(): void
    {
        $categories = Category::factory()->count(5)->create();
        $tags = Tag::factory()->count(5)->create();

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertViewIs('contact.index')
            ->assertViewHas('categories')
            ->assertViewHas('tags');

        foreach ($categories as $category) {
            $response->assertSee($category->content);
        }

        foreach ($tags as $tag) {
            $response->assertSee($tag->name);
        }
    }

    public function test_サンクスページが正常に表示される(): void
    {
        $response = $this->get('/thanks');

        $response->assertStatus(200)
            ->assertViewIs('contact.thanks');
    }

    public function test_正常な入力で確認画面が表示される(): void
    {
        $tags = Tag::factory()->count(3)->create();

        $data = Contact::factory()->raw([
            'tag_ids' => $tags->modelKeys(),
        ]);

        $category = Category::find($data['category_id']);

        $response = $this->post('/contacts/confirm', $data);

        $response->assertStatus(200)
            ->assertViewIs('contact.confirm')
            ->assertSeeText([
                $data['first_name'],
                $data['last_name'],
                $data['email'],
                $category->content,
            ]);

        foreach ($tags as $tag) {
            $response->assertSeeText($tag->name);
        }
    }

    public function test_不正な入力では確認画面に遷移できない(): void
    {
        $data = Contact::factory()->raw([
            'email' => 'invalid-email',
        ]);

        $response = $this->from('/')
            ->post('/contacts/confirm', $data);

        $response->assertRedirect('/')
            ->assertSessionHasErrors('email');
    }

    public function test_お問い合わせが正常に登録される(): void
    {
        $tags = Tag::factory()->count(3)->create();

        $data = Contact::factory()->raw([
            'tag_ids' => $tags->modelKeys(),
        ]);

        $response = $this->post('/contacts', $data);

        $response->assertRedirect('/thanks');

        $contactData = $data;
        unset($contactData['tag_ids']);

        $this->assertDatabaseHas('contacts', $contactData);

        $contact = Contact::where('email', $data['email'])->firstOrFail();

        foreach ($tags as $tag) {
            $this->assertDatabaseHas('contact_tag', [
                'contact_id' => $contact->id,
                'tag_id' => $tag->id,
            ]);
        }
    }

    public function test_不正な入力ではお問い合わせが登録されない(): void
    {
        $data = Contact::factory()->raw([
            'email' => 'invalid-email',
        ]);

        $response = $this->from('/')
            ->post('/contacts', $data);

        $response->assertRedirect('/')
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('contacts', 0);
        $this->assertDatabaseCount('contact_tag', 0);
    }
}
