let mix = require('laravel-mix');
let imagemin = require('imagemin');
let imageminSvgo = require('imagemin-svgo');
let {extendDefaultPlugins} = require('svgo');

mix.js('assets/src/js/main.js', 'assets/dist/js')
    .autoload({
        jquery: ['$', 'window.jQuery']
    })
    .webpackConfig({
        externals: {
            jquery: 'jQuery',
        }
    })
    .sass('assets/src/scss/main.scss', 'assets/dist/css', {
        sassOptions: {
            indentWidth: 4
        }
    })
    .browserSync({
        proxy: {
            target: 'http://aceo.test',
        },
        files: [
            '**/*.php',
            'assets/dist/js/*.js',
            'assets/dist/css/*.css'
        ]
    })
    .setPublicPath('./')
    .options({
        processCssUrls: false
    })
    .disableNotifications()
    .after(() => {
        (async () => {
            await imagemin(['./assets/src/svg/*.svg'], {
                destination: './assets/dist/svg',
                plugins: [
                    imageminSvgo({
                        plugins: extendDefaultPlugins([
                            {
                                name: 'removeViewBox',
                                active: false
                            },
                            {
                                name: 'removeRasterImages',
                                active: true
                            },
                            {
                                name: 'removeStyleElement',
                                active: true
                            },
                            {
                                name: 'removeScriptElement',
                                active: true
                            },
                        ])
                    })
                ]
            });
        })();
    });
