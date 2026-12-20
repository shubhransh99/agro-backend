<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }}</title>
    <style>
        html,
        body,
        #swagger-ui {
            min-height: 100%;
            margin: 0;
        }

        body {
            background: #fafafa;
        }

        .swagger-ui .topbar {
            display: none;
        }
    </style>
</head>
<body>
    <div id="swagger-ui" data-spec-url="{{ route('docs.openapi') }}"></div>
    @vite('resources/js/swagger.js')
</body>
</html>
