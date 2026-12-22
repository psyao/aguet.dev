<?php

declare(strict_types=1);

use App\Forms\ContactForm;
use Database\Seeders\HomeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the policy in the language of its URL, linked to the other one', function (string $path, string $locale, string $title, string $otherPath) {
    $this->get($path)
        ->assertOk()
        ->assertSee('<html lang="' . $locale . '">', false)
        ->assertSee('<h1>' . $title . '</h1>', false)
        ->assertSee('<link rel="canonical" href="' . url($path) . '">', false)
        ->assertSee('<a href="' . url($otherPath) . '"', false);
})->with([
    'French' => ['/privacy', 'fr', 'Politique de confidentialité', '/en/privacy'],
    'English' => ['/en/privacy', 'en', 'Privacy policy', '/privacy'],
]);

it('sets no cookie, as the policy says of the public pages', function (string $path) {
    $this->seed(HomeSeeder::class);

    expect($this->get($path)->assertOk()->headers->getCookies())->toBe([]);
})->with(['/', '/en', '/privacy', '/en/privacy']);

it('keeps contact messages as long as the policy says', function () {
    expect((int) (new ContactForm)->retention()?->totalMonths)->toBe(12);

    $this->get('/privacy')->assertSee('après 12 mois');
    $this->get('/en/privacy')->assertSee('after 12 months');
});

it('links the contact form to the policy in its language', function (string $home, string $policy) {
    $this->seed(HomeSeeder::class);

    $this->get($home)->assertOk()->assertSee('<a href="' . url($policy) . '" target="_blank"', false);
})->with([
    'French' => ['/', '/privacy'],
    'English' => ['/en', '/en/privacy'],
]);
