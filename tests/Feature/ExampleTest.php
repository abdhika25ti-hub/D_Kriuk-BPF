<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_redirects_to_home(): void
    {
        $this->get('/')->assertRedirect('/home');
    }

    public function test_public_pages_open_without_login(): void
    {
        $this->get('/home')->assertOk();
        $this->get('/menu')->assertOk();
    }
}
