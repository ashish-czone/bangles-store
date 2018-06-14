let mix = require('laravel-mix');
let CopyWebpackPlugin = require('copy-webpack-plugin');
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



let themes = ['bs3', 'bs3-admin'], paths = ['node_modules'], copyPaths = [];
copyPaths.push({
    from: '**/web/**/*',
    to: '[path][name].[ext]',
    context: "czone-tech/packages"
});

for(let i in themes){
    paths.push(path.resolve(__dirname, "resources/views/"+themes[i]+"/czone-tech/packages"));
    copyPaths.push({
        from: '**/web/**/*',
        to: themes[i]+'/[path][name].[ext]',
        context: "resources/views/"+themes[i]+"/czone-tech/packages"
    });
}
paths.push(path.resolve(__dirname, "czone-tech/packages"));

mix.webpackConfig({
    node: {
        fs: "empty"
    },
    resolve: {
        modules: paths
    },
    resolveLoader: {
        modules: ['node_modules', path.resolve(__dirname, 'czone-tech/packages/Theme/loaders')]
    },
    module :{
        rules:[
            {
                test: /\.s[ac]ss$/,
                enforce:'pre',
                use:[
                    {
                        loader: "theme-loader"
                    },
                    {
                        loader: "import-glob-loader"
                    }
                ]

            },
            {
                test: /\.js$/,
                enforce:'pre',
                loader: "theme-loader"
            }
        ]
    },
    plugins:[
        new CopyWebpackPlugin(copyPaths, {})
    ]
});

for(let i in themes){

    mix.js('resources/views/'+themes[i]+'/assets/js/main.js', 'public/'+themes[i]+'/js')
        .sourceMaps()
        .sass('resources/views/'+themes[i]+'/assets/sass/main.scss', 'public/'+themes[i]+'/css', {
            includePaths: ["resources/views/"+themes[i]+"/czone-tech/packages", "czone-tech/packages"]
        })
        .sourceMaps();

}

mix.copy('resources/js/*', 'public/js')
    .copy('resources/css/*', 'public/css')
    .copy('resources/js/tinymce/', 'public/js')

;
//if (mix.inProduction()) {
    //mix.version();
//}
//mix.browserSync('http://localhost/~ashish/bangles-store/public/admin');