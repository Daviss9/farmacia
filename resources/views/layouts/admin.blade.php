<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Theme init: aplica la clase 'dark' antes de cargar CSS para evitar flash -->
        <script>
            (function(){
                try {
                    const stored = localStorage.getItem('theme');
                    if(stored === 'dark' || (!stored && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                } catch(e){}
            })();
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        {{-- FontAwesome --}}
        <script src="https://kit.fontawesome.com/22ffb9090b.js" crossorigin="anonymous"></script>

        {{-- SweetAlert --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- WireUI -->
        <wireui:scripts />
        <!-- Scripts - Alpine -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles

        @stack('css')
    </head>
    <body class="font-sans antialiased bg-gray-100 dark:bg-gray-900 transition-colors">
        
    @include('layouts.includes.admin.navegacion')

    

    {{-- shift+alt+flecha abajo --}}
    @include('layouts.includes.admin.sidebar')

    <div class="p-4 sm:ml-64">
        
        <div class="mt-14 flex justify-between items-center">
                
                    {{-- @include('layouts.includes.admin.breadcrumb') --}}
                
                @isset($ubicacion)
                    {{-- slot  breadcrumbs IZQUIERDA--}}
                        {{$ubicacion}}
                @endisset   

                @isset($action)
                    {{-- slot boton nuevo DERECHA --}}
                    <div class="ml-auto">
                        {{$action}}
                    </div>
                @endisset
                
        </div>
        {{-- contenido principal --}}
        {{$slot}}
        {{-- contenido principal --}}
    </div>
    

        @stack('modals')

        @livewireScripts
        <script>
            Livewire.on('swal', function(data){
                Swal.fire(data[0]);
            });
        </script>
        <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
        <script>
            @if(session('swal'))
            Swal.fire(@json(session('swal')));
            @endif
        </script>

        {{-- Theme toggle script --}}
        <script>
        (function(){
          const checkbox = document.getElementById('theme-toggle-checkbox');
          const html = document.documentElement;
          const sun = document.getElementById('theme-icon-sun');
          const moon = document.getElementById('theme-icon-moon');

          function setIcons(theme){
            if(theme === 'dark'){ sun.classList.remove('hidden'); moon.classList.add('hidden'); }
            else { sun.classList.add('hidden'); moon.classList.remove('hidden'); }
          }

          function applyTheme(theme){
            if(theme === 'dark') html.classList.add('dark');
            else html.classList.remove('dark');
            setIcons(theme);
            if(checkbox) checkbox.checked = (theme === 'dark');
          }

          // Inicializar desde localStorage o preferencia del sistema
          try {
            const saved = localStorage.getItem('theme');
            if(saved) applyTheme(saved);
            else applyTheme(window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
          } catch(e){}

          if(checkbox){
            checkbox.addEventListener('change', function(){
              const theme = this.checked ? 'dark' : 'light';
              applyTheme(theme);
              try { localStorage.setItem('theme', theme); } catch(e){}
            });
          }
        })();
        </script>

        {{-- Colocar una porcion de codigo --}}
        @stack('js')
    </body>
</html>
