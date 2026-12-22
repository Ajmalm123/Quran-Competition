<!DOCTYPE html>
<html lang="ml" translate="no">
  <head>
    <meta charset="UTF-8" />
    <meta name="google" content="notranslate" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="csrf-token" content="{{ $csrfToken }}" />
    <title>Thibyan Sibaq</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/quiz/favicon.png') }}" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/quiz/logo_icon.svg') }}" />
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" />
    <link
      rel="stylesheet"
      href="{{ asset('thibyan-assets/thibyan.css') }}?v={{ file_exists(public_path('thibyan-assets/thibyan.css')) ? filemtime(public_path('thibyan-assets/thibyan.css')) : time() }}"
    />
    <script>
      window.INITIAL_DATA = @json($initialData);
    </script>
  </head>
  <body>
    <div id="root"></div>
    <script
      type="module"
      src="{{ asset('thibyan-assets/thibyan.js') }}?v={{ file_exists(public_path('thibyan-assets/thibyan.js')) ? filemtime(public_path('thibyan-assets/thibyan.js')) : time() }}"
    ></script>
  </body>
</html>
