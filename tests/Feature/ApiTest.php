<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test successful user registration.
     */
    public function test_register_successfully(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Mohamed',
            'email' => 'mohamed@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'token',
                    'user' => ['id', 'name', 'email']
                ]
            ])
            ->assertJson([
                'status' => true,
                'message' => 'تم التسجيل بنجاح',
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'mohamed@example.com',
            'name' => 'Mohamed',
        ]);
    }

    /**
     * Test registration validation errors.
     */
    public function test_register_validation_errors(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => '123', // less than 6 chars
            'password_confirmation' => 'different',
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'status',
                'message',
                'errors' => ['name', 'email', 'password']
            ])
            ->assertJson([
                'status' => false,
                'message' => 'خطأ فالبيانات',
            ]);
    }

    /**
     * Test successful login.
     */
    public function test_login_successfully(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'token',
                    'user' => ['id', 'name', 'email']
                ]
            ])
            ->assertJson([
                'status' => true,
                'message' => 'تم تسجيل الدخول بنجاح',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ]
                ]
            ]);
    }

    /**
     * Test login failure due to bad credentials.
     */
    public function test_login_bad_credentials(): void
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'status' => false,
                'message' => 'بيانات الدخول غير صحيحة',
            ]);
    }

    /**
     * Test getting current authenticated user.
     */
    public function test_get_authenticated_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/user');

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'بيانات المستخدم',
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ]
            ]);
    }

    /**
     * Test getting user when unauthenticated.
     */
    public function test_unauthenticated_user_access(): void
    {
        $response = $this->getJson('/api/user');

        $response->assertStatus(401);
    }

    /**
     * Test successful logout.
     */
    public function test_logout_successfully(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/logout');

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'تم تسجيل الخروج بنجاح',
            ]);
    }

    /**
     * Test that a revoked token cannot be used.
     */
    public function test_cannot_access_route_with_revoked_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        // Revoke the token
        $user->tokens()->delete();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/user');

        $response->assertStatus(401);
    }

    /**
     * Test books index route with pagination and distinct categories.
     */
    public function test_books_index(): void
    {
        // Seed some books
        Book::create([
            'title' => 'Laravel Guide',
            'author' => 'Taylor',
            'isbn' => '1234567890',
            'category' => 'Development',
            'description' => 'A guide to Laravel development.',
            'publication_year' => 2024,
            'publisher' => 'OReilly',
            'pages' => 300,
            'language' => 'en',
            'available_copies' => 5,
            'total_copies' => 5,
        ]);

        Book::create([
            'title' => 'Management Principles',
            'author' => 'Peter Drucker',
            'isbn' => '0987654321',
            'category' => 'Management',
            'description' => 'A guide to management.',
            'publication_year' => 2021,
            'publisher' => 'Harvard',
            'pages' => 250,
            'language' => 'en',
            'available_copies' => 3,
            'total_copies' => 3,
        ]);

        $response = $this->getJson('/api/books');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'books' => ['data', 'current_page', 'per_page', 'total'],
                    'categories'
                ]
            ])
            ->assertJson([
                'status' => true,
                'message' => 'قائمة الكتب',
            ]);

        $this->assertEquals(2, count($response->json('data.books.data')));
        $this->assertEquals(['Development', 'Management'], $response->json('data.categories'));
    }

    /**
     * Test show book details route.
     */
    public function test_book_show(): void
    {
        $book = Book::create([
            'title' => 'Laravel Guide',
            'author' => 'Taylor',
            'isbn' => '1234567890',
            'category' => 'Development',
            'description' => 'A guide to Laravel development.',
            'publication_year' => 2024,
            'publisher' => 'OReilly',
            'pages' => 300,
            'language' => 'en',
            'available_copies' => 5,
            'total_copies' => 5,
        ]);

        $response = $this->getJson("/api/books/{$book->id}");

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'تفاصيل الكتاب',
                'data' => [
                    'book' => [
                        'id' => $book->id,
                        'title' => 'Laravel Guide',
                    ],
                    'available_copies' => 5
                ]
            ]);
    }

    /**
     * Test show book returns 404 if not found.
     */
    public function test_book_show_not_found(): void
    {
        $response = $this->getJson('/api/books/9999');

        $response->assertStatus(404)
            ->assertJson([
                'status' => false,
                'message' => 'الكتاب غير موجود',
            ]);
    }

    /**
     * Test filtering books by category.
     */
    public function test_books_by_category(): void
    {
        Book::create([
            'title' => 'Laravel Guide',
            'author' => 'Taylor',
            'isbn' => '1234567890',
            'category' => 'Development',
            'description' => 'A guide to Laravel development.',
            'publication_year' => 2024,
            'publisher' => 'OReilly',
            'pages' => 300,
            'language' => 'en',
            'available_copies' => 5,
            'total_copies' => 5,
        ]);

        Book::create([
            'title' => 'Management Principles',
            'author' => 'Peter Drucker',
            'isbn' => '0987654321',
            'category' => 'Management',
            'description' => 'A guide to management.',
            'publication_year' => 2021,
            'publisher' => 'Harvard',
            'pages' => 250,
            'language' => 'en',
            'available_copies' => 3,
            'total_copies' => 3,
        ]);

        $response = $this->getJson('/api/books/category/Development');

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'كتب الصنف: Development',
            ]);

        $this->assertEquals(1, count($response->json('data.books.data')));
        $this->assertEquals('Laravel Guide', $response->json('data.books.data.0.title'));
    }

    /**
     * Test searching books.
     */
    public function test_books_search(): void
    {
        Book::create([
            'title' => 'Laravel Guide',
            'author' => 'Taylor',
            'isbn' => '1234567890',
            'category' => 'Development',
            'description' => 'A guide to Laravel development.',
            'publication_year' => 2024,
            'publisher' => 'OReilly',
            'pages' => 300,
            'language' => 'en',
            'available_copies' => 5,
            'total_copies' => 5,
        ]);

        Book::create([
            'title' => 'Management Principles',
            'author' => 'Peter Drucker',
            'isbn' => '0987654321',
            'category' => 'Management',
            'description' => 'A guide to management.',
            'publication_year' => 2021,
            'publisher' => 'Harvard',
            'pages' => 250,
            'language' => 'en',
            'available_copies' => 3,
            'total_copies' => 3,
        ]);

        // Search by title
        $response = $this->getJson('/api/books/search?q=Laravel');
        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'نتائج البحث',
            ]);
        $this->assertEquals(1, count($response->json('data.books.data')));
        $this->assertEquals('Laravel Guide', $response->json('data.books.data.0.title'));

        // Search by author
        $response2 = $this->getJson('/api/books/search?q=Peter');
        $response2->assertStatus(200);
        $this->assertEquals(1, count($response2->json('data.books.data')));
        $this->assertEquals('Management Principles', $response2->json('data.books.data.0.title'));

        // Search with empty query
        $response3 = $this->getJson('/api/books/search?q=');
        $response3->assertStatus(400)
            ->assertJson([
                'status' => false,
                'message' => 'يجب إدخال كلمة البحث',
            ]);
    }

    /**
     * Test borrowing a book successfully.
     */
    public function test_borrow_book_successfully(): void
    {
        $user = User::factory()->create();
        $book = Book::create([
            'title' => 'Laravel Guide',
            'author' => 'Taylor',
            'isbn' => '1234567890',
            'category' => 'Development',
            'description' => 'A guide to Laravel development.',
            'publication_year' => 2024,
            'publisher' => 'OReilly',
            'pages' => 300,
            'language' => 'en',
            'available_copies' => 5,
            'total_copies' => 5,
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/books/{$book->id}/borrow");

        $response->assertStatus(201)
            ->assertJson([
                'status' => true,
                'message' => 'تمت الاستعارة',
            ]);

        $this->assertDatabaseHas('borrows', [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'borrowed',
        ]);

        $this->assertEquals(4, $book->fresh()->available_copies);
    }

    /**
     * Test borrowing a book when copies are 0.
     */
    public function test_borrow_book_out_of_stock(): void
    {
        $user = User::factory()->create();
        $book = Book::create([
            'title' => 'Laravel Guide',
            'author' => 'Taylor',
            'isbn' => '1234567890',
            'category' => 'Development',
            'description' => 'A guide to Laravel development.',
            'publication_year' => 2024,
            'publisher' => 'OReilly',
            'pages' => 300,
            'language' => 'en',
            'available_copies' => 0,
            'total_copies' => 5,
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/books/{$book->id}/borrow");

        $response->assertStatus(400)
            ->assertJson([
                'status' => false,
                'message' => 'لا توجد نسخ متاحة',
            ]);
    }

    /**
     * Test borrowing the same book twice without returning.
     */
    public function test_borrow_book_duplicate(): void
    {
        $user = User::factory()->create();
        $book = Book::create([
            'title' => 'Laravel Guide',
            'author' => 'Taylor',
            'isbn' => '1234567890',
            'category' => 'Development',
            'description' => 'A guide to Laravel development.',
            'publication_year' => 2024,
            'publisher' => 'OReilly',
            'pages' => 300,
            'language' => 'en',
            'available_copies' => 5,
            'total_copies' => 5,
        ]);

        // First borrow
        $this->actingAs($user, 'sanctum')
            ->postJson("/api/books/{$book->id}/borrow")
            ->assertStatus(201);

        // Second borrow attempt
        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/books/{$book->id}/borrow");

        $response->assertStatus(400)
            ->assertJson([
                'status' => false,
                'message' => 'سبق لك استعارة هذا الكتاب ولم ترجعه بعد',
            ]);
    }

    /**
     * Test returning a borrowed book.
     */
    public function test_return_book_successfully(): void
    {
        $user = User::factory()->create();
        $book = Book::create([
            'title' => 'Laravel Guide',
            'author' => 'Taylor',
            'isbn' => '1234567890',
            'category' => 'Development',
            'description' => 'A guide to Laravel development.',
            'publication_year' => 2024,
            'publisher' => 'OReilly',
            'pages' => 300,
            'language' => 'en',
            'available_copies' => 4,
            'total_copies' => 5,
        ]);

        Borrow::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'due_date' => now()->addDays(14),
            'status' => 'borrowed',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/books/{$book->id}/return");

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'تم إرجاع الكتاب بنجاح',
            ]);

        $this->assertDatabaseHas('borrows', [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'returned',
        ]);

        $this->assertEquals(5, $book->fresh()->available_copies);
    }

    /**
     * Test returning a book that is not borrowed.
     */
    public function test_return_book_not_borrowed(): void
    {
        $user = User::factory()->create();
        $book = Book::create([
            'title' => 'Laravel Guide',
            'author' => 'Taylor',
            'isbn' => '1234567890',
            'category' => 'Development',
            'description' => 'A guide to Laravel development.',
            'publication_year' => 2024,
            'publisher' => 'OReilly',
            'pages' => 300,
            'language' => 'en',
            'available_copies' => 5,
            'total_copies' => 5,
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/books/{$book->id}/return");

        $response->assertStatus(404)
            ->assertJson([
                'status' => false,
                'message' => 'لا توجد استعارة نشطة لهذا الكتاب',
            ]);
    }

    /**
     * Test retrieving borrows list for authenticated user.
     */
    public function test_my_borrows_list(): void
    {
        $user = User::factory()->create();
        $book1 = Book::create([
            'title' => 'Laravel Guide',
            'author' => 'Taylor',
            'isbn' => '1234567890',
            'category' => 'Development',
            'description' => 'A guide to Laravel development.',
            'publication_year' => 2024,
            'publisher' => 'OReilly',
            'pages' => 300,
            'language' => 'en',
            'available_copies' => 4,
            'total_copies' => 5,
        ]);

        $book2 = Book::create([
            'title' => 'Management Principles',
            'author' => 'Peter Drucker',
            'isbn' => '0987654321',
            'category' => 'Management',
            'description' => 'A guide to management.',
            'publication_year' => 2021,
            'publisher' => 'Harvard',
            'pages' => 250,
            'language' => 'en',
            'available_copies' => 3,
            'total_copies' => 3,
        ]);

        // Borrowed book
        Borrow::create([
            'user_id' => $user->id,
            'book_id' => $book1->id,
            'borrowed_at' => now(),
            'due_date' => now()->addDays(14),
            'status' => 'borrowed',
        ]);

        // Returned book
        Borrow::create([
            'user_id' => $user->id,
            'book_id' => $book2->id,
            'borrowed_at' => now()->subDays(5),
            'returned_at' => now(),
            'status' => 'returned',
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/my-borrows');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'borrowed',
                    'returned'
                ]
            ]);

        $this->assertEquals(1, count($response->json('data.borrowed')));
        $this->assertEquals('Laravel Guide', $response->json('data.borrowed.0.book.title'));

        $this->assertEquals(1, count($response->json('data.returned')));
        $this->assertEquals('Management Principles', $response->json('data.returned.0.book.title'));
    }
}
