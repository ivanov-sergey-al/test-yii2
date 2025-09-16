const mix = require('laravel-mix');

mix.js('frontend/resources/js/app.js', 'frontend/web/js/app.js').vue().disableNotifications();