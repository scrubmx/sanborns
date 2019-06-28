import { type } from "os";

/*
 |--------------------------------------------------------------------------
 | Document Ready Function
 |--------------------------------------------------------------------------
 */

$(function () {

    'use strict';

    $('.reason-low label').on('click', function(){
        $('.reason-low label input[type="radio"]').attr('checked', false);
        $(this).children('input[type="radio"]').attr('checked', true);
    });

    /**
     * Valodate form register personal
     */
    $('.validate-form-personal').on('click', function(event){
        event.preventDefault();
        var error = 0;
        var textError = '';
        $('#personal .validate').each(function() {
            if( $(this).val() == '' || !$(this).val()){
                error = 1;
                textError = "Todos los campos son obligatorios.";
            }else if( $(this).attr('type') == 'email' && ! validateEmail($(this).val())  ){
                error = 1;
                textError = "Favor de ingresar un email correcto";
            }
        });

        if (error == 0) {
           $('.nav-tabs a[href="#payment"]').tab('show');
        }else{
            swal( "Error" ,  textError ,  "error" )
        };
    });

    /**
     * Validación de emails
     */
    window.validateEmail = function (email) {
        var regExp = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        return regExp.test(email);
    };

    /**
     * Login form - show/hide password
     */
    $('.password-visible').click(e => {
        $(e.currentTarget).toggleClass('fa-eye fa-eye-slash');
        if($(e.currentTarget).hasClass('fa-eye'))
            $(e.currentTarget).siblings('input').attr('type','password');
        else
            $(e.currentTarget).siblings('input').attr('type','text');
        e.preventDefault();
    });

    /**
     * Hide login form and show form to enter email to recover password
     */
    $('#recover-password').click(e => {
        $('.login-form').toggleClass('d-none');
        $('.recover-form').removeClass('d-none').addClass('d-block');
    });

    /**
     * Show success message if recover password email has been sent
     */
    $('#recover-message').click(e => {
        $('.recover-form').toggleClass('d-block d-none');
        $('.recover-message').removeClass('d-none').addClass('d-block');
    });
});
