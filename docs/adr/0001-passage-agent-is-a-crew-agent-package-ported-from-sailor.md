# Passage Agent is a Crew agent package, ported from sailor

Passage Agent is `webmamba/passage-agent`, a Symfony bundle that Crew installs with
Composer: its agent folder (`agents/passage`, with its manifest, prompt and skills), its
tools, its cards, its frontend tools and its chart plotter. Its code is ported from
sailor, the demo of the SymfonyCon talk, which stays as it is
([Crew's ADR 0057](https://github.com/WebMamba/crew/blob/main/docs/adr/0057-passage-agent-is-the-first-agent-package-ported-from-sailor-into-its-own-repository.md)).

What changed from sailor, each because Crew does it another way:

| In sailor | In Passage Agent |
|---|---|
| The passage plan is a service the AG-UI SDK fills and resets | The shared state `plan`, which a tool takes as an argument |
| `set_theme` and `set_locale` change the whole page | `set_theme` changes the shared state `theme`, which lights the zone only; `set_locale` is left out |
| `reserve_mooring` returns an interrupt with a card | It implements Crew's `InterruptingTool`; the chat asks Yes or No |
| The cards use ag-ui-php's `#[AsAgentComponent]` | They use Crew's, and the manifest lists them under `components` |
| `get_boat_position` is registered on the page's client | It is the default export of `frontend_tools.js`, which the manifest names |
| Tailwind classes | Its own CSS, written with the cockpit's variables |

Until Crew's packages are on Packagist, Passage Agent requires them by path from
`../crew/packages` ([Crew's ADR 0019](https://github.com/WebMamba/crew/blob/main/docs/adr/0019-crew-is-one-monorepo-each-agent-is-its-own-repository.md)).
