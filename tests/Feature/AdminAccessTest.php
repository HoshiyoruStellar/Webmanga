<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    public function test_admin_middleware_blocks_non_admin_users(): void
    {
        Route::middleware(['auth', 'admin'])->get('/test-admin', function () {
            return 'ok';
        });

        $customer = new User([
            'id' => 99,
            'nama' => 'Customer Test',
            'email' => 'customer@test.com',
            'role' => '0',
            'status' => 1,
            'password' => bcrypt('secret'),
        ]);

        $response = $this->actingAs($customer)->get('/test-admin');

        $response->assertStatus(403);
    }
}
