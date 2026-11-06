import './stimulus_bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
// import './vendor/bootstrap/dist/css/bootstrap.min.css';
import 'animate.css';
import './styles/app.css';

import $ from 'jquery';
import * as polyfill from 'event-source-polyfill';

import { StreamActions } from '@hotwired/turbo';

// <turbo-stream action="dispatch_event" event="server.xxx">: emits the DOM event "server.xxx" on document, so a
// private Turbo Stream can trigger the same listeners as the server-to-client events (e.g. live_render_on()).
StreamActions.dispatch_event = function () {
    document.dispatchEvent(new CustomEvent(this.getAttribute('event')));
};

window.$ = $;
window.EventSource = polyfill.default.EventSourcePolyfill;
