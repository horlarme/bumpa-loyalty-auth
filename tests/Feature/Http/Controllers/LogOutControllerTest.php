<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LogOutControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $token = $user->createToken('test-token');

        $headers = [
            'Authorization' => 'Bearer ' . $token->plainTextToken,
        ];

        $this->postJson('/api/logout', headers: $headers)
            ->assertNoContent();

        $this->actingAsGuest('sanctum');

        $this->getJson('/api/user', headers: $headers)
            ->assertUnauthorized();
    }

    public function test_unauthenticated_user_cannot_logout(): void
    {
        $this->postJson('/api/logout')
            ->assertUnauthorized();
    }

    public function test_logout_deletes_only_current_token(): void
    {
        $user = User::factory()->create();

        // Create multiple tokens
        $token1 = $user->createToken('token-1');
        $token2 = $user->createToken('token-2');

        $this->assertDatabaseCount('personal_access_tokens', 2);

        $this->postJson('/api/logout', headers: [
            'Authorization' => 'Bearer ' . $token1->plainTextToken,
        ])->assertNoContent();

        $this->actingAsGuest('sanctum');

        $this->getJson('/api/user', headers: [
            'Authorization' => 'Bearer ' . $token2->plainTextToken,
        ])->assertSuccessful();

        $this->assertDatabaseCount('personal_access_tokens', 1);
    }
}
