/**
 * Make the selector (navigation bar) stick to the top of the screen on scroll
 * @return {Object}
 */
module.exports = {
    categoriesToTop: function (selector) {
        let navigation = selector || '.navigation--categories',
            $window = $(window),
            $categories = $(navigation),
            $navbar = $('.navbar');

        if ($categories.length) {
            $window.bind('scroll', function() {
                if ($window.scrollTop() > 200) {
                    $categories.addClass('fixed-top');
                } else {
                    $categories.removeClass('fixed-top');
                }

                $navbar.addClass('categories--enabled');
            });
        }
    },

    navbarToTop: function (selector) {
        let navbar = selector || '.navbar',
            $window = $(window),
            $navbar = $(navbar);

        $window.bind('scroll', function () {
            if ($window.scrollTop() > 200) {
                $navbar.addClass('fixed-top');
            } else {
                $navbar.removeClass('fixed-top');
            }
        });
    }
};
