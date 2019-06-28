/*
 |--------------------------------------------------------------------------
 | Document Ready Function
 |--------------------------------------------------------------------------
 */

$(function () {

    'use strict';

    /**
     * Go to register form.
     */
     $('.panel-collapse').on('show.bs.collapse', function () {
        $(this).siblings('.faq-header').children('.faq-question').addClass('active');
    });

    $('.panel-collapse').on('hide.bs.collapse', function () {
        $(this).siblings('.faq-header').children('.faq-question').removeClass('active');
    });

    $('.register--more').click(event => {
        event.preventDefault();

        $('html, body').animate({
            scrollTop: $('.register__content').offset().top
        }, 1000);

    });

    // Show Reward Was Saved Modal
    if ($('#benefitSaveModal').length > 0) {
        $('#benefitSaveModal').modal();
    }

    if ($('#ticketSaveModal').length > 0) {
        $('#ticketSaveModal').modal();
    }

    if ($('#contestModal').length > 0) {
        $('#contestModal').modal();
    }

    if ($('#newsletterModal').length > 0) {
        $('#newsletterModal').modal();
    }

    /**
     * Tabs subscription
     */

    $('#subscription-next-personal').on('click', function(event){
        event.preventDefault();
        $('.nav-tabs a[href="#personal"]').tab('show');
    });

    if(window.location.hash) {
        var hash = window.location.hash.substring(1); //Puts hash in variable, and removes the # character
        var array = hash.split("-");

        if(array[0] == 'micuenta'){
            $('.nav-tabs a[href="#'+array[1]+'"]').tab('show');

            if(array.length > 2){
                $('.nav-tabs a[href="#record-'+array[2]+'"]').tab('show');
            }
        }
    }

    /**
     * Add responsive styles to iframe
     */

    $('iframe').parent().addClass('embed-responsive embed-responsive-16by9');
});
