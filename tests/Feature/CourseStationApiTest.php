<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Station;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseStationApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test getting courses index.
     */
    public function test_courses_index(): void
    {
        Course::create([
            'title' => 'Flutter Development',
            'description' => 'Build cross platform apps.',
            'price' => 29.99,
            'image' => 'flutter.png',
            'category' => 'Development',
            'instructor' => 'John Doe',
            'duration_hours' => 40,
            'level' => 'Beginner',
            'language' => 'en',
        ]);

        Course::create([
            'title' => 'Financial Analysis',
            'description' => 'Analyze balance sheets.',
            'price' => 49.99,
            'image' => 'finance.png',
            'category' => 'Finance',
            'instructor' => 'Jane Smith',
            'duration_hours' => 25,
            'level' => 'Intermediate',
            'language' => 'en',
        ]);

        $response = $this->getJson('/api/courses');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'courses',
                    'categories',
                ]
            ])
            ->assertJson([
                'status' => true,
                'message' => 'قائمة الدورات',
                'data' => [
                    'categories' => ['Development', 'Finance'],
                ],
            ]);

        $this->assertCount(2, $response->json('data.courses'));
    }

    /**
     * Test getting course details.
     */
    public function test_course_show(): void
    {
        $course = Course::create([
            'title' => 'Flutter Development',
            'description' => 'Build cross platform apps.',
            'price' => 29.99,
            'image' => 'flutter.png',
            'category' => 'Development',
            'instructor' => 'John Doe',
            'duration_hours' => 40,
            'level' => 'Beginner',
            'language' => 'en',
        ]);

        $response = $this->getJson("/api/courses/{$course->id}");

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'تفاصيل الدورة',
                'data' => [
                    'id' => $course->id,
                    'title' => 'Flutter Development',
                    'price' => '29.99', // returned as string from decimal database type
                ],
            ]);
    }

    /**
     * Test course details returns 404 when not found.
     */
    public function test_course_show_not_found(): void
    {
        $response = $this->getJson('/api/courses/9999');

        $response->assertStatus(404)
            ->assertJson([
                'status' => false,
                'message' => 'الدورة غير موجودة',
            ]);
    }

    /**
     * Test getting courses by category.
     */
    public function test_courses_by_category(): void
    {
        Course::create([
            'title' => 'Flutter Development',
            'description' => 'Build cross platform apps.',
            'price' => 29.99,
            'image' => 'flutter.png',
            'category' => 'Development',
            'instructor' => 'John Doe',
            'duration_hours' => 40,
            'level' => 'Beginner',
            'language' => 'en',
        ]);

        Course::create([
            'title' => 'Financial Analysis',
            'description' => 'Analyze balance sheets.',
            'price' => 49.99,
            'image' => 'finance.png',
            'category' => 'Finance',
            'instructor' => 'Jane Smith',
            'duration_hours' => 25,
            'level' => 'Intermediate',
            'language' => 'en',
        ]);

        $response = $this->getJson('/api/courses/category/Development');

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'دورات الصنف: Development',
            ]);

        $this->assertCount(1, $response->json('data.courses'));
        $this->assertEquals('Flutter Development', $response->json('data.courses.0.title'));
    }

    /**
     * Test enrolling in a course successfully.
     */
    public function test_enroll_in_course_successfully(): void
    {
        $user = User::factory()->create();
        $course = Course::create([
            'title' => 'Flutter Development',
            'description' => 'Build cross platform apps.',
            'price' => 29.99,
            'image' => 'flutter.png',
            'category' => 'Development',
            'instructor' => 'John Doe',
            'duration_hours' => 40,
            'level' => 'Beginner',
            'language' => 'en',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/courses/{$course->id}/enroll");

        $response->assertStatus(201)
            ->assertJson([
                'status' => true,
                'message' => 'تم التسجيل في الدورة بنجاح',
            ]);

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $user->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);
    }

    /**
     * Test enrolling in a course twice returns 409 conflict.
     */
    public function test_enroll_in_course_duplicate(): void
    {
        $user = User::factory()->create();
        $course = Course::create([
            'title' => 'Flutter Development',
            'description' => 'Build cross platform apps.',
            'price' => 29.99,
            'image' => 'flutter.png',
            'category' => 'Development',
            'instructor' => 'John Doe',
            'duration_hours' => 40,
            'level' => 'Beginner',
            'language' => 'en',
        ]);

        // First enrollment
        $this->actingAs($user, 'sanctum')
            ->postJson("/api/courses/{$course->id}/enroll")
            ->assertStatus(201);

        // Second enrollment attempt
        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/courses/{$course->id}/enroll");

        $response->assertStatus(409)
            ->assertJson([
                'status' => false,
                'message' => 'أنت مسجل بالفعل في هذه الدورة',
            ]);
    }

    /**
     * Test Martonne Drought Index calculations and climate classification.
     */
    public function test_martonne_drought_index(): void
    {
        // 1. Arid climate: Index < 5
        Station::create([
            'name' => 'Adrar',
            'M' => 45.0,
            'm_min' => 5.0,
            'P' => 100.0, // Indice = 100 / (25 + 10) = 2.86 (arid)
        ]);

        // 2. Semi-arid climate: 5 <= Index < 10
        Station::create([
            'name' => 'Marrakech',
            'M' => 38.0,
            'm_min' => 6.0,
            'P' => 240.0, // Indice = 240 / (22 + 10) = 7.5 (semi-arid)
        ]);

        // 3. Dry climate: 10 <= Index < 20
        Station::create([
            'name' => 'Oujda',
            'M' => 34.0,
            'm_min' => 4.0,
            'P' => 350.0, // Indice = 350 / (19 + 10) = 12.07 (dry)
        ]);

        // 4. Sub-humid climate: 20 <= Index < 30
        Station::create([
            'name' => 'Tanger',
            'M' => 30.0,
            'm_min' => 8.0,
            'P' => 730.0, // Indice = 730 / (19 + 10) = 25.17 (sub-humid)
        ]);

        // 5. Humid climate: Index >= 30
        Station::create([
            'name' => 'Ifrane',
            'M' => 28.0,
            'm_min' => -2.0,
            'P' => 1100.0, // Indice = 1100 / (13 + 10) = 47.83 (humid)
        ]);

        $response = $this->getJson('/api/stations/martonne');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'stations' => [
                        '*' => [
                            'id',
                            'name',
                            'M',
                            'm_min',
                            'P',
                            'T_moy',
                            'indice',
                            'climat'
                        ]
                    ]
                ]
            ])
            ->assertJson([
                'status' => true,
                'message' => 'مؤشر مارتون للجفاف للمحطات',
            ]);

        $stations = $response->json('data.stations');
        $this->assertCount(5, $stations);

        // Adrar (arid)
        $this->assertEquals('Adrar', $stations[0]['name']);
        $this->assertEquals(25.0, $stations[0]['T_moy']);
        $this->assertEquals(2.86, $stations[0]['indice']);
        $this->assertEquals('arid', $stations[0]['climat']);

        // Marrakech (semi-arid)
        $this->assertEquals('Marrakech', $stations[1]['name']);
        $this->assertEquals(22.0, $stations[1]['T_moy']);
        $this->assertEquals(7.5, $stations[1]['indice']);
        $this->assertEquals('semi-arid', $stations[1]['climat']);

        // Oujda (dry)
        $this->assertEquals('Oujda', $stations[2]['name']);
        $this->assertEquals(19.0, $stations[2]['T_moy']);
        $this->assertEquals(12.07, $stations[2]['indice']);
        $this->assertEquals('dry', $stations[2]['climat']);

        // Tanger (sub-humid)
        $this->assertEquals('Tanger', $stations[3]['name']);
        $this->assertEquals(19.0, $stations[3]['T_moy']);
        $this->assertEquals(25.17, $stations[3]['indice']);
        $this->assertEquals('sub-humid', $stations[3]['climat']);

        // Ifrane (humid)
        $this->assertEquals('Ifrane', $stations[4]['name']);
        $this->assertEquals(13.0, $stations[4]['T_moy']);
        $this->assertEquals(47.83, $stations[4]['indice']);
        $this->assertEquals('humid', $stations[4]['climat']);
    }
}
