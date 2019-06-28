const Cookie = require('js-cookie');

/*
 |--------------------------------------------------------------------------
 | Document Ready Function
 |--------------------------------------------------------------------------
 */
$(function () {

    'use strict';

    /**
     * Set cookie so message from cookies will only be displayed once.
     */
    if (Cookie.get('sanborns_cookies_message_displayed') === undefined) {
        $('#message-cookies').addClass('active');

        $('.message--cookies-close').click(function() {
            $('#message-cookies').removeClass('active');
            Cookie.set('sanborns_cookies_message_displayed', true, { expires: 365 })
        });
    }
});
