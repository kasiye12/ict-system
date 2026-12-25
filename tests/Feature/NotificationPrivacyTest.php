<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationPrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_open_their_notification_center_without_a_notifications_permission(): void
    {
        $employee = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($employee)
            ->get(route('notifications.all'))
            ->assertOk()
            ->assertSee('No Notifications');
    }

    public function test_employee_sees_only_their_own_notifications_and_cannot_update_another_users_notification(): void
    {
        $employee = User::factory()->create(['email_verified_at' => now()]);
        $otherEmployee = User::factory()->create(['email_verified_at' => now()]);

        $ownNotification = $this->createNotification($employee, 'My private notification');
        $otherNotification = $this->createNotification($otherEmployee, 'Another employee notification');

        $this->actingAs($employee)
            ->get(route('notifications.all'))
            ->assertOk()
            ->assertSee('My private notification')
            ->assertDontSee('Another employee notification');

        $this->post(route('notifications.read', $otherNotification->id))
            ->assertRedirect();

        $this->assertNull($otherNotification->fresh()->read_at);
        $this->assertNull($ownNotification->fresh()->read_at);
    }

    private function createNotification(User $user, string $title): DatabaseNotification
    {
        return DatabaseNotification::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'test.notification',
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
            'data' => ['title' => $title, 'message' => 'Test message'],
            'read_at' => null,
        ]);
    }
}
