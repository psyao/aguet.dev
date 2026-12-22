<?php

declare(strict_types=1);

return [

    /*
    | Keeps the "tests rules" block in CLAUDE.md and AGENTS.md. Left out, Boost
    | runs the suite's listing to decide, and drops the block when that fails.
    */
    'enforce_tests' => true,

    /*
    | Left out of CLAUDE.md and AGENTS.md: Flock serves the site, not Herd, it is
    | not hosted on Laravel Cloud, and Lefthook runs Pint on every commit.
    */
    'guidelines' => [
        'exclude' => ['herd', 'deployments', 'pint/core'],
    ],

];
