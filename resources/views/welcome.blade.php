<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base target="_self">
    <title>Clínica Salud Integral</title>
    <link rel="stylesheet" href="{{asset('all.min.css')}}">
    @vite('resources/css/app.css')



    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
        .btn-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -10px rgba(34, 197, 94, 0.3);
        }
        .btn-hover {
            transition: all 0.3s ease;
        }
        .medical-bg {
            background-image: radial-gradient(circle at 10% 20%, rgba(220, 252, 231, 0.1) 0%, rgba(220, 252, 231, 0.05) 90%);
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 min-h-screen flex flex-col medical-bg">
    <header class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-center">
            <div class="flex items-center bg-white dark:bg-gray-800 rounded-full p-3 shadow-lg">
                <i class="fas fa-heartbeat text-3xl text-primary-600 dark:text-primary-400 mr-3"></i>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white">Clínica Rosa Mistica</h1>
            </div>
        </div>
    </header>

    <main class="flex-grow flex flex-col items-center justify-center px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md space-y-8 fade-in">
            <h2 class="text-center text-2xl font-bold text-gray-800 dark:text-white">Sistema de Gestión Clínica</h2>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button id="stockBtn" class="btn-hover flex-1 bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 flex flex-col items-center border border-gray-200 dark:border-gray-700 hover:border-primary-500 dark:hover:border-primary-400">
                    <i class="fas fa-pills text-4xl text-primary-600 dark:text-primary-400 mb-3"></i>
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Inventario Médico</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1 text-center">Control de medicamentos y suministros</p>
                </button>

                <button id="budgetBtn" class="btn-hover flex-1 bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 flex flex-col items-center border border-gray-200 dark:border-gray-700 hover:border-primary-500 dark:hover:border-primary-400">
                    <i class="fas fa-file-invoice-dollar text-4xl text-primary-600 dark:text-primary-400 mb-3"></i>
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Gestión Financiera</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1 text-center">Presupuestos y control de gastos</p>
                </button>
            </div>
        </div>
    </main>

    {{-- <section class="py-12 px-4 sm:px-6 lg:px-8 bg-white dark:bg-gray-800 shadow-inner">
        <div class="max-w-4xl mx-auto fade-in" style="animation-delay: 0.3s;">
            <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-white mb-8">Nuestros Servicios</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow">
                    <i class="fas fa-user-md text-2xl text-primary-600 dark:text-primary-400 mb-3"></i>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Atención Especializada</h3>
                    <p class="text-gray-600 dark:text-gray-300">Profesionales de la salud altamente capacitados en diversas especialidades.</p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow">
                    <i class="fas fa-calendar-check text-2xl text-primary-600 dark:text-primary-400 mb-3"></i>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Citas en Línea</h3>
                    <p class="text-gray-600 dark:text-gray-300">Agenda tus consultas médicas de manera rápida y sencilla.</p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow">
                    <i class="fas fa-flask text-2xl text-primary-600 dark:text-primary-400 mb-3"></i>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Laboratorio Clínico</h3>
                    <p class="text-gray-600 dark:text-gray-300">Análisis clínicos con tecnología de última generación.</p>
                </div>
            </div>
        </div>
    </section> --}}

    <footer class="py-6 px-4 sm:px-6 lg:px-8 bg-gray-100 dark:bg-gray-800/50">
        <div class="max-w-4xl mx-auto text-center text-gray-600 dark:text-gray-300 text-sm">
            <p>© 2023 Clínica Rosa Mistica. Todos los derechos reservados.</p>
            {{-- <p class="mt-2">Urgencias: 24/7 | Tel: +123 456 7890</p> --}}
            <div class="flex justify-center space-x-4 mt-4">
                <a href="#" class="text-primary-600 dark:text-primary-400 hover:text-primary-800 dark:hover:text-primary-300"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-primary-600 dark:text-primary-400 hover:text-primary-800 dark:hover:text-primary-300"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-primary-600 dark:text-primary-400 hover:text-primary-800 dark:hover:text-primary-300"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Manejo de navegación
            document.getElementById('stockBtn').addEventListener('click', function(e) {
                e.preventDefault();
                alert('Accediendo al sistema de Inventario Médico');
             window.location.href = "{{ route('dashboard') }}";
            });

            document.getElementById('budgetBtn').addEventListener('click', function(e) {
                e.preventDefault();
                alert('Accediendo al sistema de Gestión de Presupuestos');
                // window.location.href = 'finanzas.html';
            });

            // Prevenir comportamiento por defecto en enlaces
            document.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    if(this.href) {
                        window.location.href = this.href;
                    }
                });
            });
        });
    </script>
</body>
</html>
