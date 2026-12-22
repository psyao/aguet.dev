<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Support\Str;
use Psyao\Kami\Content\Entry;

/** An Entry of the Project Content Type. */
class Project extends Entry
{
    /** The card's « ~/projects/<legend> »: its directory, else its title as a slug. */
    public function legend(): string
    {
        $directory = $this->getAttribute('directory');

        return is_string($directory) && $directory !== '' ? $directory : Str::slug((string) $this->title);
    }

    /** Host shown on the project card, derived from the website (e.g. "cvci.ch"). */
    public function host(): ?string
    {
        $website = $this->getAttribute('website');

        if (! is_string($website) || $website === '') {
            return null;
        }

        $host = parse_url($website, PHP_URL_HOST) ?: $website;

        return preg_replace('/^www\./', '', $host);
    }
}
