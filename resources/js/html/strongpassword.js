const passwordValidator = require('password-validator');

/*
 |--------------------------------------------------------------------------
 | Document Ready Function
 |--------------------------------------------------------------------------
 */
$(function () {

    'use strict';

    /**
     * Display level strong password from user.
     * @link https://github.com/tarunbatra/password-validator/wiki
     */
    let password = new passwordValidator();

    password
        .is().min(8)  // Minimum length 8
        .has().uppercase() // Must have uppercase letters
        .has().lowercase() // Must have lowercase letters
        .has().digits() // Must have digits
        .is().not().oneOf(['password', 'Passw0rd', 'Password123', '123456', 'god', 'password123', 'qwerty', '123456789', 'admin', 'abc123', '123123', 'password1', 'qwerty123', 'iloveyou']); // Blacklist these values

    $('#new_password').keyup(e => {
        let targetValidation = e.currentTarget;
        let blacklist = password.validate(targetValidation.value, { list: true });

        removeClassTarget(targetValidation);

        switch(blacklist.length) {
            case 0:
                $(targetValidation).addClass('password-high-secure');
                $('.help-block').html('Fuerte');
                break;
            case 1:
                $(targetValidation).addClass('password-secure');
                $('.help-block').html('Moderadamente fuerte');
                break;
            case 2:
                $(targetValidation).addClass('password-middle-secure');
                $('.help-block').html('Moderadamente débil');
                break;
            default:
                $(targetValidation).addClass('password-unsecure');
                $('.help-block').html('Débil');
        }

        if (targetValidation.value.length < 1) {
            removeClassTarget(targetValidation);
        }

        if (blacklist.find(k => k == 'oneOf')) {
            $(targetValidation).addClass('password-high-unsecure');
            $('.help-block').html('Muy débil');
        }
    });

    let removeClassTarget = (targetValidation) => {
        $(targetValidation).removeClass((_, css) => {
            return (css.match (/\bpassword-\S+/g) || []).join(' ');
        });
        $('.help-block').html('');
    }

});
