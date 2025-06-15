
<div class="sidebar bg-indigo-700 text-white w-64 flex-shrink-0 flex flex-col">
    <div class="p-4 flex items-center justify-between border-b border-indigo-600">
        <div class="flex items-center">
            <i class="fas fa-hospital-alt text-2xl mr-3"></i>
            <span class="sidebar-text text-xl font-semibold">MediStock Pro</span>
        </div>
        <button id="sidebarCollapse" class="text-white hover:text-indigo-200 focus:outline-none lg:hidden">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <div class="flex-grow overflow-y-auto custom-scrollbar p-4">
        <nav>
            <div class="mb-6">
                <a href="{{ route('welcome') }}"
                   class="flex items-center py-2 px-3 rounded-lg text-white mb-1
                   {{ request()->routeIs('welcome') ? 'bg-indigo-800' : 'hover:bg-indigo-600' }}">
                   <i class="fas fa-times"></i>
                    <span class="sidebar-text">Cerrar App</span>
                </a>
                <div class="text-xs uppercase text-indigo-300 mb-2 sidebar-text">Principal</div>
                <a href="{{ route('dashboard') }}"
                   class="flex items-center py-2 px-3 rounded-lg text-white mb-1
                   {{ request()->routeIs('dashboard') ? 'bg-indigo-800' : 'hover:bg-indigo-600' }}">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    <span class="sidebar-text">Dashboard</span>
                </a>
                <a href="{{ route('inventario') }}"
                   class="flex items-center py-2 px-3 rounded-lg text-white mb-1
                   {{ request()->routeIs('inventario') ? 'bg-indigo-800' : 'hover:bg-indigo-600' }}">
                    <i class="fas fa-boxes mr-3"></i>
                    <span class="sidebar-text">Inventario</span>
                    <span class="ml-auto bg-indigo-600 text-xs px-2 py-1 rounded-full sidebar-text">{{ $totalProductos }}</span>
                </a>
                <a href="{{ route('alert') }}"
                   class="flex items-center py-2 px-3 rounded-lg text-white mb-1
                   {{ request()->routeIs('alert') ? 'bg-indigo-800' : 'hover:bg-indigo-600' }}">
                    <i class="fas fa-exclamation-triangle mr-3"></i>
                    <span class="sidebar-text">Alertas</span>
                    <span class="ml-auto bg-red-500 text-xs px-2 py-1 rounded-full sidebar-text">{{ $stock }}</span>
                </a>
            </div>
            <div class="mb-6">
                <div class="text-xs uppercase text-indigo-300 mb-2 sidebar-text">Operaciones</div>
                <a href="{{ route('entrada') }}"
                   class="flex items-center py-2 px-3 rounded-lg text-white mb-1
                   {{ request()->routeIs('entrada') ? 'bg-indigo-800' : 'hover:bg-indigo-600' }}">
                    <i class="fas fa-sign-in-alt mr-3"></i>
                    <span class="sidebar-text">Entradas</span>
                </a>
                <a href="{{ route('productos') }}"
                   class="flex items-center py-2 px-3 rounded-lg text-white mb-1
                   {{ request()->routeIs('productos') ? 'bg-indigo-800' : 'hover:bg-indigo-600' }}">
                   <i class="fas fa-tasks mr-3"></i>
                    <span class="sidebar-text">Registro de Productos</span>
                </a>
                <a href="{{ route('salida') }}"
                   class="flex items-center py-2 px-3 rounded-lg text-white mb-1
                   {{ request()->routeIs('salida') ? 'bg-indigo-800' : 'hover:bg-indigo-600' }}">
                    <i class="fas fa-sign-out-alt mr-3"></i>
                    <span class="sidebar-text">Salidas</span>
                </a>
                <a href="{{ route('transferencias') }}"
                   class="flex items-center py-2 px-3 rounded-lg text-white mb-1
                   {{ request()->routeIs('transferencias') ? 'bg-indigo-800' : 'hover:bg-indigo-600' }}">
                    <i class="fas fa-exchange-alt mr-3"></i>
                    <span class="sidebar-text">Transferencias</span>
                </a>
            </div>
            <div class="mb-6">
                <div class="text-xs uppercase text-indigo-300 mb-2 sidebar-text">Configuraciones</div>
                <a href="{{ route('categorias') }}"
                   class="flex items-center py-2 px-3 rounded-lg text-white mb-1
                   {{ request()->routeIs('categorias') ? 'bg-indigo-800' : 'hover:bg-indigo-600' }}">
                    <i class="fas fa-chart-line mr-3"></i>
                    <span class="sidebar-text">Categorias</span>
                </a>
                <a href="{{ route('unidadmedida') }}"
                   class="flex items-center py-2 px-3 rounded-lg text-white mb-1
                   {{ request()->routeIs('unidadmedida') ? 'bg-indigo-800' : 'hover:bg-indigo-600' }}">
                    <i class="fas fa-chart-pie mr-3"></i>
                    <span class="sidebar-text">Unidad de Medida</span>
                </a>
                <a href="{{ route('area') }}"
                   class="flex items-center py-2 px-3 rounded-lg text-white mb-1
                   {{ request()->routeIs('area') ? 'bg-indigo-800' : 'hover:bg-indigo-600' }}">
                   <i class="fas fa-warehouse mr-3"></i>
                    <span class="sidebar-text">Areas</span>
                </a>




                @php
                $host = url('/');
            @endphp
                <div class="bg-white rounded shadow p-6 flex flex-col items-center max-w-xs">
                    <div class="mb-2 text-gray-700 font-semibold text-center">
                        Host del sistema:
                    </div>
                    <div class="mb-4 text-indigo-700 font-mono break-words text-center">
                       <a href="{{ $host }}">{{ $host }}</a>
                    </div>
                    <div>
                      {!! QrCode::size(150)->generate($host) !!}
                    </div>
                    <div class="text-xs text-gray-500 mt-2 text-center">
                        Escanea para acceder desde otro dispositivo
                    </div>
                </div>


            </div>
        </nav>
    </div>
    {{-- <div class="p-4 border-t border-indigo-600">
        <div class="flex items-center">
            <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="User"
                class="w-10 h-10 rounded-full mr-3">
            <div class="sidebar-text">
                <div class="font-medium">Dra. María López</div>
                <div class="text-xs text-indigo-200">Administrador</div>
            </div>
        </div>
    </div> --}}
</div>
