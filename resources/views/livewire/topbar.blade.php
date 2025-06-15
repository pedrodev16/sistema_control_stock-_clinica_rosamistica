<header class="bg-white border-b border-gray-200 py-4 px-6 flex items-center w-full justify-between">
    <div class="flex items-center">
        <button id="sidebarToggle" class="text-gray-500 hover:text-gray-700 mr-4 ">
        <i class="fas fa-bars"></i>
        </button>
        <h1 class="text-2xl font-bold text-gray-800">Control de Insumos Médicos</h1>
    </div>






    <div class="flex items-center space-x-4">
        <div class="relative">
            <button wire:click="showStockAlerts" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                <i class="fas fa-bell"></i>
                <span
                    class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">{{ $stock }}</span>
            </button>
        </div>
        {{-- <div class="relative">
            <button class="text-gray-500 hover:text-gray-700 focus:outline-none">
                <i class="fas fa-envelope"></i>
                <span
                    class="absolute -top-1 -right-1 bg-blue-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">{{}}</span>
            </button>
        </div> --}}
    </div>
</header>
