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
mix.setResourceRoot('../../');

let themes = ['bs3', 'bs3-admin'];

for(let i in themes){
    mix.js('resources/views/'+themes[i]+'/assets/js/main.js', 'public/'+themes[i]+'/js')
        .sourceMaps()
        .sass('resources/views/'+themes[i]+'/assets/sass/main.scss', 'public/'+themes[i]+'/css')
        .sourceMaps();

}

mix.copy('resources/assets/js/includes.js', 'public/js')
    .copy('resources/assets/js/tinymce/js', 'public/js')
;
//if (mix.inProduction()) {
    //mix.version();
//}
//mix.browserSync('http://localhost/~ashish/bangles-store/public/admin');