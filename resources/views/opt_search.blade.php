{{-- <x-alert message="hello, this is a resuable alert!" color="pink" />
<x-alert message="repeating block" color="blue" /> --}}
@extends('layout.web')

@section('content')
    <x-alert type="danger"> Something wrong</x-alert>
    <x-alert type="success"> Something successful</x-alert>


    {{-- <x-card>
    <p>Name: John</p>
    <p>Email: john@gmail.com</p>
</x-card>

<x-card title="Employee">

    <p>Name: sita</p>
    <p>Email: sita@gmail.com</p>
</x-card> --}}

    {{-- <x-card>
    <x-slot name="header">
        User INfo
    </x-slot>

    <p>Name: hira</p>
    <p>Email: sita@gmail.com</p>

    <x-slot name="footer">
        status: active
    </x-slot>
</x-card> --}}

    <x-card class="btn-lg" id="saveBtn">Save</x-card>
@endsection
