# The chart plotter is a Live Component that renders the passage plan

The chart plotter is a Live Component, `PassageAgent:Plan`, whose one prop is the
passage plan. When the plan changes (the agent adds a waypoint, the skipper removes
one), the zone's Stimulus controller hears `ag-ui:state-changed` and sets the new plan
on the component, which the server renders again: the legs, the course to steer and the
chart are computed in PHP, once. AG-UI stays the only way the agent changes the zone;
the Live Component only draws
([Crew's ADR 0066](https://github.com/WebMamba/crew/blob/main/docs/adr/0066-a-template-may-redraw-from-its-shared-states-with-a-live-component.md)).

A waypoint the skipper removes changes the shared state with `ag-ui:set-state`; the
agent reads it in its next run.

## Considered Options

- **Drawing the plotter in JavaScript**: no round trip, but the distances would be
  computed twice, in PHP for the model and in JavaScript for the page, and the chart
  driven by hand with Leaflet.
