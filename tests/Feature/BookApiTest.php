<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Category::create([
            'id' => 1,
            'name' => '技術書'
        ]);
    }

    public function test_index_returns_200_and_books(): void
    {
        Book::factory()->count(3)->create(['category_id' => 1]);

        $response = $this->getJson('/api/books');

        $response->assertStatus(200)
                 ->assertJsonCount(3, 'data');
    }

    public function test_show_returns_404_for_non_existent_id(): void
    {
        $response = $this->getJson('/api/books/99999');

        $response->assertStatus(404);
    }

    public function test_store_returns_422_when_validation_fails(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/books', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['title', 'author', 'category_id', 'price']);
    }

    public function test_store_returns_401_when_unauthenticated(): void
    {
        $data = [
            'title' => 'テスト本',
            'author' => 'テスト著者',
            'category_id' => 1,
            'price' => 1500
        ];

        $response = $this->postJson('/api/books', $data);

        $response->assertStatus(401);
    }

    public function test_store_creates_book_when_authenticated(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user); // 認証済み状態にする

        $data = [
            'title' => 'テスト本',
            'author' => 'テスト著者',
            'category_id' => 1,
            'price' => 1500
        ];

        $response = $this->postJson('/api/books', $data);

        $response->assertStatus(201)
                 ->assertJsonPath('data.title', 'テスト本');
                 
        $this->assertDatabaseHas('books', ['title' => 'テスト本']);
    }
}