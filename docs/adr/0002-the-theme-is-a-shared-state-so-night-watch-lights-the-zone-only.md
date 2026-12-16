# The theme is a shared state, so night watch lights the zone only

`set_theme` changes the shared state `theme`, and the chart plotter's template takes its
class from it (`passage--night`). Nothing more is needed: the change reaches the page as
a state change, stays with the conversation, is stated to the model each run, and can
change only what the template draws. Night watch therefore lights Passage Agent's zone
in red, and the cockpit around it keeps its own theme, as
[Crew's ADR 0010](https://github.com/WebMamba/crew/blob/main/docs/adr/0010-an-agents-effect-tools-stop-at-its-agent-zone.md)
asks of an agent's effect tools.

## Considered Options

- **An effect tool of Crew's** that changes the cockpit's theme: an agent would restyle a
  page other agents share.
