@extends('layout.app')

@section('content')

<div class="relative bg-white overflow-hidden">

    <!-- 🔶 BLUR BACKGROUND -->
    <div class="absolute top-48 -left-24 w-[500px] h-[500px] bg-[#E8B431] opacity-30 blur-[140px] rounded-full"></div>
    <!-- RIGHT BLUR -->
<div class="absolute top-[28rem] -right-32 w-[500px] h-[500px] bg-[#F5D97B] opacity-40 blur-[140px] rounded-full"></div>

    <div class="max-w-7xl mx-auto px-10 py-24 flex items-center justify-between relative z-10">

        <!-- LEFT -->
        <div class="max-w-xl">
            <h1 class="text-gray-900 leading-[0.95]">

    <!-- BARIS 1 -->
    <div class="flex items-center gap-3">

        <span class="text-[84px] font-semibold">
            Where
        </span>

        <!-- QUALITY -->
        <div class="relative inline-block">

            <span class="text-[84px] font-bold text-[#E8B431]">
                Quality
            </span>

            <!-- SPARK -->
            <img 
                src="/images/stars.png"
                class="absolute -top-4 -right-10 w-12"
                alt="spark"
            >

        </div>

    </div>

    <!-- BARIS 2 -->
    <div class="text-[64px]">
        <span class="font-medium">
            Meets
        </span>

        <span class="font-extrabold">
            Flavor.
        </span>
    </div>

</h1>

            <p class="mt-6 text-gray-500 text-lg">
                Temukan berbagai resep terbaik untuk masakan sehari-hari.
            </p>

            <!-- BUTTON -->
            <button class="mt-8 bg-[#0F172A] hover:bg-black text-white px-6 py-3 rounded-lg shadow-md transition">
                Eksplor Sekarang
            </button>

            <!-- USERS -->
            <div class="flex items-center mt-8 gap-4">
                <div class="flex -space-x-3">
                    <img src="/images/people1.png" class="w-10 h-10 rounded-full object-cover border-white">
                    <img src="/images/people2.png" class="w-10 h-10 rounded-full object-cover border-white">
                    <img src="/images/people3.png" class="w-10 h-10 rounded-full object-cover border-white">
                </div>
                <span class="text-gray-700 text-sm">1.000+ Pengguna</span>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="relative w-[650px] -mr-48">
            <img src="/images/hero-image.png" class="w-full" alt="food">
        </div>

    </div>

    <!-- CATEGORY SECTION -->
<div class="max-w-6xl mx-auto px-6 py-16">

    <!-- TITLE -->
    <div class="text-center mb-12">
        <h2 class="text-4xl font-extrabold tracking-tight">
    Eksplor berdasarkan

    <span class="text-yellow-500 relative inline-block">

        Kategori

        <!-- UNDERLINE PNG -->
        <img
            src="/images/line-doodle.png"
            alt="underline"
            class="absolute -bottom-2 left-1/2 -translate-x-1/2 w-40"
        >

    </span>
</h2>
    </div>

    <!-- CATEGORY LIST -->
<div class="flex items-start justify-center gap-24 flex-wrap overflow-hidden">

    @foreach($categories['data']['categories'] as $item)

        <div class="flex flex-col items-center group cursor-pointer">

            <div class="w-32 h-32 rounded-full overflow-hidden shadow-lg transition duration-300 group-hover:scale-105">

                <img
                    src="/images/{{ $item['image'] }}"
                    alt="{{ $item['name'] }}"
                    class="w-full h-full object-cover"
                >

            </div>

            <p class="mt-5 text-2xl font-semibold text-black">
                {{ $item['name'] }}
            </p>

        </div>

    @endforeach

</div>

</div>


<!-- CTA SECTION -->
<div class="max-w-7xl mx-auto px-8 py-24">

    <div class="relative rounded-[40px] overflow-hidden px-20 py-16">

        <!-- CONTENT -->
        <div class="flex items-center justify-between gap-16">

            <!-- LEFT -->
            <div class="max-w-2xl">

                <h2 class="text-[32px] leading-tight font-semibold text-black tracking-[-1.5px]">
                    Dapatkan menu menarik setiap hari
                </h2>

                <p class="text-gray-600 text-[20px] leading-relaxed mt-6 max-w-xl">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                    sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                    Ut enim ad minim veniam.
                </p>

                <!-- INPUT -->
                <div class="mt-10 flex items-center gap-4">

                    <!-- INPUT WRAPPER -->
                    <div class="flex items-center bg-white border border-gray-200 rounded-2xl px-5 h-[68px] w-[420px]">

                        <!-- ICON -->
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5 text-gray-400"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M16 12H8m8 0l-8 0m8 0l-8 0m13 5H5a2 2 0 01-2-2V7a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2z"
                            />
                        </svg>

                        <input 
                            type="email"
                            placeholder="you@email.com"
                            class="w-full bg-transparent outline-none px-4 text-[18px] text-gray-700 placeholder:text-gray-400"
                        >

                    </div>

                    <!-- BUTTON -->
                    <button class="h-[68px] px-10 bg-[#0F172A] hover:bg-black transition duration-300 text-white rounded-2xl text-[18px] font-medium">
                        Langganan
                    </button>

                </div>

            </div>

            <!-- RIGHT -->
<div class="relative flex justify-center items-end w-[450px] h-[600px] overflow-hidden rounded-t-full rounded-b-full">

    <!-- YELLOW BACKGROUND -->
    <div class="absolute inset-0 bg-[#E8B431]"></div>

    <!-- WHITE BLUR -->
    <div class="absolute bottom-10 w-[280px] h-[280px] bg-white/60 blur-[120px] rounded-full"></div>

    <!-- IMAGE -->
    <img
        src="/images/chef.png"
        alt="chef"
        class="relative z-10 w-[320px] object-contain translate-y-6"
    >

</div>

        </div>

    </div>

</div>

</div>


@endsection