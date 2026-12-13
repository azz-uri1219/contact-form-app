<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Tag;
use App\Models\Contact;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeatureTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function フォーム画面が表示される(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('contact.index');
        $response->assertViewHasAll([
            'contacts',
            'categories',
            'tags',
        ]);
    }

    /** @test */
    public function サンクスページが表示される(): void
    {
        $response = $this->get('/thanks');

        $response->assertStatus(200);
        $response->assertViewIs('contact.thanks');
    }

    /** @test */
    public function 認証されたユーザーは管理画面を表示できる(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin'));
        $this->assertAuthenticatedAs($user);
    }

    /** @test */
    public function 未認証ユーザーはログイン画面にリダイレクトされる(): void
    {
        $response = $this->get(route('admin'));

        $response->assertRedirect('login');
    }

    /** @test */
    public function 問い合わせを正しく入力した際は確認ページが表示される(): void
    {
        $category = Category::create([
            'content' => '商品のお届けについて',
        ]);

        $response = $this->post('/contacts/confirm', [
            'category_id' => $category->id,
            'first_name' => '瓜原',
            'last_name' => '優生',
            'gender' => 1,
            'email' => 'test@email.com',
            'tel' => '00000000000',
            'address' => '東京都○○○○×××',
            'building' => 'コーポ',
            'detail' => 'これはテストです',
        ]);

        $response->assertViewIs('contact.confirm');
        $response->assertViewHasAll([
            'validated',
            'category',
            'tags',
        ]);
    }

    /** @test */
    public function 問い合わせ内容のバリデーションエラー時はリダイレクトされエラーが出力される(): void
    {
        $category = Category::create([
            'content' => '商品のお届けについて',
        ]);

        $response = $this->post('/contacts/confirm', [
            'category_id' => $category->id,
            'first_name' => '',
            'last_name' => '優生',
            'gender' => 1,
            'email' => 'test@email.com',
            'tel' => '00000000000',
            'address' => '東京都○○○○×××',
            'building' => 'コーポ',
            'detail' => 'これはテストです',
        ]);

        $response->assertSessionHasErrors('first_name');
    }

    /** @test */
    public function 問い合わせが正常に送信される(): void
    {
        $category = Category::create([
            'content' => '商品のお届けについて',
        ]);

        $tag = Tag::create([
            'name' => '商品について',
        ]);

        $response = $this->post('/contacts', [
            'category_id' => $category->id,
            'first_name' => '瓜原',
            'last_name' => '優生',
            'gender' => 1,
            'email' => 'test@email.com',
            'tel' => '00000000000',
            'address' => '東京都○○○○×××',
            'building' => 'コーポ',
            'detail' => 'これはテストです',
            'tag_ids' => [$tag->id],
        ]);

        $response->assertRedirect('/thanks');
        $this->assertDatabaseHas('contacts', [
            'category_id' => $category->id,
            'first_name' => '瓜原',
            'last_name' => '優生',
            'gender' => 1,
            'email' => 'test@email.com',
            'tel' => '00000000000',
            'address' => '東京都○○○○×××',
            'building' => 'コーポ',
            'detail' => 'これはテストです',

        ]);
        $this->assertDatabaseHas(('contact_tag'), [
            'contact_id' => 1,
            'tag_id' => $tag->id,
        ]);
    }

    /** @test */
    public function 確認画面においても問い合わせ内容のバリデーションエラー時はリダイレクトされエラーが出力される(): void
    {
        $category = Category::create([
            'content' => '商品のお届けについて',
        ]);

        $tag = Tag::create([
            'name' => '商品について',
        ]);

        $response = $this->post('/contacts', [
            'category_id' => $category->id,
            'first_name' => '瓜原',
            'last_name' => '優生',
            'gender' => 1,
            'email' => 'test@email.com',
            'tel' => '00000000000',
            'address' => '',
            'building' => 'コーポ',
            'detail' => 'これはテストです',
            'tag_ids' => [$tag->id],
        ]);

        $response->assertSessionHasErrors('address');
    }
}
