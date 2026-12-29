import { Controller } from '@hotwired/stimulus';
import { createPopper } from '@popperjs/core';

// elements made interactive by the Twig function interactive(object, context)
const TRIGGER = '[data-interactive-url]';
// elements that already turn Enter/Space into a click
const NATIVE = 'button, a[href], input, select, textarea, summary';
// long press on touch screens / pens: duration and max finger movement
const LONG_PRESS_MS = 500;
const LONG_PRESS_TOLERANCE_PX = 10;
const SPINNER = '<span class="dropdown-item-text text-muted"><span class="spinner-border spinner-border-sm" role="status"></span></span>';

/*
 * The single interactions menu of the page (Twig component InteractionsMenu, a .dropdown-menu in <body>).
 *
 * Clicks (and Enter/Space) and context menus (right click, long press, context-menu key) on any element with the
 * attributes of the Twig function interactive() are delegated to the document, so elements added later (Turbo
 * Streams, Live Components) need nothing more. The long press is detected here with Pointer Events (touch/pen),
 * because not every browser turns it into a "contextmenu" event (iOS Safari does not):
 * - element without data-interactive-default: click and context menu open the menu;
 * - element with data-interactive-default: click executes the default interaction (submit of the defaultForm target
 *   to app_interaction_default with its object/context), the context menu opens the menu.
 * The menu is placed next to the element with Popper and its frame (re)loads the interactions from
 * data-interactive-url each time it is opened.
 * It closes on a click outside, Escape, a click on the same element, a submitted interaction, or when the element is
 * removed from the page.
 *
 * Actions: loaded on "turbo:frame-load", hide on "submit".
 */
export default class extends Controller {
    static targets = ['frame', 'defaultForm'];

    connect() {
        this.reference = null;
        this.popper = null;
        this.longPress = null;
        this.longPressed = false;
        this.onPointerDown = this.onPointerDown.bind(this);
        this.onClick = this.onClick.bind(this);
        this.onContextMenu = this.onContextMenu.bind(this);
        this.onKeydown = this.onKeydown.bind(this);
        this.onStreamRender = this.onStreamRender.bind(this);
        document.addEventListener('pointerdown', this.onPointerDown);
        document.addEventListener('click', this.onClick);
        document.addEventListener('contextmenu', this.onContextMenu);
        document.addEventListener('keydown', this.onKeydown);
        document.addEventListener('turbo:before-stream-render', this.onStreamRender);
    }

    disconnect() {
        document.removeEventListener('pointerdown', this.onPointerDown);
        document.removeEventListener('click', this.onClick);
        document.removeEventListener('contextmenu', this.onContextMenu);
        document.removeEventListener('keydown', this.onKeydown);
        document.removeEventListener('turbo:before-stream-render', this.onStreamRender);
        this.cancelLongPress();
        this.hide();
    }

    // touch/pen on an interactive element: opens the menu if it is held still for LONG_PRESS_MS
    onPointerDown(event) {
        this.longPressed = false;
        this.cancelLongPress();
        if (event.pointerType === 'mouse' || this.element.contains(event.target)) {
            return;
        }
        const trigger = event.target.closest(TRIGGER);
        if (!trigger) {
            return;
        }

        const startX = event.clientX;
        const startY = event.clientY;
        const cancel = () => this.cancelLongPress();
        const move = (e) => {
            if (Math.hypot(e.clientX - startX, e.clientY - startY) > LONG_PRESS_TOLERANCE_PX) {
                cancel();
            }
        };
        const timer = setTimeout(() => {
            this.cancelLongPress();
            // the click / contextmenu ending this gesture must not act again
            this.longPressed = true;
            this.show(trigger, false);
        }, LONG_PRESS_MS);

        // pointercancel: the browser took the gesture (e.g. scroll)
        this.longPress = { timer, cancel, move };
        document.addEventListener('pointermove', move);
        document.addEventListener('pointerup', cancel);
        document.addEventListener('pointercancel', cancel);
    }

