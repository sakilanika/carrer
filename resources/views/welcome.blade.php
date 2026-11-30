<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @include('partials.seo', ['seo' => \App\Support\Seo::for($content)])

        <script>window.__SITE__ = @json($content);</script>
        <link rel="icon" href="/favicon.ico" sizes="48x48">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="manifest" href="/site.webmanifest">
        <meta name="theme-color" content="#17a86e">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div id="app"></div>
        <noscript>
            <h1>{{ $content['general']['brand']['name'] ?? '' }}, {{ $content['general']['brand']['role'] ?? '' }}</h1>
            <p>{{ $content['seo']['description'] ?? '' }}</p>
        </noscript>
    </body>
</html>
