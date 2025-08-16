/* eslint-disable import/no-extraneous-dependencies */
import mix from 'laravel-mix';
import path from 'path';

import tailwindCssPostCss from '@tailwindcss/postcss';

const __dirname = path.resolve();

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
  .css('resources/sass/app.css', 'public/css')
  .copy('resources/img', 'public/images');

mix
  .ts('resources/js/admin.ts', 'public/js')
  .alias({
    '@sass': path.join(__dirname, 'resources/sass'),
    '@scss': path.join(__dirname, 'resources/sass'),
    '@': path.join(__dirname, 'resources/js')
  })
  .sourceMaps(false, 'eval-source-map')
  .vue();
