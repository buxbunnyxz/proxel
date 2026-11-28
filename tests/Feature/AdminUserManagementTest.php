<?php

namespace Tests\Feature;

use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_rank_two_user_can_manage_rank_one_users(): void
    {
        $manager = User::factory()->create(['user_rank' => 2]);
        $higherRankUser = User::factory()->create([
            'email' => 'higher-rank@example.com',
            'user_rank' => 3,
        ]);

        $this->actingAs($manager)->post(route('admin.users.store', absolute: false), [
            'name' => 'Managed User',
            'email' => 'managed@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('admin.users.index', absolute: false));

        $user = User::where('email', 'managed@example.com')->firstOrFail();
        $this->assertSame(1, $user->user_rank);

        $this->actingAs($manager)
            ->get(route('admin.users.index', absolute: false))
            ->assertOk()
            ->assertSee('managed@example.com')
            ->assertDontSee($higherRankUser->email);

        $this->actingAs($manager)->put(route('admin.users.update', $user, false), [
            'name' => 'Updated User',
            'email' => 'updated@example.com',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index', absolute: false));

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Updated User']);
        $this->actingAs($manager)->delete(route('admin.users.destroy', $user, false))
            ->assertRedirect(route('admin.users.index', absolute: false));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_rank_one_user_cannot_access_user_management(): void
    {
        $user = User::factory()->create(['user_rank' => 1]);

        $this->actingAs($user)
            ->get(route('admin.users.index', absolute: false))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('admin.dashboard', absolute: false))
            ->assertOk()
            ->assertDontSee('>Users</span>', false);
    }

    public function test_manager_cannot_manage_higher_rank_users(): void
    {
        $manager = User::factory()->create(['user_rank' => 2]);
        $admin = User::factory()->create(['user_rank' => 3]);

        $this->actingAs($manager)->get(route('admin.users.edit', $admin, false))->assertNotFound();
        $this->actingAs($manager)->delete(route('admin.users.destroy', $admin, false))->assertNotFound();
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_manager_can_update_service_request_status_fields(): void
    {
        $manager = User::factory()->create(['user_rank' => 2]);
        $dispatcher = User::factory()->create(['user_rank' => 1]);
        $request = ServiceRequest::create([
            'request_kind' => 'residential',
            'brand' => 'Test Brand',
            'type' => 'Washer',
            'model_number' => 'M-123',
            'problem_desc' => 'Test issue',
            'name' => 'Customer',
            'address' => '123 Main St',
            'city' => 'Toronto',
            'postal_code' => 'M1M1M1',
            'phone' => '555-111-2222',
            'email' => 'customer@example.com',
            'dispatch' => null,
            'payment_state' => '0',
            'billed' => false,
        ]);

        $this->actingAs($manager)
            ->patch(route('admin.service_request.update', $request, false), [
                'dispatch' => $dispatcher->id,
                'payment_state' => 1,
                'billed' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('service_requests', [
            'id' => $request->id,
            'dispatch' => (string) $dispatcher->id,
            'payment_state' => '1',
            'billed' => 1,
        ]);
    }
}
