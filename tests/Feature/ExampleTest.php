<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Главная страница сайта перенаправляет в админ-панель.
     */
    public function test_home_page_redirects_to_admin(): void
    {
        $this->get('/')->assertRedirect('/admin');
    }
}
