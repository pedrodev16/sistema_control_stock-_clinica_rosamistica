
@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <div class="flex flex-col md:flex-row gap-8">
        <div class="md:w-1/2">
            @livewire('producto-form')
        </div>
        <div class="">
            @livewire('productos-table')
        </div>
    </div>
</div>
@endsection
