<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginThrottleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_throttled_after_five_failed_attempts_in_a_minute(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'nadie@ejemplo.com', 'password' => 'incorrecta'])
                ->assertSessionHasErrors('email');
        }

        $this->post('/login', ['email' => 'nadie@ejemplo.com', 'password' => 'incorrecta'])
            ->assertStatus(429);
    }
}
