<?php

declare(strict_types=1);

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use Psyao\Kami\Content\SiteSettings;
use Psyao\Kami\Facades\Kami;
use Psyao\Kami\Media\Media;

/*
| The one-page Site is served by Kami: its Home Page at "/" and its English
| Translation at "/en" (see App\ContentTypes\Home). The routes below keep
| Velox-era addresses alive; Kami's fallback route comes last, so they win.
*/

// "/EN", "/En", "/eN": one 301 to the English home, as Paths are matched byte for byte.
Route::permanentRedirect('/{locale}', '/en')->where('locale', '(?!en)[Ee][Nn]');

// Velox's social image, still in shared links' cached previews: the current `kami-social`
// Conversion of the Site settings' Social image, read at each request as its URL changes.
Route::get('/storage/media/{ulid}/aguet-dev-1200.webp', function (): RedirectResponse {
    // An image with no `kami-social` Conversion, an SVG for one, has no card to point to.
    $url = rescue(function (): ?string {
        $image = SiteSettings::entry()?->getAttribute('default_social_image');

        return $image instanceof Media ? $image->url('kami-social') : null;
    }, report: false);

    abort_if($url === null, 404);

    return redirect($url, 301);
})->where('ulid', '[0-9A-Za-z]{26}');

// The privacy policy. In Kami's `kami` group rather than `web`: the Locale comes from the
// URL and Kami's headers apply, with no session, so the page sets no cookie either.
Route::middleware('kami')->withoutMiddleware('web')->group(function (): void {
    Route::view('/privacy', 'privacy')->name('privacy');
    Route::view('/en/privacy', 'privacy')->name('privacy.en');
});

Kami::routes();
