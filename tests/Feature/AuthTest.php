<?php

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('guest sees login and register links in navbar on home page', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Login')
        ->assertSee('Register')
        ->assertDontSee('Log Out');
});

test('authenticated user sees courses, students, and logout form in navbar', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('home'));

    $response->assertOk()
        ->assertSee('Courses')
        ->assertSee('Students')
        ->assertSee('Log Out')
        ->assertSee(route('logout'));
});

test('user can register with valid data and receives hashed password and user role', function () {
    $previousSessionId = session()->getId();

    $response = $this->post(route('register.store'), [
        'name' => 'Jane Staff',
        'email' => 'jane@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticated();
    expect(session()->getId())->not->toBe($previousSessionId);

    $user = User::where('email', 'jane@example.com')->firstOrFail();

    expect($user->role)->toBe('user')
        ->and($user->password)->not->toBe('Password123!')
        ->and(Hash::check('Password123!', $user->password))->toBeTrue();
});

test('registration ignores role input and prevents self-assigning admin role', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Sneaky User',
        'email' => 'sneaky@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'role' => 'admin',
    ]);

    $response->assertRedirect(route('courses.index'));

    $user = User::where('email', 'sneaky@example.com')->firstOrFail();
    expect($user->role)->toBe('user');
});

test('registration rejects invalid inputs', function (array $payload, array $expectedErrors) {
    User::factory()->create(['email' => 'existing@example.com']);

    $response = $this->from(route('register'))
        ->post(route('register.store'), $payload);

    $response->assertRedirect(route('register'))
        ->assertSessionHasErrors($expectedErrors);

    $this->assertGuest();
})->with([
    'missing fields' => [
        [],
        ['name', 'email', 'password'],
    ],
    'invalid email' => [
        [
            'name' => 'Test User',
            'email' => 'not-an-email',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ],
        ['email'],
    ],
    'duplicate email' => [
        [
            'name' => 'Test User',
            'email' => 'existing@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ],
        ['email'],
    ],
    'mismatched password confirmation' => [
        [
            'name' => 'Test User',
            'email' => 'new@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Different123!',
        ],
        ['password'],
    ],
]);

test('user can log in with valid credentials and session is regenerated', function () {
    $user = User::factory()->create([
        'email' => 'staff@example.com',
        'password' => 'Secret123!',
    ]);

    $this->get(route('login'));
    $initialSessionId = session()->getId();

    $response = $this->post(route('login.attempt'), [
        'email' => 'staff@example.com',
        'password' => 'Secret123!',
    ]);

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticatedAs($user);
    expect(session()->getId())->not->toBe($initialSessionId);
});

test('invalid login fails without revealing whether email exists', function (string $email, string $password) {
    User::factory()->create([
        'email' => 'known@example.com',
        'password' => 'Secret123!',
    ]);

    $response = $this->from(route('login'))
        ->post(route('login.attempt'), [
            'email' => $email,
            'password' => $password,
        ]);

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    expect(session('errors')->first('email'))
        ->toBe('The provided credentials do not match our records.');

    $this->assertGuest();
})->with([
    'wrong password for existing user' => ['known@example.com', 'WrongPassword!'],
    'unknown email' => ['unknown@example.com', 'Secret123!'],
]);

test('authenticated user can log out and can no longer access protected pages', function () {
    $user = User::factory()->create();

    $this->actingAs($user);
    $tokenBefore = session()->token();

    $response = $this->post(route('logout'));

    $response->assertRedirect(route('login'));
    $this->assertGuest();
    expect(session()->token())->not->toBe($tokenBefore);

    $this->get(route('courses.index'))->assertRedirect(route('login'));
    $this->get(route('students.index'))->assertRedirect(route('login'));
});

test('admin seeder creates admin user with hashed password', function () {
    $this->seed(AdminSeeder::class);

    $admin = User::where('email', 'admin@example.com')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->role)->toBe('admin')
        ->and(Hash::check('Admin@123', $admin->password))->toBeTrue();
});
