<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Tool;

use Symfony\AI\Agent\Toolbox\Attribute\AsTool;
use WebMamba\PassageAgent\Theme;

#[AsTool(
    name: 'set_theme',
    description: <<<'TXT'
Switch the chart and the passage plan between the light, dark and night themes.
"night" is night-watch mode: red light, which preserves night vision in the cockpit.
Only call it when the user asks to change the display (a theme, dark mode, red light)
or says they are on night watch right now. Never switch on your own: questions about
tonight's weather, sunset or planning a passage are not a request to change the screen.
The current theme is in your shared state: if it is already the one asked for, say so
instead of calling this tool.
TXT,
)]
final readonly class SetTheme
{
    /**
     * @param string $theme "light", "dark" or "night"
     */
    public function __invoke(string $theme, Theme $current): string
    {
        $theme = strtolower(trim($theme));
        if (!\in_array($theme, Theme::NAMES, true)) {
            return \sprintf('"%s" is not a theme. Use "light", "dark" or "night".', $theme);
        }

        if ($theme === $current->name) {
            return \sprintf('The theme was already %s, so nothing changed.', $theme);
        }

        $current->name = $theme;

        return \sprintf('Theme set to %s.', $theme);
    }
}
