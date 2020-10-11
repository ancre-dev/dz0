<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            
            <title>DZ MGMT Secured</title>
        </link>

    </head>
    <body>
        <div class="flex-center position-ref full-height" id="app">
            <App></App>
        </div>
        <script src="{{ mix('js/app.js') }}" ></script>
    </body>
</html>
