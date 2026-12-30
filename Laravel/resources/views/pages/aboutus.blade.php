@extends('layouts.customer-nonav')

@section('title', 'About Us')

@section('content')
<main class="text-ink">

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
            <div aria-hidden="true"
                class="relative grid place-items-center w-full
                        lg:aspect-[3/4] aspect-[16/10]
                        lg:min-h-[280px] min-h-[220px]
                        rounded-[24px] max-sm:rounded-[20px]
                        border border-[#E5E7EB] overflow-hidden
                        bg-[radial-gradient(ellipse_80%_70%_at_15%_10%,rgba(255,192,0,0.2),transparent_65%),radial-gradient(ellipse_70%_70%_at_100%_100%,rgba(193,54,8,0.14),transparent_65%),linear-gradient(160deg,#FFFEFA_0%,#FFF9EC_55%,#FFF4F1_100%)]
                        shadow-[0_30px_60px_-35px_rgba(17,24,39,0.28),inset_0_1px_0_rgba(255,255,255,0.6)]">

                <!-- Grid overlay -->
                <div class="absolute inset-0
                            bg-[linear-gradient(to_right,rgba(17,24,39,0.05)_1px,transparent_1px),linear-gradient(to_bottom,rgba(17,24,39,0.05)_1px,transparent_1px)]
                            bg-[length:40px_40px]
                            [mask-image:radial-gradient(ellipse_at_center,transparent_30%,#000_90%)]
                            [-webkit-mask-image:radial-gradient(ellipse_at_center,transparent_30%,#000_90%)]"></div>

                <!-- Logo watermarks -->
                <img src="{{ asset('favicon.svg') }}" alt="" draggable="false"
                    class="absolute w-[62%] h-auto -top-[6%] -left-[12%] -rotate-[10deg]
                            opacity-[0.14] saturate-[0.95] pointer-events-none select-none
                            max-sm:w-[80%] max-sm:-top-[10%] max-sm:-left-[20%]">
                <img src="{{ asset('storage/logo/logo.svg') }}" alt="" draggable="false"
                    class="absolute w-[26%] h-auto bottom-[4%] right-[6%] rotate-[10deg]
                            opacity-[0.161] saturate-[0.95] pointer-events-none select-none
                            max-sm:w-[34%]">

                <!-- Icon tile 1: bag -->
                <span class="absolute max-sm:hidden top-[10%] left-[8%] -rotate-[8deg]
                            w-[60px] h-[60px] grid place-items-center rounded-2xl border
                            bg-white border-[#E5E7EB]
                            text-[#C13608] shadow-[0_12px_24px_-14px_rgba(17,24,39,0.35)]
                            transition-transform duration-200 hover:-translate-y-[3px]">
                    <svg class="w-[46%] h-[46%] fill-none stroke-current [stroke-width:1.6] [stroke-linecap:round] [stroke-linejoin:round]" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </span>

                <!-- Icon tile 2: tag -->
                <span class="absolute max-sm:hidden top-[14%] right-[9%] rotate-[9deg]
                            w-[60px] h-[60px] grid place-items-center rounded-2xl border
                            bg-white border-[#E5E7EB]
                            text-[#D24C0E] shadow-[0_12px_24px_-14px_rgba(17,24,39,0.35)]
                            transition-transform duration-200 hover:-translate-y-[3px]">
                    <svg class="w-[46%] h-[46%] fill-none stroke-current [stroke-width:1.6] [stroke-linecap:round] [stroke-linejoin:round]" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.2"/></svg>
                </span>

                <!-- Icon tile 3: box -->
                <span class="absolute max-sm:hidden bottom-[12%] left-[11%] rotate-[7deg]
                            w-[60px] h-[60px] grid place-items-center rounded-2xl border
                            bg-white border-[#E5E7EB]
                            text-[#DE681B] shadow-[0_12px_24px_-14px_rgba(17,24,39,0.35)]
                            transition-transform duration-200 hover:-translate-y-[3px]">
                    <svg class="w-[46%] h-[46%] fill-none stroke-current [stroke-width:1.6] [stroke-linecap:round] [stroke-linejoin:round]" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.27 6.96 12 12.01l8.73-5.05"/><path d="M12 22.08V12"/></svg>
                </span>

                <!-- Icon tile 4: cart -->
                <span class="absolute max-sm:hidden bottom-[9%] right-[11%] -rotate-[7deg]
                            w-[60px] h-[60px] grid place-items-center rounded-2xl border
                            bg-white border-[#E5E7EB]
                            text-[#C13608] shadow-[0_12px_24px_-14px_rgba(17,24,39,0.35)]
                            transition-transform duration-200 hover:-translate-y-[3px]">
                    <svg class="w-[46%] h-[46%] fill-none stroke-current [stroke-width:1.6] [stroke-linecap:round] [stroke-linejoin:round]" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </span>

                <!-- Centerpiece layer: full-size so the centerpiece is truly centered -->
                <div class="absolute inset-0 z-[2] grid place-items-center">
                    <div class="relative w-[min(300px,84%)] max-sm:w-[94%]
                                rotate-0 scale-[1.17] max-sm:scale-[0.994]
                                transition-transform duration-200 hover:-translate-y-[3px] hover:rotate-0
                                before:content-[''] before:absolute before:-inset-[18px] before:-z-10
                                before:rounded-[36px] before:blur-[10px]
                                before:bg-[radial-gradient(ellipse_at_center,rgba(255,192,0,0.35),transparent_70%)]
                            ">
                <div class="flex flex-col items-start w-full">
                    <span class="inline-flex items-center gap-[6px] mb-[6px] px-[11px] py-1 rounded-full bg-[rgba(255,192,0,0.16)] border border-[rgba(255,192,0,0.45)] text-[0.58rem] font-semibold tracking-[0.16em] uppercase text-[#C13608]"><svg class="w-[11px] h-[11px] fill-none stroke-current [stroke-width:2] [stroke-linecap:round] [stroke-linejoin:round]" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 22V4"/><path d="M4 4c3-2 6 2 9 0s5-1 7 0v9c-2-1-4-2-7 0s-6-2-9 0"/></svg>Our journey</span>
                    <div class="w-full">
                        <div class="relative flex items-center gap-[10px] pl-[34px] py-[6px] max-sm:py-[4px]">
                            <span class="absolute left-[11px] top-1/2 bottom-0 w-0 border-l-2 border-dashed border-[rgba(193,54,8,0.32)]"></span>
                            <span class="absolute left-[5.5px] top-1/2 -translate-y-1/2 w-[13px] h-[13px] rounded-full bg-[#FFC000] border-[2.5px] border-[#C13608] shadow-[0_0_0_4px_rgba(255,192,0,0.18)]"></span>
                            <span class="flex-none px-[10px] py-1 rounded-lg border bg-white border-[#E5E7EB] text-[#111827] [font-family:'Montserrat',sans-serif] font-extrabold text-[0.76rem] tracking-[-0.01em] shadow-[0_10px_18px_-12px_rgba(17,24,39,0.35)]">2019</span>
                            <span class="text-[0.7rem] leading-[1.4] font-light text-[#6B7280]">First storefront opens</span>
                        </div>
                        <div class="relative flex items-center gap-[10px] pl-[34px] py-[6px] max-sm:py-[4px]">
                            <span class="absolute left-[11px] top-0 h-1/2 w-0 border-l-2 border-dashed border-[rgba(193,54,8,0.32)]"></span>
                            <span class="absolute left-[11px] top-1/2 bottom-0 w-0 border-l-2 border-dashed border-[rgba(193,54,8,0.32)]"></span>
                            <span class="absolute left-[5.5px] top-1/2 -translate-y-1/2 w-[13px] h-[13px] rounded-full bg-[#FFC000] border-[2.5px] border-[#C13608] shadow-[0_0_0_4px_rgba(255,192,0,0.18)]"></span>
                            <span class="flex-none px-[10px] py-1 rounded-lg border bg-white border-[#E5E7EB] text-[#111827] [font-family:'Montserrat',sans-serif] font-extrabold text-[0.76rem] tracking-[-0.01em] shadow-[0_10px_18px_-12px_rgba(17,24,39,0.35)]">2021</span>
                            <span class="text-[0.7rem] leading-[1.4] font-light text-[#6B7280]">10,000 products listed</span>
                        </div>
                        <div class="relative flex items-center gap-[10px] pl-[34px] py-[6px] max-sm:py-[4px]">
                            <span class="absolute left-[11px] top-0 h-1/2 w-0 border-l-2 border-dashed border-[rgba(193,54,8,0.32)]"></span>
                            <span class="absolute left-[11px] top-1/2 bottom-0 w-0 border-l-2 border-dashed border-[rgba(193,54,8,0.32)]"></span>
                            <span class="absolute left-[5.5px] top-1/2 -translate-y-1/2 w-[13px] h-[13px] rounded-full bg-[#FFC000] border-[2.5px] border-[#C13608] shadow-[0_0_0_4px_rgba(255,192,0,0.18)]"></span>
                            <span class="flex-none px-[10px] py-1 rounded-lg border bg-white border-[#E5E7EB] text-[#111827] [font-family:'Montserrat',sans-serif] font-extrabold text-[0.76rem] tracking-[-0.01em] shadow-[0_10px_18px_-12px_rgba(17,24,39,0.35)]">2024</span>
                            <span class="text-[0.7rem] leading-[1.4] font-light text-[#6B7280]">Nationwide delivery</span>
                        </div>
                        <div class="relative flex items-center gap-[10px] pl-[34px] py-[6px] max-sm:py-[4px]">
                            <span class="absolute left-[11px] top-0 h-1/2 w-0 border-l-2 border-dashed border-[rgba(193,54,8,0.32)]"></span>
                            <span class="absolute left-[5.5px] top-1/2 -translate-y-1/2 w-[13px] h-[13px] rounded-full bg-[#FFC000] border-[2.5px] border-[#C13608] shadow-[0_0_0_4px_rgba(255,192,0,0.28),0_0_0_8px_rgba(255,192,0,0.12)]"></span>
                            <span class="flex-none px-[10px] py-1 rounded-lg border bg-[rgba(255,192,0,0.14)] border-[rgba(255,192,0,0.6)] text-[#C13608] [font-family:'Montserrat',sans-serif] font-extrabold text-[0.76rem] tracking-[-0.01em] shadow-[0_10px_18px_-12px_rgba(17,24,39,0.35)]">2026</span>
                            <span class="text-[0.7rem] leading-[1.4] font-medium text-[#111827]">40k+ happy customers</span>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-[6px] mt-2 px-[11px] py-1 rounded-full bg-white border border-[#E5E7EB] text-[0.6rem] font-medium tracking-[0.06em] text-[#6B7280]"><span class="text-[#D24C0E] inline-flex"><svg class="w-[11px] h-[11px] fill-none stroke-current [stroke-width:2] [stroke-linecap:round] [stroke-linejoin:round]" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></span>Since 2019 · still counting</span>
                </div>
                    </div>
                </div>

            </div>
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