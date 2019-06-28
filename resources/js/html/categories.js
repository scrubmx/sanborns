let navigation = require('../plugins/navigation');

/*
 |--------------------------------------------------------------------------
 | Document Ready Function
 |--------------------------------------------------------------------------
 */
$(function () {

    'use strict';

    navigation.categoriesToTop('.navigation--categories');

    navigation.navbarToTop('.navbar');

});
