@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Dashboard</h2>
    @livewire('dashboard2')

    @livewire('dashboard')

@livewire('alertas-stock')
</div>
@endsection
