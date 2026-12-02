<?php

namespace Tests\Feature;

use App\Models\Student;
use Database\Seeders\StudentSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StudentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nim');
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('students');

        parent::tearDown();
    }

    public function test_duplicate_nim_cannot_be_submitted(): void
    {
        Student::create([
            'name' => 'Mahasiswa Lama',
            'nim' => '123456789012',
        ]);

        $response = $this->post(route('student.store'), [
            'name' => 'Mahasiswa Baru',
            'nim' => '123456789012',
        ]);

        $response->assertSessionHasErrors('nim');
        $this->assertDatabaseCount('students', 1);
    }

    public function test_student_list_shows_100_records_per_page(): void
    {
        Student::factory()->count(105)->create();

        $response = $this->get(route('student.index'));

        $response->assertOk();
        $response->assertViewHas('students', function ($students) {
            return $students->count() === 100 && $students->total() === 105;
        });
    }

    public function test_newest_student_appears_at_the_top_of_the_list(): void
    {
        Student::factory()->create();
        $newestStudent = Student::factory()->create();

        $response = $this->get(route('student.index'));

        $response->assertViewHas('students', function ($students) use ($newestStudent) {
            return $students->first()->is($newestStudent);
        });
    }

    public function test_student_seeder_fills_to_100_without_duplicating_when_rerun(): void
    {
        Student::factory()->count(4)->create();

        app(StudentSeeder::class)->run();
        $this->assertDatabaseCount('students', 100);
        $this->assertSame(100, Student::query()->distinct()->count('nim'));

        app(StudentSeeder::class)->run();
        $this->assertDatabaseCount('students', 100);
    }
}
