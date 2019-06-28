const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/js/app.js', 'public/js')
    .sass('resources/sass/app.scss', 'public/css')
    .sourceMaps()
    .options({
        autoprefixer: {
            options: { grid: true }
        }
    })
    .webpackConfig({
        module: {
            rules: [{
                test: /\.svg$/,
                use: [{
                    loader: 'html-loader',
                    options: { minimize: true }
                }]
            }]
        }
    });

Mix.listen('configReady', (config) => {
    const rules = config.module.rules;
    const targetRegex = /(\.(png|jpe?g|gif)$|^((?!font).)*\.svg$)/;
    for (let rule of rules) {
        if (rule.test.toString() === targetRegex.toString()) {
            rule.exclude = /\.svg$/;
            break;
        }
    }
});
