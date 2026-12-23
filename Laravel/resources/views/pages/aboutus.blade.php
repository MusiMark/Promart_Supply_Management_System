@extends('layouts.customer-nonav')

@section('title', 'About Us')

@section('content')
<main class="bg-white text-ink">

    <!-- Brand color bar -->
    <div class="h-1 w-full bg-[linear-gradient(90deg,#C13608,#D24C0E,#DE681B,#FFC000)]"></div>

    <!-- Intro split -->
    <section
        class="mx-auto grid max-w-[1200px] grid-cols-1 items-center gap-10 px-6 py-14 sm:py-16 md:px-10 lg:grid-cols-[1.1fr_0.9fr] lg:gap-16 lg:py-24">
        <div>
            <span
                class="inline-block rounded-full bg-[#C13608]/10 px-4 py-1.5 text-[0.72rem] font-semibold uppercase tracking-[0.16em] text-[#C13608]">
                About ProMart
            </span>

            <h1
                class="mt-5 font-montserrat text-[2.1rem] font-extrabold leading-[1.08] text-[#111111] sm:text-5xl lg:text-[3.1rem]">
                Shopping, made <span class="text-[#C13608]">simple.</span>
            </h1>

            <p class="mt-5 max-w-[470px] text-[1rem] leading-relaxed text-[#666666]">
                ProMart is a marketplace built around one idea: finding what you need should feel
                effortless, fair, and reliable.
            </p>
            <p class="mt-3 max-w-[470px] text-[1rem] leading-relaxed text-[#666666]">
                We connect shoppers with trusted sellers and back every order with clear pricing,
                fast delivery, and real support.
            </p>

            <a href="{{ route('home') }}"
                class="group mt-7 inline-flex items-center gap-2 border-b-2 border-[#FFC000] pb-1 text-[0.95rem] font-semibold text-[#C13608] transition-all duration-300 hover:gap-4 hover:text-[#D24C0E]">
                Browse the collection
                <i
                    class="fas fa-arrow-right text-[0.82rem] transition-transform duration-300 group-hover:translate-x-1"></i>
            </a>
        </div>

        <div>
            <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1000&q=80"
                alt="ProMart team preparing customer orders" loading="lazy"
                class="block h-[250px] w-full rounded-2xl object-cover shadow-[0_18px_45px_rgba(0,0,0,0.12)] sm:h-[320px] lg:h-[430px]">
        </div>
    </section>

    <!-- Three principles -->
    <section class="mx-auto grid max-w-[1100px] grid-cols-1 gap-8 px-6 pb-14 sm:grid-cols-3 md:px-10 md:pb-20">
        <div class="border-t-2 border-line pt-5 transition-colors duration-300 hover:border-[#FFC000]">
            <span
                class="mb-2 block font-montserrat text-[0.8rem] font-extrabold tracking-[0.1em] text-accent3">01</span>
            <h3 class="mb-1.5 text-[1.1rem] font-semibold text-ink">Curated quality</h3>
            <p class="text-[0.92rem] leading-relaxed text-muted">
                Every seller and product is checked before it reaches the storefront.
            </p>
        </div>

        <div class="border-t-2 border-line pt-5 transition-colors duration-300 hover:border-primary">
            <span
                class="mb-2 block font-montserrat text-[0.8rem] font-extrabold tracking-[0.1em] text-accent2">02</span>
            <h3 class="mb-1.5 text-[1.1rem] font-semibold text-ink">Fair pricing</h3>
            <p class="text-[0.92rem] leading-relaxed text-muted">
                Transparent prices with no hidden fees at checkout.
            </p>
        </div>

        <div class="border-t-2 border-line pt-5 transition-colors duration-300 hover:border-primary">
            <span
                class="mb-2 block font-montserrat text-[0.8rem] font-extrabold tracking-[0.1em] text-accent1">03</span>
            <h3 class="mb-1.5 text-[1.1rem] font-semibold text-ink">Real support</h3>
            <p class="text-[0.92rem] leading-relaxed text-muted">
                Help from actual people, whenever you need it.
            </p>
        </div>
    </section>

    <!-- Closing strip -->
    <section class="mx-auto mb-16 max-w-[1100px] px-6 md:px-10">
        <div
            class="flex flex-col items-start justify-between gap-6 rounded-[18px] border border-line bg-soft p-7 md:flex-row md:items-center md:p-9">
            <div>
                <h2 class="font-montserrat text-[1.5rem] font-bold leading-tight text-ink sm:text-[1.6rem]">
                    Ready to explore?
                </h2>
                <p class="mt-1 text-[0.93rem] text-muted">
                    Thousands of products from trusted sellers, all in one place.
                </p>
            </div>

            <div class="flex w-full flex-col gap-3 md:w-auto md:flex-row">
                <a href="{{ route('home') }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-accent1 px-6 py-3 text-[0.93rem] font-semibold text-white shadow-[0_4px_15px_rgba(193,54,8,0.3)] transition-all duration-300 hover:-translate-y-0.5 hover:bg-accent2 md:w-auto">
                    Start Shopping
                    <i class="fas fa-arrow-right text-[0.85rem]"></i>
                </a>

                <a href="{{ route('contactus') }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-line bg-white px-6 py-3 text-[0.93rem] font-semibold text-ink transition-all duration-300 hover:-translate-y-0.5 hover:border-primary hover:bg-primary md:w-auto">
                    Contact Us
                </a>
            </div>
        </div>
    </section>
</main>
@endsection