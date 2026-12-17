# Passage Agent

An ocean-passage navigator for [Crew](https://github.com/WebMamba/crew): it plans a
Pacific crossing, Panama to Tahiti, with the crew, and draws it on a chart plotter that
fills the zone, under a chat of glass that collapses to a bubble. It is the first agent
package of Crew, ported from the demo of the SymfonyCon talk.

## What it shows

- **Shared states**: the passage plan and the theme, kept with the conversation, changed
  by the agent's tools and by the skipper, and drawn by the chart plotter.
- **Cards** in the chat: a chart, the live sea state at a position, a list of links.
- **A frontend tool**: `get_boat_position` runs on the skipper's device.
- **An interrupt**: `reserve_mooring` asks the skipper before it reserves anything.
- **Skills**: sail handling and the cyclone seasons, loaded when the question needs them.
- **Night watch**: the chart plotter in red light, and only the chart plotter.

## Install it in Crew

Until Crew's packages are on Packagist, Passage Agent is required by path:

```bash
cd crew/app
composer config repositories.passage-agent '{"type": "path", "url": "../../passage-agent"}'
composer require webmamba/passage-agent:@dev symfony/ux-live-component symfony/ux-leaflet-map
```

Its bundle adds its agent to Crew, its assets to AssetMapper, and Flex registers its
Stimulus controller. The application configures the map renderer
(`ux_map.renderer: leaflet://default`) and the Live Component route, as their recipes do.

## Test it

```bash
composer install
vendor/bin/phpunit
vendor/bin/phpstan analyse
vendor/bin/php-cs-fixer fix --dry-run
```

Tests boot Crew with the agent, run it with a scripted platform, and open its zone in
the cockpit; they never call a real model.

## Words and decisions

- [`CONTEXT.md`](CONTEXT.md): the sailing words, and what Crew's words mean here.
- [`docs/adr/`](docs/adr): the decisions of this package.
