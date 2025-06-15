<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Control de Stock - Insumos Médicos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">



  @livewireStyles
    <!-- Aquí puedes poner tus estilos extra -->
    @vite('resources/css/app.css')
    <style>
        .sidebar {
            transition: all 0.3s ease;
        }
        .closed {
            margin-left: 63px;


        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar.collapsed .sidebar-text {
            display: none;
        }

        .main-content {
            transition: all 0.3s ease;
        }





        .stock-low {
            border-left: 4px solid #f59e0b;
        }

        .stock-critical {
            border-left: 4px solid #ef4444;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 3px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #a0aec0;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: absolute;
                z-index: 100;
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-toggle {
                display: block !important;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        @livewire('sidebar')
        <div id="mainContent" class="main-content flex-1 flex flex-col overflow-hidden ">
            @livewire('topbar')
            <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
                @yield('content')

            </main>
        </div>
    </div>
    @vite('resources/js/app.js')
    @livewireScripts

    <!-- Aquí puedes poner tus scripts JS extra -->
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function () {
            document.querySelector('.sidebar').classList.toggle('open');
            document.querySelector('.main-content').classList.remove('closed');
        });

        // Collapse sidebar on desktop
        var estado=true
        document.getElementById('sidebarCollapse').addEventListener('click', function () {
            document.querySelector('.sidebar').classList.toggle('collapsed');

            // Adjust main content margin based on sidebar state
            console.log(document.querySelector('.sidebar').classList.contains('open') );

            document.querySelector('.main-content').classList.add('closed');

        });


        // Responsive sidebar
        function handleResize() {
    if (window.innerWidth >= 768) {
        // Lógica solo para desktop
        sidebar.classList.add('open');
        sidebar.classList.remove('collapsed', 'closed');
    }
    // En móvil, no abras/cierres la sidebar automáticamente
}

        // Initialize
        window.addEventListener('resize', handleResize);
        handleResize();
    </script>
</html>