    cancelLongPress() {
        if (!this.longPress) {
            return;
        }
        const { timer, cancel, move } = this.longPress;
        clearTimeout(timer);
        document.removeEventListener('pointermove', move);
        document.removeEventListener('pointerup', cancel);
        document.removeEventListener('pointercancel', cancel);
        this.longPress = null;
    }

    onClick(event) {
        if (this.element.contains(event.target)) {
            return;
        }
        if (this.longPressed) {
            // end of a long press that already opened the menu
            this.longPressed = false;
            event.preventDefault();
            return;
        }
        const trigger = event.target.closest(TRIGGER);
        if (!trigger) {
            this.hide();
            return;
        }
        event.preventDefault();
        // detail === 0: click generated by the keyboard on a native element (button, link)
        this.activate(trigger, event.detail === 0);
    }

    // right click, long press on touch screens, context-menu key / Shift+F10: always the menu
    onContextMenu(event) {
        if (this.element.contains(event.target)) {
            return;
        }
        const trigger = event.target.closest(TRIGGER);
        if (!trigger) {
            this.hide();
            return;
        }
        event.preventDefault();
        // Android also turns the long press into a contextmenu: one menu per gesture
        this.cancelLongPress();
        if (this.longPressed && this.reference === trigger) {
            return;
        }
        // opened from the keyboard (context-menu key): no pointer coordinates
        this.show(trigger, event.clientX === 0 && event.clientY === 0);
    }

    onKeydown(event) {
        if (event.key === 'Escape' && this.reference) {
            const reference = this.reference;
            this.hide();
            reference.focus();
            return;
        }
        if (event.key !== 'Enter' && event.key !== ' ') {
            return;
        }
        const trigger = event.target instanceof Element ? event.target.closest(TRIGGER) : null;
        if (!trigger || trigger !== event.target || trigger.matches(NATIVE)) {
            return;
        }
        event.preventDefault();
        this.activate(trigger, true);
    }

    // a stream may have removed (or replaced) the element the menu is attached to
    onStreamRender() {
        requestAnimationFrame(() => {
            if (this.reference && !this.reference.isConnected) {
                this.hide();
            }
        });
    }

    // click / Enter / Space on an interactive element
    activate(trigger, byKeyboard) {
        if (trigger.dataset.interactiveDefault !== undefined) {
            this.hide();
            this.executeDefault(trigger);
        } else {
            this.toggle(trigger, byKeyboard);
        }
    }

    // the server chooses and executes the default interaction (InteractionEngine::findDefault())
    executeDefault(trigger) {
        const form = this.defaultFormTarget;
        form.elements.namedItem('object').value = trigger.dataset.interactiveObject;
        form.elements.namedItem('context').value = trigger.dataset.interactiveContext;
        form.requestSubmit();
    }

    toggle(trigger, byKeyboard) {
        if (this.reference === trigger) {
            this.hide();
        } else {
            this.show(trigger, byKeyboard);
        }
    }

    show(trigger, byKeyboard) {
        this.hide();
        this.reference = trigger;
        this.focusFirstItem = byKeyboard;
        trigger.setAttribute('aria-expanded', 'true');

        const frame = this.frameTarget;
        const url = trigger.dataset.interactiveUrl;
        frame.innerHTML = SPINNER;
        if (frame.getAttribute('src') === url) {
            frame.reload();
        } else {
            frame.src = url;
        }

        this.element.classList.add('show');
        this.popper = createPopper(trigger, this.element, {
            placement: 'bottom-start',
            modifiers: [{ name: 'offset', options: { offset: [0, 2] } }],
        });
    }

    hide() {
        if (!this.reference) {
            return;
        }
        this.reference.setAttribute('aria-expanded', 'false');
        this.reference = null;
        this.popper?.destroy();
        this.popper = null;
        this.element.classList.remove('show');
    }

    // the content changed size: let Popper place the menu again
    loaded() {
        this.popper?.update();
        if (this.reference && this.focusFirstItem) {
            this.element.querySelector('.dropdown-item')?.focus();
        }
        this.focusFirstItem = false;
    }
}
