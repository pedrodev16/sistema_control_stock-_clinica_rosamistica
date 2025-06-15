@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">

    <div class="flex flex-col md:flex-row gap-8">
        <div class="md:w-1/2">
            @livewire('entrada-form', ['id_reponer' => $producto_id ? $producto_id : null])
        </div>
        <div class="md:w-1/2">
            @livewire('entradas-table')
        </div>
    </div>
</div>
@endsection
