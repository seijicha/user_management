<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_guest_can_view_register_and_login_pages(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Create an Account');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Welcome Back!');
    }

    public function test_guest_cannot_access_protected_index_page(): void
    {
        $this->get(route('users.index'))
            ->assertRedirect(route('login'));
    }

    public function test_user_can_register_with_valid_data(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHas('success', 'Registration successful! You can now log in.');

        $this->assertDatabaseHas('users', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
        ]);

        $user = User::where('email', 'jane@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_registration_validates_duplicate_email_and_password_confirmation(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $response = $this->post(route('register.store'), [
            'name' => 'Test User',
            'email' => 'taken@example.com',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertSessionHasErrors(['email', 'password']);
    }

    public function test_user_can_login_view_paginated_users_and_logout(): void
    {
        $user = User::factory()->create([
            'name' => 'Alice Smith',
            'email' => 'alice@example.com',
            'password' => 'secret123',
        ]);
        User::factory()->count(12)->create();

        $loginResponse = $this->post(route('login.store'), [
            'email' => 'alice@example.com',
            'password' => 'secret123',
        ]);

        $loginResponse->assertRedirect(route('users.index'));
        $this->assertAuthenticatedAs($user);

        $indexResponse = $this->get(route('users.index'));
        $indexResponse->assertOk()
            ->assertSee('Welcome, Alice Smith!')
            ->assertSee('List of Registered Users')
            ->assertSee('Total users on this page: 10');

        $logoutResponse = $this->post(route('logout'));
        $logoutResponse->assertRedirect(route('login'))
            ->assertSessionHas('success', 'You have successfully logged out.');
        $this->assertGuest();
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'bob@example.com',
            'password' => 'correctpass',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'bob@example.com',
            'password' => 'wrongpass',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Invalid email or password.']);
        $this->assertGuest();
    }
}
