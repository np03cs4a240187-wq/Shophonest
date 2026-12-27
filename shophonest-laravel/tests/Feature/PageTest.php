<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PageTest extends TestCase
{
    public function test_home_page_shows_the_search_box_and_menu(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Compare prices')
            ->assertSee('How it works');
    }

    #[DataProvider('unfinishedPages')]
    public function test_unfinished_pages_say_coming_soon(string $address): void
    {
        $this->get($address)->assertOk()->assertSee('Coming soon');
    }

    /** @return array<int, array<int, string>> */
    public static function unfinishedPages(): array
    {
        return [['/search'], ['/saved'], ['/about'], ['/login']];
    }

    public function test_unknown_page_gives_404(): void
    {
        $this->get('/no-such-page')->assertNotFound();
    }
}
