@extends('layout.app')

@section('content')

@php

    // Dummy steps karena API belum punya data langkah masak
    $steps = [
        'Siapkan semua bahan terlebih dahulu.',
        'Campurkan bahan utama dan bumbu.',
        'Masak hingga matang dan harum.',
        'Sajikan selagi hangat.'
    ];

@endphp

<div class="max-w-7xl mx-auto px-10 py-16 bg-white overflow-hidden relative">

<div class="absolute top-[28rem] -right-32 w-[500px] h-[500px] bg-[#F5D97B] opacity-40 blur-[140px] rounded-full"></div>

<div class="max-w-6xl mx-auto px-6 lg:px-10 py-12 z-10 relative">
    

    {{-- HERO IMAGE --}}
    <div class="relative overflow-hidden rounded-[32px]">

        <img
            src="/images/nasi-goreng-with-satay 1.png"
            class="w-full h-[300px] object-cover"
        >

        {{-- Overlay --}}
        <div class="absolute inset-0 bg-black/40"></div>

        {{-- Title --}}
        <div class="absolute bottom-10 left-10">

            <h1 class="text-4xl lg:text-6xl font-extrabold text-white leading-tight max-w-3xl">
                {{ $menu['data']['menu']['name'] ?? 'Nama Menu' }}
            </h1>

        </div>

    </div>

    {{-- CATEGORY + DURATION --}}
    <div class="flex flex-wrap items-center gap-10 mt-8">

        {{-- Category --}}
        <div class="flex items-center gap-3">

            <div class="w-12 h-12 rounded-full border-2 border-yellow-500 flex items-center justify-center text-yellow-500 text-xl">
                <img
            src="/images/category.svg"
            class="w-full h-[16px] object-cover"
            > 
            </div>

            <div>

                <p class="text-sm text-gray-400">
                    Kategori
                </p>

                <p class="font-bold text-sm text-gray-800">
                    {{ $menu['data']['menu']['category']['name'] ?? 'Main Course' }}
                </p>

            </div>

        </div>

        {{-- Duration --}}
        <div class="flex items-center gap-3">

            <div class="w-10 h-10 rounded-full border-2 border-yellow-500 flex items-center justify-center text-yellow-500 text-xl">
                <img
            src="/images/duration.svg"
            class="w-full h-[6px] object-cover"
            > 
            </div>

            <div>

                <p class="text-sm text-gray-400">
                    Durasi
                </p>

                <p class="font-bold text-sm text-gray-800">
                    {{ $menu['data']['menu']['cooking_duration'] ?? '60' }} menit
                </p>

            </div>

        </div>

    </div>

    {{-- DESCRIPTION --}}
    <p class="mt-10 text-sm text-gray-600 leading-8">
        {{ $menu['data']['menu']['description'] ?? 'Belum ada deskripsi menu.' }}
    </p>

    {{-- NUTRITION --}}
<div class="mt-8 relative z-10">

    <h2 class="text-3xl font-bold mb-8 text-gray-900">
        Informasi Nutrisi
    </h2>

    {{-- Horizontal --}}
    <div class="flex flex-wrap gap-10 mt-4 relative z-10">

        {{-- Kalori --}}
        <div class="border border-yellow-400 rounded-2xl px-20 py-5 text-center min-w-[280px]">

            <h3 class="text-3xl font-bold text-gray-900">
                450 kcal
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Kalori
            </p>

        </div>

        {{-- Protein --}}
        <div class="border border-yellow-400 rounded-2xl px-20 py-5 text-center min-w-[280px]">

            <h3 class="text-3xl font-bold text-gray-900">
                20g
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Protein
            </p>

        </div>

        {{-- Lemak --}}
        <div class="border border-yellow-400 rounded-2xl px-20 py-5 text-center min-w-[280px]">

            <h3 class="text-3xl font-bold text-gray-900">
                12g
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Lemak
            </p>

        </div>

        {{-- Karbohidrat --}}
        <div class="border border-yellow-400 rounded-2xl px-20 py-5 text-center min-w-[280px]">

            <h3 class="text-3xl font-bold text-gray-900">
                30g
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Karbohidrat
            </p>

        </div>

    </div>

</div>


{{-- INGREDIENTS + STEPS --}}
<div class="flex flex-col lg:flex-row gap-4 mt-20">

    {{-- INGREDIENTS --}}
    <div class="w-full lg:w-1/2">

        <h2 class="text-3xl font-bold mb-8">
            Bahan-bahan
        </h2>

        @if(!empty($menu['data']['menu']['ingredients']))

            <ul class="space-y-4 text-lg text-gray-700 leading-relaxed">

                @foreach($menu['data']['menu']['ingredients'] as $ingredient)

                    <li>
                        • {{ $ingredient['description'] ?? '-' }}
                    </li>

                @endforeach

            </ul>

        @else

            <p class="text-gray-500">
                Belum ada bahan tersedia.
            </p>

        @endif

    </div>

    {{-- STEPS --}}
        <div>

            <h2 class="text-5xl font-bold mb-10">
                Cara Masak
            </h2>

            <div class="space-y-8">

                @foreach($steps as $index => $step)

                    <div class="flex items-start gap-5">

                        {{-- Number --}}
                        <div class="w-10 h-10 rounded-full bg-yellow-500 text-white font-bold flex items-center justify-center flex-shrink-0">
                            {{ $index + 1 }}
                        </div>

                        {{-- Text --}}
                        <p class="text-3xl text-gray-700 leading-relaxed">
                            {{ $step }}
                        </p>

                    </div>

                @endforeach

            </div>

        </div>

</div>

</div>
</div>

@endsection