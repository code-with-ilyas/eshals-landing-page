<?php

use App\Models\User;
use Database\Seeders\SuperAdminSeeder;
use Illuminate\Support\Facades\Hash;

function makeSuperAdmin(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => User::ROLE_SUPER_ADMIN])->save();

    return $admin->refresh();
}

test('guests are redirected to login from the admin dashboard', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

test('customers cannot access the admin dashboard', function () {
    $customer = User::factory()->create();

    $this->actingAs($customer)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

test('super admin can view the admin dashboard', function () {
    $admin = makeSuperAdmin();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Dashboard')
        ->assertSee('Products');
});

test('super admin is redirected to the admin dashboard after login', function () {
    $admin = makeSuperAdmin();

    $response = $this->post('/login', [
        'email' => $admin->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($admin);
    $response->assertRedirect(route('admin.dashboard', absolute: false));
});

test('super admin visiting the customer dashboard is sent to the admin dashboard', function () {
    $admin = makeSuperAdmin();

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertRedirect(route('admin.dashboard'));
});

test('new registrations are customers by default', function () {
    $this->post('/register', [
        'name' => 'Test Customer',
        'email' => 'customer@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertDatabaseHas('users', [
        'email' => 'customer@example.com',
        'role' => User::ROLE_CUSTOMER,
    ]);
});

test('super admin seeder creates the account from config', function () {
    config([
        'shop.super_admin.name' => 'Shop Owner',
        'shop.super_admin.email' => 'owner@example.com',
        'shop.super_admin.password' => 'secret-password',
    ]);

    $this->seed(SuperAdminSeeder::class);

    $admin = User::where('email', 'owner@example.com')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->isSuperAdmin())->toBeTrue()
        ->and(Hash::check('secret-password', $admin->password))->toBeTrue();
});

test('super admin seeder does nothing without credentials', function () {
    config([
        'shop.super_admin.email' => null,
        'shop.super_admin.password' => null,
    ]);

    $this->seed(SuperAdminSeeder::class);

    expect(User::where('role', User::ROLE_SUPER_ADMIN)->count())->toBe(0);
});
