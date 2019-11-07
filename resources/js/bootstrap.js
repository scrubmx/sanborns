/*
 |--------------------------------------------------------------------------
 | MomentJS
 |--------------------------------------------------------------------------
 |
 | A lightweight JavaScript date manipulation library for parsing, validating
 | and displaying formatted dates on the client-side. Also includes robust
 | support for i18n with a variety of locale bundles to load and switch.
 |
 */

window.moment = require('moment');
window.moment.locale('es');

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
 */

require('bootstrap');

/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

window.axios = require('axios');
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.headers.common['X-CSRF-Token'] = $('meta[name="csrf-token"]').attr('content');

