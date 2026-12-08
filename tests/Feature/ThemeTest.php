<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_theme_buttons_are_available_on_public_pages_in_all_languages(): void
    {
        foreach (['ru' => 'Тёмная тема', 'kk' => 'Қараңғы тақырып', 'en' => 'Dark theme'] as $locale => $label) {
            foreach (['/', '/login', '/register'] as $path) {
                $response = $this->withHeader('Accept-Language', $locale)->get($path);

                $response->assertOk()->assertSee($label)->assertSee('data-theme-toggle', false);
                $this->assertSame(2, substr_count($response->getContent(), 'data-theme-toggle'));
                $this->assertLessThan(
                    strpos($response->getContent(), 'rel="stylesheet"'),
                    strpos($response->getContent(), "localStorage.getItem('jobfinder-theme')"),
                );
            }
        }
    }
}
