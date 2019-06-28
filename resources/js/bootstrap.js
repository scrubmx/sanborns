
/*
 |--------------------------------------------------------------------------
 | Lodash
 |--------------------------------------------------------------------------
 |
 | Lodash is a general purpose library which provides utility functions to
 | solve common programming tasks like manipulating strings, arrays and
 | objects using an elegant syntax while still being very performant.
 |
 */

window._ = require('lodash');

/*
 |--------------------------------------------------------------------------
 | Global jQuery Instance
 |--------------------------------------------------------------------------
 |
 | We'll load jQuery and the Bootstrap jQuery plugin which provides support
 | for JavaScript based Bootstrap features such as modals and tabs. This
 | code may be modified to fit the specific needs of your application.
 |
 */
window.Popper = require('popper.js').default;

window.$ = window.jQuery = require('jquery');

/*
 |--------------------------------------------------------------------------
 | Twitter Bootstrap
 |--------------------------------------------------------------------------
 |
 | Here we can require only the specific twitter bootstrap components that
 | our application is going to use, this way we don't include the whole
 | library and we reduce the file size of our final javascript file.
 |
 | Available: "affix", "alert", "button", "carousel", "collapse", "dropdown"
 |            "modal", "popover", "scrollspy", "tab", "tooltip"
 |
 */

require('bootstrap/dist/js/bootstrap.bundle.js');

/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

window.axios = require('axios');

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Next we will register the CSRF Token as a common header with Axios so that
 * all outgoing HTTP requests automatically have it attached. This is just
 * a simple convenience so we don't have to attach every token manually.
 */

let token = document.head.querySelector('meta[name="csrf-token"]');

if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allows your team to easily build robust real-time web applications.
 */

// import Echo from 'laravel-echo'

// window.Pusher = require('pusher-js');

// window.Echo = new Echo({
//     broadcaster: 'pusher',
//     key: 'your-pusher-key'
// });
