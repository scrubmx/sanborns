/**
 * Make the selector (navigation bar) stick to the top of the screen on scroll
 * @return {Object}
 */
module.exports = {

    categoriesToTop: function (selector) {
        var navigation   = selector || '.navigation--categories',
            $window  = jQuery(window),
            $categories  = jQuery(navigation),
            $navbar = $('.navbar');

        if ($categories.length) {
            $window.bind('scroll', function () {
                if ( $window.scrollTop() > 200 ) {
                    $categories.addClass('fixed-top');
                } else {
                    $categories.removeClass('fixed-top');
                }

                $navbar.addClass('categories--enabled');
            });
        }
    },

    navbarToTop: function (selector) {
        var navbar   = selector || '.navbar',
            $window  = jQuery(window),
            $navbar  = jQuery(navbar);

        $window.bind('scroll', function () {
            if ( $window.scrollTop() > 200 ) {
                $navbar.addClass('fixed-top');
            } else {
                $navbar.removeClass('fixed-top');
            }
        });
    }

};
