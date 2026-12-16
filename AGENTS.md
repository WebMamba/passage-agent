# AGENTS.md: passage-agent

Passage Agent is an agent package for Crew. Read [`CONTEXT.md`](CONTEXT.md) and
[`docs/adr/`](docs/adr) first, and Crew's own `AGENTS.md` for the standards: they hold
here too (strict types, no comments, `final readonly` value objects, tests as a caller
uses the code, no network in tests, phpstan at level max with no ignores).

- The agent is `agents/passage`: its manifest, its prompt (`AGENT.md`) and its skills.
  A new tool is listed under `tools`, a new card under `components`, a new state under
  `state`; the bundle never registers the agent by hand.
- A tool takes a shared state as an argument (`PassagePlan $plan`); it never injects one.
- Derived values (legs, the course to steer, the chart) are computed from the passage
  plan, never stored in it.
- Templates use the package's own CSS (`assets/src/passage.css`) and the cockpit's
  variables, never the application's Tailwind classes.
- sailor is the talk's demo and stays as it is: port from it, never change it.
- Crew's packages are required by path from `../crew/packages`. A feature this package
  needs from Crew is built in Crew first, then used here.
