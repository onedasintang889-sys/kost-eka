<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    // Halaman utama butuh login, jadi tamu diarahkan ke halaman login
    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->seed();

        $this->get('/')->assertRedirect(route('login'));
        $this->get('/login')->assertOk()->assertSee('Kost Eka');
    }
}
