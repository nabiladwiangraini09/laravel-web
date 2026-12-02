<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LecturerIndexTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('lecturers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id');
            $table->string('name');
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('lecturers');
        Schema::dropIfExists('departments');

        parent::tearDown();
    }

    public function test_lecturer_index_displays_lecturer_and_department(): void
    {
        $now = now();
        $departmentId = DB::table('departments')->insertGetId([
            'name' => 'Teknik Informatika',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('lecturers')->insert([
            'department_id' => $departmentId,
            'name' => 'Dosen Contoh',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $response = $this->get(route('lecturer.index'));

        $response->assertOk();
        $response->assertSeeText('Dosen Contoh');
        $response->assertSeeText('Teknik Informatika');
    }
}
