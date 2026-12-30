@extends('layouts.customer-nonav')

@section('title', 'Contact Us')

@section('content')
<main class="text-ink">

    <!-- Brand color bar -->
    <div class="h-1 w-full bg-[linear-gradient(90deg,#C13608,#D24C0E,#DE681B,#FFC000)]"></div>

    <section
        class="mx-auto grid max-w-[1200px] grid-cols-1 gap-8 px-6 py-10 sm:py-12 md:px-10 lg:grid-cols-[1fr_1.08fr] lg:items-center lg:gap-14 lg:py-16">

        <!-- Left: contact info + form -->
        <div class="order-2 lg:order-1">
            <h1 class="font-montserrat text-[2rem] font-extrabold leading-tight text-ink sm:text-[2.4rem]">
                Contact Us
            </h1>

            <!-- Meta grid -->
            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-x-6 sm:gap-y-5">
                <div class="flex items-start gap-3">
                    <i class="fas fa-map-marker-alt mt-1 text-[1.05rem] text-[#C13608]"></i>
                    <div class="text-[0.84rem] leading-[1.55] text-muted">
                        <strong class="mb-0.5 block font-semibold text-[#C13608]">Address:</strong>
                        1234 Shopping Street,<br>
                        Retail City, RC 10001
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <i class="fas fa-bullseye mt-1 text-[1.05rem] text-[#C13608]"></i>
                    <div class="text-[0.84rem] leading-[1.55] text-muted">
                        <strong class="mb-0.5 block font-semibold text-[#C13608]">Contact:</strong>
                        <a href="tel:+11234567890" class="text-muted transition-colors hover:text-accent1">(123)
                            456-7890</a><br>
                        <a href="mailto:support@mart.com"
                            class="text-muted transition-colors hover:text-accent1">support@mart.com</a>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <i class="fas fa-clock mt-1 text-[1.05rem] text-[#C13608]"></i>
                    <div class="text-[0.84rem] leading-[1.55] text-muted">
                        <strong class="mb-0.5 block font-semibold text-[#C13608]">Working Time:</strong>
                        10:00 AM - 07:30 PM<br>
                        Monday - Friday
                    </div>
                </div>
            </div>

            <h2 class="mt-8 font-montserrat text-[1.2rem] font-extrabold text-ink">
                Have a Question?
            </h2>

            <!-- Success message -->
            <div id="formSuccess"
                class="mt-4 hidden max-w-[430px] items-center gap-2.5 rounded-[4px] border border-green-600/25 bg-green-600/10 px-3.5 py-2.5 text-[0.82rem] text-green-700"
                role="status" aria-live="polite">
                <i class="fas fa-check-circle"></i>
                <span>Thanks! Your message has been sent.</span>
            </div>

            <!-- Form -->
            <form id="contactForm" class="mt-4 grid max-w-[430px] gap-3" novalidate>
                <div>
                    <input id="name" type="text" placeholder="Full Name" autocomplete="name"
                        class="w-full rounded-[3px] border border-[#dcdcdc] bg-white px-3.5 py-3 text-[0.86rem] text- outline-none transition placeholder:text-[#9a9a9a] focus:border-primary focus:ring-[3px] focus:ring-primary/15 data-[invalid=true]:border-red-600 data-[invalid=true]:ring-[3px] data-[invalid=true]:ring-red-600/15">
                    <span id="nameError" class="mt-1 hidden text-[0.76rem] text-red-600">Please enter your name.</span>
                </div>

                <div>
                    <input id="email" type="email" placeholder="Email*" autocomplete="email"
                        class="w-full rounded-[3px] border border-[#dcdcdc] bg-white px-3.5 py-3 text-[0.86rem] text-ink outline-none transition placeholder:text-[#9a9a9a] focus:border-[#FFC000] focus:ring-[3px] focus:ring-[#FFC000]/15 data-[invalid=true]:border-red-600 data-[invalid=true]:ring-[3px] data-[invalid=true]:ring-red-600/15">
                    <span id="emailError" class="mt-1 hidden text-[0.76rem] text-red-600">Please enter a valid
                        email.</span>
                </div>

                <div>
                    <input id="phone" type="tel" placeholder="Phone" autocomplete="tel"
                        class="w-full rounded-[3px] border border-[#dcdcdc] bg-white px-3.5 py-3 text-[0.86rem] text-ink outline-none transition placeholder:text-[#9a9a9a] focus:border-[#FFC000] focus:ring-[3px] focus:ring-[#FFC000]/15">
                </div>

                <div>
                    <textarea id="message" placeholder="Have questions? We have answers!*"
                        class="min-h-[105px] w-full resize-y rounded-[3px] border border-[#dcdcdc] bg-white px-3.5 py-3 text-[0.86rem] text-ink outline-none transition placeholder:text-[#9a9a9a] focus:border-[#FFC000] focus:ring-[3px] focus:ring-[#FFC000]/15 data-[invalid=true]:border-red-600 data-[invalid=true]:ring-[3px] data-[invalid=true]:ring-red-600/15"></textarea>
                    <span id="messageError" class="mt-1 hidden text-[0.76rem] text-red-600">Please write a
                        message.</span>
                </div>

                <button id="submitBtn" type="submit"
                    class="mt-1 w-full rounded-[3px] bg-[#C13608] px-6 py-3 text-[0.84rem] font-medium text-white transition duration-200 hover:-translate-y-0.5 hover:bg-[#D24C0E] disabled:cursor-not-allowed disabled:opacity-70 sm:w-auto sm:justify-self-start">
                    <i class="fas fa-paper-plane text-[0.85rem]"></i>
                    Submit
                </button>
            </form>
        </div>

        <div class="order-1 lg:order-2">
            <div aria-hidden="true" class="relative grid place-items-center w-full
            lg:aspect-[3/4] aspect-[16/10] lg:min-h-[280px] min-h-[220px]
            rounded-[24px] max-sm:rounded-[20px] border border-[#E5E7EB] overflow-hidden
            bg-[radial-gradient(ellipse_80%_70%_at_15%_10%,rgba(255,192,0,0.2),transparent_65%),radial-gradient(ellipse_70%_70%_at_100%_100%,rgba(193,54,8,0.14),transparent_65%),linear-gradient(160deg,#FFFEFA_0%,#FFF9EC_55%,#FFF4F1_100%)]
            shadow-[0_30px_60px_-35px_rgba(17,24,39,0.28),inset_0_1px_0_rgba(255,255,255,0.6)]">

                <!-- Grid overlay -->
                <div class="absolute inset-0
                bg-[linear-gradient(to_right,rgba(17,24,39,0.05)_1px,transparent_1px),linear-gradient(to_bottom,rgba(17,24,39,0.05)_1px,transparent_1px)]
                bg-[length:40px_40px]
                [mask-image:radial-gradient(ellipse_at_center,transparent_30%,#000_90%)]
                [-webkit-mask-image:radial-gradient(ellipse_at_center,transparent_30%,#000_90%)]"></div>

                <!-- Logo watermarks -->
                <img src="{{ asset('favicon.svg') }}" alt="" draggable="false" class="absolute w-[62%] h-auto -top-[6%] -left-[12%] -rotate-[10deg]
                opacity-[0.14] saturate-[0.95] pointer-events-none select-none
                max-sm:w-[80%] max-sm:-top-[10%] max-sm:-left-[20%]">
                <img src="{{ asset('storage/logo/logo.svg') }}" alt="" draggable="false" class="absolute w-[26%] h-auto bottom-[4%] right-[6%] rotate-[10deg]
                opacity-[0.161] saturate-[0.95] pointer-events-none select-none
                max-sm:w-[34%]">

                <!-- Icon tile 1: chat -->
                <span class="absolute max-sm:hidden top-[10%] left-[8%] -rotate-[8deg]
                 w-[60px] h-[60px] grid place-items-center rounded-2xl border
                 bg-white border-[#E5E7EB]
                 text-[#C13608] shadow-[0_12px_24px_-14px_rgba(17,24,39,0.35)]
                 transition-transform duration-200 hover:-translate-y-[3px]">
                    <svg class="w-[46%] h-[46%] fill-none stroke-current [stroke-width:1.6] [stroke-linecap:round] [stroke-linejoin:round]"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                </span>

                <!-- Icon tile 2: phone -->
                <span class="absolute max-sm:hidden top-[14%] right-[9%] rotate-[9deg]
                 w-[60px] h-[60px] grid place-items-center rounded-2xl border
                 bg-white border-[#E5E7EB]
                 text-[#D24C0E] shadow-[0_12px_24px_-14px_rgba(17,24,39,0.35)]
                 transition-transform duration-200 hover:-translate-y-[3px]">
                    <svg class="w-[46%] h-[46%] fill-none stroke-current [stroke-width:1.6] [stroke-linecap:round] [stroke-linejoin:round]"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                </span>

                <!-- Icon tile 3: clock -->
                <span class="absolute max-sm:hidden bottom-[12%] left-[11%] rotate-[7deg]
                 w-[60px] h-[60px] grid place-items-center rounded-2xl border
                 bg-white border-[#E5E7EB]
                 text-[#DE681B] shadow-[0_12px_24px_-14px_rgba(17,24,39,0.35)]
                 transition-transform duration-200 hover:-translate-y-[3px]">
                    <svg class="w-[46%] h-[46%] fill-none stroke-current [stroke-width:1.6] [stroke-linecap:round] [stroke-linejoin:round]"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 6v6l4 2" />
                    </svg>
                </span>

                <!-- Icon tile 4: mail -->
                <span class="absolute max-sm:hidden bottom-[9%] right-[11%] -rotate-[7deg]
                 w-[60px] h-[60px] grid place-items-center rounded-2xl border
                 bg-white border-[#E5E7EB]
                 text-[#C13608] shadow-[0_12px_24px_-14px_rgba(17,24,39,0.35)]
                 transition-transform duration-200 hover:-translate-y-[3px]">
                    <svg class="w-[46%] h-[46%] fill-none stroke-current [stroke-width:1.6] [stroke-linecap:round] [stroke-linejoin:round]"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" />
                        <path d="m22 6-10 7L2 6" />
                    </svg>
                </span>

                <!-- Centerpiece layer: full-size so the centerpiece is truly centered -->
                <div class="absolute inset-0 z-[2] grid place-items-center">
                    <div class="relative w-[min(300px,84%)] max-sm:w-[94%]
                    -rotate-[3deg] scale-[1.13] max-sm:scale-[0.960]
                    transition-transform duration-200 hover:-translate-y-[3px] -hover:rotate-[1deg]
                    before:content-[''] before:absolute before:-inset-[18px] before:-z-10
                    before:rounded-[36px] before:blur-[10px]
                    before:bg-[radial-gradient(ellipse_at_center,rgba(255,192,0,0.35),transparent_70%)]
                   ">
                        <div class="flex flex-col items-center gap-2 w-full">
                            <div
                                class="self-start max-w-[88%] px-[13px] py-[10px] rounded-[14px] rounded-bl-[4px] bg-white border border-[#E5E7EB] text-[0.78rem] leading-[1.55] font-light text-[#6B7280] shadow-[0_12px_24px_-16px_rgba(17,24,39,0.35)]">
                                Where's my order?</div>
                            <div
                                class="self-end max-w-[94%] flex gap-2 items-start px-[13px] py-[10px] rounded-[14px] rounded-br-[4px] bg-[rgba(255,192,0,0.16)] border border-[rgba(255,192,0,0.5)] text-[0.78rem] leading-[1.55] font-light text-[#111827] shadow-[0_12px_24px_-16px_rgba(17,24,39,0.35)]">
                                <span
                                    class="flex-none w-[22px] h-[22px] mt-px rounded-[6px] bg-[#FFC000] grid place-items-center"><svg
                                        class="w-3 h-3 fill-none stroke-current [stroke-width:2] [stroke-linecap:round] [stroke-linejoin:round]"
                                        viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                                        <path d="M3 6h18" />
                                        <path d="M16 10a4 4 0 0 1-8 0" />
                                    </svg></span>
                                <span>It's out for delivery — arriving today by 6 pm. Tracking is in your inbox.</span>
                            </div>
                            <span
                                class="self-center inline-flex items-center gap-[5px] px-[10px] py-1 rounded-full bg-white border border-[#E5E7EB] text-[0.6rem] font-medium text-[#C13608]"><svg
                                    class="w-[11px] h-[11px] fill-none stroke-current [stroke-width:2.2] [stroke-linecap:round] [stroke-linejoin:round]"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>Replied in 4 min</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@section('script')
<script>
    /* ===== Contact form validation ===== */
    const form = document.getElementById("contactForm");
    const successBox = document.getElementById("formSuccess");
    const submitBtn = document.getElementById("submitBtn");

    const fields = {
        name: {
            input: document.getElementById("name"),
            error: document.getElementById("nameError"),
            validate: (v) => v.trim().length >= 2,
        },
        email: {
            input: document.getElementById("email"),
            error: document.getElementById("emailError"),
            validate: (v) =>
                /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()),
        },
        message: {
            input: document.getElementById("message"),
            error: document.getElementById("messageError"),
            validate: (v) => v.trim().length >= 10,
        },
    };

    function setInvalid(input, error, invalid) {
        if (invalid) {
            input.setAttribute("data-invalid", "true");
            error.classList.remove("hidden");
        } else {
            input.removeAttribute("data-invalid");
            error.classList.add("hidden");
        }
    }

    function validateField(key) {
        const { input, error, validate } = fields[key];
        const valid = validate(input.value);
        setInvalid(input, error, !valid);
        return valid;
    }

    Object.keys(fields).forEach((key) => {
        const { input } = fields[key];
        input.addEventListener("input", () => {
            if (input.dataset.invalid === "true") validateField(key);
        });
    });

    form.addEventListener("submit", (e) => {
        e.preventDefault();
        successBox.classList.add("hidden");
        successBox.classList.remove("flex");

        let allValid = true;
        Object.keys(fields).forEach((key) => {
            if (!validateField(key)) allValid = false;
        });

        if (!allValid) {
            const firstInvalid = document.querySelector(
                '[data-invalid="true"]',
            );
            if (firstInvalid) firstInvalid.focus();
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML =
            '<i class="fas fa-spinner fa-spin text-[0.85rem]"></i> Sending...';

        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML =
                '<i class="fas fa-paper-plane text-[0.85rem]"></i> Submit';
            successBox.classList.remove("hidden");
            successBox.classList.add("flex");
            form.reset();

            Object.keys(fields).forEach((key) => {
                setInvalid(fields[key].input, fields[key].error, false);
            });
        }, 1000);
    });
</script>
@endsection