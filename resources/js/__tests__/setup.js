
/*
 |--------------------------------------------------------------------------
 | Global jQuery Instance
 |--------------------------------------------------------------------------
 |
 | Here we setup an instance of the jQuery object in the window namespace
 | this is done just before requiring twitter bootstrap to ensure that
 | it works properly since bootstrap expects it to be in that scope
 |
 */

global.$ = global.jQuery = require('jquery');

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

/*
 |--------------------------------------------------------------------------
 | VueJS
 |--------------------------------------------------------------------------
 |
 | Vue is a modern JavaScript library for building interactive web interfaces
 | using reactive data binding and reusable components. Vue's API is clean
 | and simple, leaving you to focus on building your next great project.
 |
 */

window.Vue = require('vue');

window.Vue.config.devtools = false;
window.Vue.config.productionTip = false;
