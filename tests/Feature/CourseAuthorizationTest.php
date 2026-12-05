<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

test('unauthenticated users are redirected to login for all course endpoints', function () {
    $course = Course::factory()->create();

    $this->get(route('courses.index'))->assertRedirect(route('login'));
    $this->get(route('courses.create'))->assertRedirect(route('login'));
    $this->post(route('courses.store'), [])->assertRedirect(route('login'));
    $this->get(route('courses.show', $course))->assertRedirect(route('login'));
    $this->get(route('courses.edit', $course))->assertRedirect(route('login'));
    $this->put(route('courses.update', $course), [])->assertRedirect(route('login'));
    $this->delete(route('courses.destroy', $course))->assertRedirect(route('login'));
});

test('creating a course sets authenticated user as owner and ignores spoofed user_id', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $response = $this->actingAs($owner)->post(route('courses.store'), [
        'code' => 'CS401',
        'title' => 'Web Security',
        'description' => 'Authentication and authorization in Laravel.',
        'user_id' => $otherUser->id,
    ]);

    $response->assertRedirect(route('courses.index'));

    $course = Course::where('code', 'CS401')->firstOrFail();

    expect($course->user_id)->toBe($owner->id)
        ->and($course->user_id)->not->toBe($otherUser->id);
});

test('regular user only sees their own courses in index while admin sees all courses', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();
    $admin = User::factory()->admin()->create();

    $courseA = Course::factory()->for($userA)->create(['title' => 'User A Course']);
    $courseB = Course::factory()->for($userB)->create(['title' => 'User B Course']);

    $this->actingAs($userA)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee($courseA->title)
        ->assertDontSee($courseB->title);

    $this->actingAs($admin)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee($courseA->title)
        ->assertSee($courseB->title);
});

test('manage-course gate enforces owner and admin permissions', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $course = Course::factory()->for($owner)->create();

    expect(Gate::forUser($owner)->allows('manage-course', $course))->toBeTrue()
        ->and(Gate::forUser($admin)->allows('manage-course', $course))->toBeTrue()
        ->and(Gate::forUser($otherUser)->allows('manage-course', $course))->toBeFalse();
});

test('owner can view, edit, update, and delete their own course', function () {
    $owner = User::factory()->create();
    $course = Course::factory()->for($owner)->create([
        'code' => 'CS101',
        'title' => 'Intro to PHP',
    ]);

    $this->actingAs($owner)
        ->get(route('courses.show', $course))
        ->assertOk()
        ->assertSee('Intro to PHP');

    $this->actingAs($owner)
        ->get(route('courses.edit', $course))
        ->assertOk()
        ->assertSee('Intro to PHP');

    $this->actingAs($owner)
        ->put(route('courses.update', $course), [
            'code' => 'CS101',
            'title' => 'Advanced PHP',
            'description' => 'Updated description.',
        ])
        ->assertRedirect(route('courses.show', $course));

    expect($course->fresh()->title)->toBe('Advanced PHP');

    $this->actingAs($owner)
        ->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('user cannot view, edit, update, or delete another users course', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $course = Course::factory()->for($owner)->create([
        'code' => 'CS202',
        'title' => 'Private Course',
    ]);

    $this->actingAs($intruder)
        ->get(route('courses.show', $course))
        ->assertForbidden();

    $this->actingAs($intruder)
        ->get(route('courses.edit', $course))
        ->assertForbidden();

    $this->actingAs($intruder)
        ->put(route('courses.update', $course), [
            'code' => 'CS202',
            'title' => 'Hacked Title',
            'description' => 'Hacked.',
        ])
        ->assertForbidden();

    $this->actingAs($intruder)
        ->delete(route('courses.destroy', $course))
        ->assertForbidden();

    expect($course->fresh()->title)->toBe('Private Course');
    $this->assertDatabaseHas('courses', ['id' => $course->id]);
});

test('admin can view, edit, update, and delete any users course', function () {
    $owner = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $course = Course::factory()->for($owner)->create([
        'code' => 'CS303',
        'title' => 'Staff Course',
    ]);

    $this->actingAs($admin)
        ->get(route('courses.show', $course))
        ->assertOk()
        ->assertSee('Staff Course');

    $this->actingAs($admin)
        ->get(route('courses.edit', $course))
        ->assertOk();

    $this->actingAs($admin)
        ->put(route('courses.update', $course), [
            'code' => 'CS303',
            'title' => 'Admin Updated Course',
            'description' => 'Managed by admin.',
        ])
        ->assertRedirect(route('courses.show', $course));

    expect($course->fresh()->title)->toBe('Admin Updated Course');

    $this->actingAs($admin)
        ->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('course views escape html in title and description', function () {
    $owner = User::factory()->create();
    $course = Course::factory()->for($owner)->create([
        'title' => '<script>alert("xss")</script>',
        'description' => '<img src=x onerror=alert(1)>',
    ]);

    $response = $this->actingAs($owner)->get(route('courses.show', $course));

    $response->assertOk()
        ->assertDontSee('<script>alert("xss")</script>', false)
        ->assertDontSee('<img src=x onerror=alert(1)>', false);
});
