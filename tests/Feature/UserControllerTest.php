<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $manager;

    protected function setUp(): void
    {
        parent::setUp();
        $this->manager = User::factory()->create(['role' => 'manager']);
    }

    public function test_store_creates_user_with_valid_data(): void
    {
        $userData = [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'client',
        ];

        $response = $this->actingAs($this->manager)->postJson('/api/users', $userData);

        $response->assertCreated();
        $response->assertJsonStructure(['id', 'name', 'email', 'role']);
        $this->assertDatabaseHas('users', ['email' => $userData['email']]);
    }

    public function test_store_fails_without_required_fields(): void
    {
        $response = $this->actingAs($this->manager)->postJson('/api/users', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'email', 'password', 'role']);
    }

    public function test_store_fails_with_invalid_email(): void
    {
        $response = $this->actingAs($this->manager)->postJson('/api/users', [
            'name' => 'Test User',
            'email' => 'not-an-email',
            'password' => 'Password123!',
            'role' => 'client',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_store_fails_with_duplicate_email(): void
    {
        $existingUser = User::factory()->create();

        $response = $this->actingAs($this->manager)->postJson('/api/users', [
            'name' => 'Test User',
            'email' => $existingUser->email,
            'password' => 'Password123!',
            'role' => 'client',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_store_fails_with_short_password(): void
    {
        $response = $this->actingAs($this->manager)->postJson('/api/users', [
            'name' => 'Test User',
            'email' => $this->faker->unique()->safeEmail(),
            'password' => 'short',
            'role' => 'client',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['password']);
    }

    public function test_store_fails_without_password_confirmation(): void
    {
        $response = $this->actingAs($this->manager)->postJson('/api/users', [
            'name' => 'Test User',
            'email' => $this->faker->unique()->safeEmail(),
            'password' => 'Password123!',
            'role' => 'client',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['password']);
    }

    public function test_store_fails_with_invalid_role(): void
    {
        $response = $this->actingAs($this->manager)->postJson('/api/users', [
            'name' => 'Test User',
            'email' => $this->faker->unique()->safeEmail(),
            'password' => 'Password123!',
            'role' => 'invalid_role',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['role']);
    }

    public function test_store_hashes_password(): void
    {
        $password = 'Password123!';

        $response = $this->actingAs($this->manager)->postJson('/api/users', [
            'name' => 'Test User',
            'email' => $this->faker->unique()->safeEmail(),
            'password' => $password,
            'password_confirmation' => $password,
            'role' => 'client',
        ]);

        $response->assertCreated();
        $user = User::where('email', $response->json('email'))->first();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check($password, $user->password));
    }

    public function test_store_fails_when_non_manager_creates_worker(): void
    {
        $worker = User::factory()->create(['role' => 'worker']);

        $response = $this->actingAs($worker)->postJson('/api/users', [
            'name' => 'New Worker',
            'email' => $this->faker->unique()->safeEmail(),
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'worker',
        ]);

        $response->assertForbidden();
    }

    public function test_store_fails_when_unauthenticated(): void
    {
        $response = $this->postJson('/api/users', [
            'name' => 'Test User',
            'email' => $this->faker->unique()->safeEmail(),
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'client',
        ]);

        $response->assertUnauthorized();
    }
}
