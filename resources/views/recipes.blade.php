@extends('layout.app')

@section('content')

<div class="max-w-7xl mx-auto px-10 py-16 bg-white overflow-hidden relative">
    <!-- RIGHT BLUR -->
<div class="absolute top-[28rem] -right-32 w-[500px] h-[500px] bg-[#F5D97B] opacity-40 blur-[140px] rounded-full"></div>

    <!-- HERO -->
    <div class="relative z-10 overflow-hidden rounded-[32px] h-[300px]">

    <img
        src="/images/pexels-undo-kim-2153633398-34683317 1.png"
        class="w-full h-full object-cover object-center"
        style="object-position:center 35%;"
        alt="banner"
    >

    <div class="absolute inset-0 bg-black/35"></div>

    <div class="absolute left-16 top-1/2 -translate-y-1/2 text-white">

        <p class="text-yellow-400 text-lg mb-3">
            Sedang Trending
        </p>

        <h1 class="text-4xl font-semibold leading-tight max-w-2xl">
            Nasi Goreng Udang Mentega
        </h1>

    </div>

</div>

    <!-- CATEGORY BUTTONS -->
<div class="flex items-center gap-6 overflow-x-auto py-12 scrollbar-hide relative z-10">

    <!-- SEMUA -->
    <a
        href="/recipes"
        class="{{ !$categoryId ? 'bg-yellow-500 text-white' : 'bg-[#0B132B] text-white' }}
        px-12 py-5 rounded-2xl font-medium whitespace-nowrap flex-shrink-0 transition duration-300"
    >
        Semua
    </a>

    @foreach($categories['data']['categories'] as $category)

        <a
            href="/recipes?category_id={{ $category['id'] }}"
            class="{{ $categoryId == $category['id'] ? 'bg-yellow-500 text-white' : 'bg-[#0B132B] text-white hover:bg-[#111C44]' }}
            px-12 py-5 rounded-2xl font-medium whitespace-nowrap flex-shrink-0 transition duration-300"
        >
            {{ $category['name'] }}
        </a>

    @endforeach

</div>

    <!-- MENU GRID -->
<div class="grid grid-cols-3 gap-8 relative z-10">

    @foreach($menus['data']['menus'] as $item)

        <a
            href="/recipes/{{ $item['slug'] }}"
            class="block group"
        >

            <div class="bg-white rounded-3xl shadow-lg overflow-hidden transition duration-300 hover:-translate-y-2 hover:shadow-2xl">

                <img
                    src="/images/nasi-goreng-with-satay 1.png"
                    alt="{{ $item['name'] }}"
                    class="w-full h-56 object-cover"
                >

                <div class="p-5">

                    <div class="flex items-center justify-between">

                        <span class="text-xs bg-blue-500 text-white px-2 py-1 rounded">
                            {{ $item['category']['name'] }}
                        </span>

                        <span class="text-sm text-gray-400">
                            ⏱ {{ $item['cooking_duration'] }} m
                        </span>

                    </div>

                    <h3 class="mt-4 text-lg font-semibold leading-snug group-hover:text-yellow-500 transition duration-300">

                        {{ $item['name'] }}

                    </h3>

                </div>

            </div>

        </a>

    @endforeach

</div>

    <!-- PAGINATION -->
<div class="flex items-center justify-center gap-4 mt-16">

    <!-- PREVIOUS -->
    @if($page > 1)
        <a
            href="/recipes?page={{ $page - 1 }}{{ $categoryId ? '&category_id=' . $categoryId : '' }}"
            class="text-gray-500 hover:text-black"
        >
            « Previous
        </a>
    @endif

    <!-- PAGE NUMBERS -->
    @for($i = 1; $i <= 5; $i++)

        <a
            href="/recipes?page={{ $i }}{{ $categoryId ? '&category_id=' . $categoryId : '' }}"
            class="{{ $page == $i
                ? 'bg-gray-200 text-black'
                : 'text-gray-500 hover:text-black' }}
            w-10 h-10 rounded-full flex items-center justify-center transition"
        >
            {{ $i }}
        </a>

    @endfor

    <!-- NEXT -->
    <a
        href="/recipes?page={{ $page + 1 }}{{ $categoryId ? '&category_id=' . $categoryId : '' }}"
        class="text-gray-500 hover:text-black"
    >
        Next »
    </a>

</div>

</div>

@endsection