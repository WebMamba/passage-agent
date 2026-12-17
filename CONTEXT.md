# Passage Agent

An ocean-passage navigator for [Crew](https://github.com/WebMamba/crew): a Pacific
crossing, Panama to Tahiti, planned with the crew in the chat and drawn on a chart
plotter beside it.

The harness's words (agent, manifest, tool, agent component, frontend tool, interrupt,
shared state, agent template…) are defined by
[Crew's glossary](https://github.com/WebMamba/crew/blob/main/CONTEXT.md); this one says
what each is here, and adds the sailing words.

## Language

**Passage plan**:
The waypoints of the crossing, in sailing order: the shared state `plan`, which the
agent's tools and the skipper both change. Legs are derived from it, never stored.
_Avoid_: trip, itinerary, route (a route is what the chart draws)

**Waypoint**:
A named position of the passage plan, with an optional one-line tip ("Clear in at
Atuona").
_Avoid_: stop, point

**Leg**:
The stretch between two consecutive waypoints: its great-circle distance in nautical
miles and its days at sea at 6 knots.
_Avoid_: segment, step

**Chart plotter**:
Passage Agent's agent template: the course to steer, the boat's instruments, the chart
and the passage plan, over the whole zone, with the chat floating over it. A Live Component (`PassageAgent:Plan`) renders it
from the passage plan.
_Avoid_: panel, dashboard, sidebar

**Course to steer**:
The great-circle bearing from the boat to the next waypoint (the end of the leg the boat
is on), shown big on the chart plotter with the turn to make from the current heading.
Derived, never stored.
_Avoid_: heading (that is where the boat points now), bearing (in prose)

**Dead reckoning**:
Predicting the boat's position from its position, speed and heading over a number of
hours, along a great circle, assuming they stay constant (`predict_position`). The
instruments it reads are simulated.
_Avoid_: routing, weather routing (that also accounts for wind and polars)

**Night watch**:
The `night` theme: the chart plotter in red light, which keeps the skipper's night
vision. The theme is the shared state `theme`, so it lights Passage Agent's zone only,
and stays with the conversation.
_Avoid_: dark mode (that is the `dark` theme), red mode

**Card**:
An agent component Passage Agent shows in the chat: the chart (`render_map`), the sea
state (`render_sea_state`) and a list of links (`render_link_list`).
_Avoid_: widget
