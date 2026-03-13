<?php
<x-layouts.layout>

    <div class="flex justify-center items-center min-h-full bg-gray-200">

        <form method="POST" action="{{ route('teachers.store') }}" class="bg-white p-4 rounded-2xl">
@csrf


<div>
    <x-input-label for="name" :value="__('Name')" />
    <x-text-input
        id="name"
        class="block mt-1 w-full"
        type="text"
        name="name"
        value="{{old('name')}}"
        required
    />
</div>


<div class="mt-4">
    <x-input-label for="name" :value="__('Year')" />
    <x-text-input
        id="year"
        class="block mt-1 w-full"
        type="text"
        name="year"
        value="{{old('year')}}"
        required
    />
</div>


<div class="mt-4">
    <x-input-label for="department" :value="__('Dni')" />
    <select name="dni" >
        @foreach(config("dni") as $dni)
            <option value="{{$dni}}">{{$dni}}</option>
        @endforeach
    </select>

    @error("department")
    <div class="text-xm text-red-200"> {{$message}}</div>
    @enderror
</div>


<div class="mt-4">
    <x-input-label for="email" :value="__('Email')" />
    <x-text-input
        id="email"
        class="block mt-1 w-full"
        type="text"
        name="email"
    />
</div>

<div class="flex justify-end mt-6">
    <x-primary-button>
        {{ __('Create Student') }}
    </x-primary-button>
</div>

</form>

</div>

</x-layouts.layout>
