<?php

declare(strict_types=1);

use Simtabi\Laranail\Ichava\IconSetsExtras\Enums\Set;

/*
| Health Icons left this pack on 2026-11-26 for ichava/icon-sets-healthicons
| (owner's decision: forward only, no alias, as OpenMoji left the emoji pack).
| That pack holds every SVG this one shipped, byte for byte, at
| <variant>/<category>/<name>. A set directory, a licence directory, a config
| entry, an enum case or a label for it coming back fails here.
*/

function health_icons_moved_svg(): string
{
    return dirname(__DIR__, 2) . '/resources/assets/svg';
}

it(description: 'ships no Health Icons set: no files, no licence, no config entry', closure: function () {
    $config = json_decode((string) file_get_contents(health_icons_moved_svg() . '/config.json'), true, flags: JSON_THROW_ON_ERROR);

    expect(is_dir(health_icons_moved_svg() . '/files/health-icons'))->toBeFalse()
        ->and(is_dir(health_icons_moved_svg() . '/licenses/health-icons'))->toBeFalse()
        ->and($config['metadata']['data']['categories'])->not->toHaveKey('health-icons')
        ->and($config['upstream']['sets'])->not->toHaveKey('health-icons')
        ->and(array_column($config['metadata']['authors'], 'url'))->not->toContain('https://healthicons.org');
});

it(description: 'has no Set case and no label for Health Icons', closure: function () {
    $lines = require dirname(__DIR__, 2) . '/resources/lang/en/icons.php';
    $cases = array_column(Set::cases(), 'value');

    expect($cases)->toHaveCount(19)
        ->not->toContain('health-icons')
        ->and(Set::tryFrom('health-icons'))->toBeNull();

    foreach ($lines as $group => $labels) {
        if (is_array($labels)) {
            $this->assertArrayNotHasKey('health-icons', $labels, "resources/lang/en/icons.php [{$group}] still labels health-icons");
        }
    }
});
