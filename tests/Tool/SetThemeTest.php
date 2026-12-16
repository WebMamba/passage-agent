<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Tests\Tool;

use PHPUnit\Framework\TestCase;
use WebMamba\PassageAgent\Theme;
use WebMamba\PassageAgent\Tool\SetTheme;

final class SetThemeTest extends TestCase
{
    public function testNightWatchTurnsTheZoneRed(): void
    {
        $theme = new Theme();

        self::assertSame('Theme set to night.', (new SetTheme())(' Night ', $theme));
        self::assertSame('night', $theme->name);
    }

    public function testTheThemeAlreadyOnIsNotChanged(): void
    {
        self::assertSame('The theme was already light, so nothing changed.', (new SetTheme())('light', new Theme()));
    }

    public function testAnUnknownThemeChangesNothingAndSaysWhichExist(): void
    {
        $theme = new Theme();

        self::assertSame('"sepia" is not a theme. Use "light", "dark" or "night".', (new SetTheme())('sepia', $theme));
        self::assertSame('light', $theme->name);
    }
}
