import { Controller } from '@hotwired/stimulus';
import { getComponent } from '@symfony/ux-live-component';

const THEMES = ['light', 'dark', 'night'];

/**
 * Passage Agent's zone: follows the shared states. A new plan re-renders the plotter,
 * whose legs and chart the server computes; a new theme relights the zone. Removing a
 * waypoint changes the state, which the agent reads on its next run.
 */
export default class extends Controller {
    static targets = ['plan'];
    static values = { state: Object };

    follow({ detail: { state } }) {
        this.stateValue = state;
        this.light(state.theme?.name);
        this.redraw(state.plan);
    }

    remove({ params: { index } }) {
        const plan = this.stateValue.plan ?? { waypoints: [] };
        const waypoints = (plan.waypoints ?? []).toSpliced(index, 1);
        this.dispatch('set-state', { prefix: 'ag-ui', detail: { state: { ...this.stateValue, plan: { ...plan, waypoints } } } });
    }

    light(theme) {
        if (!THEMES.includes(theme)) return;

        THEMES.forEach((name) => this.element.classList.toggle(`passage--${name}`, name === theme));
    }

    async redraw(plan) {
        if (!plan || !this.hasPlanTarget) return;

        const component = await getComponent(this.planTarget);
        component.set('plan', plan, true);
    }
}
