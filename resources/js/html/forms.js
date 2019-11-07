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
     * Validate form register personal
     */
    $('.validate-form-personal').on('click', function(event){
        event.preventDefault();

        let error = 0;
        let textError = '';

        $('#personal .validate').each(function() {
            if($(this).val() === '' || ! $(this).val()){
                error = 1;
                textError = "Todos los campos son obligatorios.";
            }else if($(this).attr('type') === 'email' && ! validateEmail($(this).val())){
                error = 1;
                textError = "Favor de ingresar un email correcto";
            }
        });

        if (error === 0) {
           $('.nav-tabs a[href="#payment"]').tab('show');
        } else {
            swal("Error", textError, "error");
        };
    });

    /**
     * Login form - show/hide password
     */
    $('.password-visible').click((event) => {
        $(event.currentTarget).toggleClass('fa-eye fa-eye-slash');

        if ($(event.currentTarget).hasClass('fa-eye')) {
            $(event.currentTarget).siblings('input').attr('type', 'password');
        } else {
            $(event.currentTarget).siblings('input').attr('type', 'text');
        }

        event.preventDefault();
    });
});
