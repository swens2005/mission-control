<?php

use Inertia\DevTools\DevTools;

// inertia-laravel 3.8 can save every page's props to
// storage/inertia-devtools in a local environment. Those props are
// workspace data (clients, proposals), so it is switched off in
// config/inertia.php. See story 51.
test('Inertia devtools never record page data, not even locally', function () {
    app()->detectEnvironment(fn () => 'local');

    expect(DevTools::enabled())->toBeFalse();
});
