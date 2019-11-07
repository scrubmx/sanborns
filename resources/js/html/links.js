/*
 |--------------------------------------------------------------------------
 | Document Ready Function
 |--------------------------------------------------------------------------
 */
$(function() {

    'use strict';

    /**
     * Send links with the "data-method" attribute as forms.
     *
     * @link https://laravel.com/docs/routing#form-method-spoofing
     */
    $('a[data-method]').click(function(event) {
        let $this = $(this),
            token = $('meta[name="csrf-token"]').attr('content'),
            method = $this.data('method'),
            action = $this.attr('href');

        if (typeof method === 'undefined' || method === 'GET') return;

        event.preventDefault();

        $(`<form action="${action}" method="POST" style="display: none"></form>`)
            .append(`<input name="_token" value="${token}">`)
            .append(`<input name="_method" value="${method}">`)
            .appendTo('body')
            .submit();
    });
});
