require('slick-carousel/slick/slick');

/*
 |--------------------------------------------------------------------------
 | Document Ready Function
 |--------------------------------------------------------------------------
 */

$(function () {

    'use strict';

    /**
     * Carousel slick
     * @link http://kenwheeler.github.io/slick
     */

    $('.slider').slick({

        // normal options...
        infinite: true,
        slidesToShow: 4,
        slidesToScroll: 4,

        // the magic
        responsive: [{

            breakpoint: 1024,
            settings: {
            slidesToShow: 4,
            infinite: true
          }

        }, {

            breakpoint: 992,
            settings: {
            slidesToShow: 2,
            slidesToScroll: 2,
            centerMode: true,
            dots: false,
          }

        }, {

            breakpoint: 768,
            settings: {
            slidesToShow: 1,
            slidesToScroll: 1,
            centerMode: true,
            variableWidth: true,
            dots: false

          }

        }]
    });

});
