import { Controller } from '@hotwired/stimulus';
import * as bootstrap from 'bootstrap';

/*
 * Dropdown of the interactions of an object: they are (re)loaded in the frame target from urlValue each time the
 * dropdown is opened, so they always match the current situation.
 *
 * Actions: load on "show.bs.dropdown", loaded on "turbo:frame-load".
 */
export default class extends Controller {
    static targets = ['frame'];
    static values = { url: String };

    load() {
        const frame = this.frameTarget;
        frame.innerHTML = '<span class="dropdown-item-text text-muted"><span class="spinner-border spinner-border-sm" role="status"></span></span>';
        if (frame.getAttribute('src') === this.urlValue) {
            frame.reload();
        } else {
            frame.src = this.urlValue;
        }
    }

    // the content changed size: let Popper place the menu again
    loaded() {
        const toggle = this.element.querySelector('[data-bs-toggle="dropdown"]');
        if (toggle) {
            bootstrap.Dropdown.getInstance(toggle)?.update();
        }
    }
}
