<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_student_list_displays_records_and_a_create_link(): void
    {
        Student::query()->create([
            'student_code' => 'STU-001',
            'name' => 'Ada Lovelace',
        ]);

        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('STU-001')
            ->assertSee('Ada Lovelace')
            ->assertSee(route('students.create'));
    }

    public function test_student_can_be_created(): void
    {
        $this->post(route('students.store'), [
            'student_code' => 'STU-001',
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
            'phone' => '555-0101',
            'major' => 'Mathematics',
        ])->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'student_code' => 'STU-001',
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
            'phone' => '555-0101',
            'major' => 'Mathematics',
        ]);
    }

    public function test_student_creation_rejects_a_duplicate_student_code(): void
    {
        Student::query()->create(['student_code' => 'STU-001', 'name' => 'Ada Lovelace']);

        $this->post(route('students.store'), [
            'student_code' => 'STU-001',
            'name' => 'Grace Hopper',
        ])->assertInvalid([
            'student_code' => 'already been taken',
        ]);

        $this->assertDatabaseCount('students', 1);
    }

    public function test_student_can_be_updated_without_changing_its_code(): void
    {
        $student = Student::query()->create([
            'student_code' => 'STU-001',
            'name' => 'Ada Lovelace',
        ]);

        $this->put(route('students.update', $student), [
            'student_code' => 'STU-001',
            'name' => 'Ada Byron',
            'email' => 'ada.byron@example.test',
            'phone' => '555-0102',
            'major' => 'Computer Science',
        ])->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'student_code' => 'STU-001',
            'name' => 'Ada Byron',
            'email' => 'ada.byron@example.test',
        ]);
    }

    public function test_student_update_rejects_a_code_used_by_another_student(): void
    {
        $student = Student::query()->create(['student_code' => 'STU-001', 'name' => 'Ada Lovelace']);
        Student::query()->create(['student_code' => 'STU-002', 'name' => 'Grace Hopper']);

        $this->put(route('students.update', $student), [
            'student_code' => 'STU-002',
            'name' => $student->name,
        ])->assertInvalid([
            'student_code' => 'already been taken',
        ]);

        $this->assertSame('STU-001', $student->fresh()->student_code);
    }

    public function test_student_can_be_deleted(): void
    {
        $student = Student::query()->create(['student_code' => 'STU-001', 'name' => 'Ada Lovelace']);

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_student_list_escapes_user_supplied_names(): void
    {
        Student::query()->create([
            'student_code' => 'STU-001',
            'name' => '<script>alert(1)</script>',
        ]);

        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
