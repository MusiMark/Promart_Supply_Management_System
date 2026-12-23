@extends('layouts.customer-nonav')

@section('title', 'About Us')

@section('content')
<main class="bg-white text-ink">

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

        <!-- Right: large image (not a map) -->
        <div class="order-1 lg:order-2">
            <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1200&q=80"
                alt="ProMart customer support team helping shoppers" loading="lazy"
                class="block h-[230px] w-full rounded-2xl object-cover shadow-[0_18px_45px_rgba(0,0,0,0.12)] sm:h-[320px] lg:h-[560px]">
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