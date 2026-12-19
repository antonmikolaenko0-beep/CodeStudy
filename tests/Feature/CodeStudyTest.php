<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Item;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CodeStudyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->assertTrue(app()->environment('testing'));

        $this->assertSame(
            'sqlite',
            DB::connection()->getDriverName()
        );

        $this->assertSame(
            ':memory:',
            DB::connection()->getDatabaseName()
        );

        $this->artisan('migrate')->assertExitCode(0);
    }

    public function test_home_page(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_catalog_page(): void
    {
        $this->get('/items')->assertOk();
    }

    public function test_guest_cannot_access_profile(): void
    {
        $this->get('/profile')
            ->assertRedirect(route('login'));
    }

    public function test_registration(): void
    {
        $this->post('/register', [
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'password' => 'TestPassword123!',
            'password_confirmation' => 'TestPassword123!',
        ])->assertRedirect(route('profile'));

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
        ]);

        $this->assertAuthenticated();
    }

    public function test_login_and_logout(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('TestPassword123!'),
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'TestPassword123!',
        ])->assertRedirect(route('profile'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_student_cannot_access_admin(): void
    {
        /** @var User $user */
$user = User::factory()->create();

        $this->actingAs($user);

        $this->get('/admin')->assertForbidden();

        $this->get('/admin/applications')
            ->assertForbidden();

        $this->get('/admin/statistics')
            ->assertForbidden();
    }

    public function test_admin_can_access_dashboard(): void
    {
        $this->seed();

        $admin = User::where(
            'email', 'admin@codestudy.test'
        )->firstOrFail();

        $this->actingAs($admin);

        $this->get('/admin')->assertOk();

        $this->get('/admin/applications')->assertOk();

        $this->get('/admin/statistics')->assertOk();
    }

    public function test_course_application(): void
    {
        $this->seed();

        /** @var User $user */
$user = User::factory()->create();

        $item = Item::where(
            'title', 'Машинне навчання на Python'
        )->firstOrFail();

        $this->travelTo(
            $item->starts_at->copy()->subDay()
        );

        $this->actingAs($user);

        $this->from(route('items.show', $item))
            ->post(route('applications.store', $item))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('items.show', $item));

        $this->assertDatabaseHas('applications', [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'status' => 'active',
        ]);

        $this->from(route('items.show', $item))
            ->post(route('applications.store', $item))
            ->assertSessionHasErrors('application');

        $this->get('/profile')->assertOk();

        $this->delete(
            route('applications.destroy', $item)
        )->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'status' => 'cancelled',
        ]);
    }
}
