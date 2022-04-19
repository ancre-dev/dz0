<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            
            <title>app DZ MGMT</title>
        </link>

    </head>
    <body>
        <div class="flex-center position-ref full-height" id="app">
            
            
            @if ( null !== Auth::user())

            <App :user='@json(Auth::user())' :roles='@json(Auth::user()->getRoles())'></App>
            @endif
        </div>
        <script src="{{ mix('js/app.js') }}" ></script>
    </body>
</html>
