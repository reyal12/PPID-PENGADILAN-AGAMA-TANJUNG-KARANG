<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_login_page_is_accessible(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Masuk Dashboard')
            ->assertSee('Email Petugas');
    }
}
