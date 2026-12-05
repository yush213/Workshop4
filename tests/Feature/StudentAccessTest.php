<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('unauthenticated users are redirected to login for all student endpoints', function () {
    $student = Student::factory()->create();

    $this->get(route('students.index'))->assertRedirect(route('login'));
    $this->get(route('students.create'))->assertRedirect(route('login'));
    $this->post(route('students.store'), [])->assertRedirect(route('login'));
    $this->get(route('students.show', $student))->assertRedirect(route('login'));
    $this->get(route('students.edit', $student))->assertRedirect(route('login'));
    $this->put(route('students.update', $student), [])->assertRedirect(route('login'));
    $this->delete(route('students.destroy', $student))->assertRedirect(route('login'));
});

test('any registered user can create, view, edit, update, and delete shared students', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $this->actingAs($userA)->post(route('students.store'), [
        'name' => 'Alex Student',
        'email' => 'alex@student.test',
        'phone' => '555-0101',
    ])->assertRedirect(route('students.index'));

    $student = Student::where('email', 'alex@student.test')->firstOrFail();

    $this->actingAs($userB)
        ->get(route('students.index'))
        ->assertOk()
        ->assertSee('Alex Student');

    $this->actingAs($userB)
        ->get(route('students.show', $student))
        ->assertOk()
        ->assertSee('alex@student.test');

    $this->actingAs($userB)
        ->get(route('students.edit', $student))
        ->assertOk();

    $this->actingAs($userB)
        ->put(route('students.update', $student), [
            'name' => 'Alex Updated',
            'email' => 'alex@student.test',
            'phone' => '555-0202',
        ])
        ->assertRedirect(route('students.show', $student));

    expect($student->fresh()->name)->toBe('Alex Updated');

    $this->actingAs($userB)
        ->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'));

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

test('admin can manage students', function () {
    $admin = User::factory()->admin()->create();
    $student = Student::factory()->create(['name' => 'Maya Learner']);

    $this->actingAs($admin)
        ->get(route('students.index'))
        ->assertOk()
        ->assertSee('Maya Learner');

    $this->actingAs($admin)
        ->put(route('students.update', $student), [
            'name' => 'Maya Revised',
            'email' => $student->email,
            'phone' => $student->phone,
        ])
        ->assertRedirect(route('students.show', $student));

    expect($student->fresh()->name)->toBe('Maya Revised');
});
