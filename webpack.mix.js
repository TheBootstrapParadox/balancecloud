/* eslint-disable import/no-extraneous-dependencies */
const mix = require('laravel-mix');
const path = require('path');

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

mix
  .js(
    ['resources/js/app.js', 'node_modules/bootstrap/dist/js/bootstrap.js'],
    'public/js'
  )
  .sass('resources/sass/app.scss', 'public/css')
  .copy('resources/img', 'public/images');
mix
  .js('resources/js/admin.js', 'public/js')
  .alias({
    '@sass': path.join(__dirname, 'resources/sass'),
    '@scss': path.join(__dirname, 'resources/sass'),
    '@': path.join(__dirname, 'resources/js')
  })
  .sourceMaps(false, 'eval-source-map')
  .vue();
