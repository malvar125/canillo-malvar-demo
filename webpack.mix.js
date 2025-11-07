const mix = require('laravel-mix');
const ReactRefreshWebpackPlugin = require('@pmmmwh/react-refresh-webpack-plugin');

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
    .react()
    .sass('resources/sass/app.scss', 'public/css', {
        sassOptions: {
            quietDeps: true, // Suppress dependency warnings
            loadPaths: ['./node_modules'],
        }
    });

// Configure Hot Module Replacement (HMR) to avoid port 8080 conflicts
mix.options({
    hmrOptions: {
        host: '127.0.0.1',
        port: 8082,
    }
});

if (mix.inProduction()) {
    mix.version();
} else {
    mix.webpackConfig({
        plugins: [new ReactRefreshWebpackPlugin()],
        devServer: {
            hot: true,
            host: '127.0.0.1',
            port: 8081,
        }
    });
}
