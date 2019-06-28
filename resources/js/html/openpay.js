/*
 |--------------------------------------------------------------------------
 | Document Ready Function
 |--------------------------------------------------------------------------
 */

$(function () {

    'use strict';

    if (document.getElementById('form-subcribe-user') && typeof openpayKeys != "undefined") {
        OpenPay.setId(openpayKeys.id);
        OpenPay.setApiKey(openpayKeys.publicKey);
        OpenPay.setSandboxMode(openpayKeys.sandbox);
    }

    $('.confirm-payment-openpay-card').on('click', function(event) {
        event.preventDefault();
    });

    window.statSend = 'no'; // Prevenir doble envio
    $('.subscribe-payment-openpay-card').on('click', function(event) {
        event.preventDefault();
        if ( window.statSend == 'no' ) {
            $(this).hide();
            $('.loader').show();
            window.statSend = 'si';

            $("#form-subcribe-user").prop( "disabled", true);

            /* Previene hacer submit más de una vez */
            $(this).prop("disabled", true);
            OpenPay.token.extractFormAndCreate('form-subcribe-user', success_callbak, error_callbak);
            /* Previene que la información de la forma sea enviada al servidor */
            return false;

        }else{
            console.log('cargando....');
            $(this).hide();
            $('.loader').show();
        }
    });

    var success_callbak = function(response) {
        var token_id = response.data.id;
        $('#token_id').val(token_id);
        var site_url = $('#site_url').val();

        /* and submit */
        $("#form-subcribe-user").attr('action', site_url+'/register/openpay').submit();
    };

    var error_callbak = function(response) {
        var desc = response.data.description != undefined ? response.data.description : response.message;

        swal( "Error" ,  desc ,  "error" );
        $('html, body').animate({scrollTop:0}, 'slow');
        $('#subscribeCheckout').modal('hide');
        $('.subscribe-payment-openpay-card').removeAttr( "disabled" ).show();
        $('.loader').hide();
        window.statSend = 'no';
    };

    // SEND FORM DATA PAYMENT STORE OPENPAY
    $('.confirm-payment-openpay-store').on('click', function(event) {
        event.preventDefault();
        var site_url = $('#site_url').val();
        $("#form-subcribe-user").attr('action', site_url+'/register/store').submit();
    });


});
