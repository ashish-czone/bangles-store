let mix = require('laravel-mix');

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
mix.setResourceRoot('../');

mix.js('resources/assets/js/app.js', 'public/js')
    .sourceMaps()
    .copy('resources/assets/js/includes.js', 'public/js')
   .sass('resources/assets/sass/app.scss', 'public/css')
    .sourceMaps();


mix.js('resources/assets/js/admin.js', 'public/js')
    .sourceMaps()
    .copy('resources/assets/js/tinymce/js', 'public/js')
    .sass('resources/assets/sass/admin.scss', 'public/css')
    .sourceMaps();

//if (mix.inProduction()) {
    //mix.version();
//}
//mix.browserSync('http://localhost/~ashish/bangles-store/public/admin');