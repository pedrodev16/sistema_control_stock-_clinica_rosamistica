<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-indigo-100 text-indigo-600 mr-4">
                <i class="fas fa-boxes text-xl"></i>
            </div>
            <div>
                <h3 class="text-gray-500 text-sm font-medium">Productos totales</h3>
                <p class="text-2xl font-bold text-gray-800">{{ $totalProductos }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                <i class="fas fa-sign-in-alt text-xl"></i>
            </div>
            <div>
                <h3 class="text-gray-500 text-sm font-medium">Entradas hoy</h3>
                <p class="text-2xl font-bold text-gray-800">{{ $entradasHoy }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                <i class="fas fa-sign-out-alt text-xl"></i>
            </div>
            <div>
                <h3 class="text-gray-500 text-sm font-medium">Salidas hoy</h3>
                <p class="text-2xl font-bold text-gray-800">{{ $salidasHoy }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                <i class="fas fa-exclamation-triangle text-xl"></i>
            </div>
            <div>
                <h3 class="text-gray-500 text-sm font-medium">Alertas stock</h3>
                <p class="text-2xl font-bold text-gray-800">{{ $alertasStock }}</p>
            </div>
        </div>
    </div>
</div>
