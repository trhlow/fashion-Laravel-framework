<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

// Kiểm tra Sanctum đã cài đúng: token cấp ra dùng được với route auth:sanctum.
class SanctumTokenTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('auth:sanctum')->get('/api/_token-check', fn () => ['id' => auth()->id()]);
    }

    public function test_request_without_token_is_rejected(): void
    {
        $this->getJson('/api/_token-check')->assertUnauthorized();
    }

    public function test_request_with_valid_token_is_authenticated(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/_token-check')
            ->assertOk()
            ->assertExactJson(['id' => $user->id]);
    }
}
