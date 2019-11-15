let Isotope = require('isotope-layout');
let ImagesLoaded = require('imagesloaded');

/*
 |--------------------------------------------------------------------------
 | Document Ready Function
 |--------------------------------------------------------------------------
 */
$(function() {

    'use strict';

    let isotopeContainer = document.querySelector('.isotope');

    if (! isotopeContainer) {
        return;
    }

    /**
     * Create a new Isotope instance on the container.
     * @link https://isotope.metafizzy.co/#initialize-with-vanilla-javascript
     */
    new ImagesLoaded(isotopeContainer, () => {
        window.iso = new Isotope('.isotope', {
            itemSelector: '.isotope-item',
            layoutMode: 'fitRows',
            filter: '*',
        });
    });

    $('.isotope-filters a').click((event) => {
        // Toggle the siblings active class
        $(event.target).addClass('active').siblings().removeClass('active');

        // Only display items that match the selected filter
        iso.arrange({ filter: $(event.target).data('filter') });

        event.preventDefault();
    });
});
