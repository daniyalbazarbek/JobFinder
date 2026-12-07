<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErrorPageTest extends TestCase
{
    public function test_error_views_render_without_database_access(): void
    {
        foreach ([403, 404, 419, 500, 503] as $code) {
            $html = view('errors.'.$code)->render();

            $this->assertStringContainsString((string) $code, $html);
            $this->assertStringContainsString('JobFinder', $html);
        }
    }

    public function test_unknown_page_shows_the_branded_error_page(): void
    {
        $this->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee(__('errors.not_found_title'));
    }
}
