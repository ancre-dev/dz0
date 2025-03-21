<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>DZ MGMT</title>
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    </head>
    <body>
        <div class="flex-center position-ref full-height" id="app">
            @if ( null !== Auth::user())
            <App :user='@json(Auth::user())' :roles='@json(Auth::user()->getRoles())'></App>
            @endif
        </div>
    </body>
</html>
