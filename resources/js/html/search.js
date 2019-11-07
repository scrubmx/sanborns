/*
 |--------------------------------------------------------------------------
 | Document Ready Function
 |--------------------------------------------------------------------------
 */
$(function () {

    'use strict';

    /**
     * Display or hidden modal search form (all site)
     */
    if (screen.width < 991) {
        $('.nav--search, .modal-search .close').click((event) => {
            event.preventDefault();
            $('.modal-search').toggleClass('modal-search--active');
            $('body, html').toggleClass('overflow-hidden');
            $('.navbar-collapse').collapse('hide');
        });

        $('.navbar-toggler.collapsed').click((event) => {
            event.preventDefault();
            search_hidden();
        });

        $(document).keyup((event) => {
            if (event.keyCode === 27) {
                search_hidden();
            }
        });

        let search_hidden = () => {
            $('.modal-search').removeClass('modal-search--active');
            $('body, html').removeClass('overflow-hidden');
        }
    }
});
