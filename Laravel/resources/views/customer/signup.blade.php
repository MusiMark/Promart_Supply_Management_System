<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FFC000',
                        accent1: '#C13608',
                        accent2: '#D24C0E',
                        accent3: '#DE681B',
                        dark: '#1E293B',
                    },
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                        montserrat: ['Montserrat', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'shake': 'shake 0.5s ease-in-out',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        shake: {
                            '0%, 100%': { transform: 'translateX(0)' },
                            '20%, 60%': { transform: 'translateX(-6px)' },
                            '40%, 80%': { transform: 'translateX(6px)' },
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <style>
        .card-shadow {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }

        /* ---------- Multi-step slider ---------- */
        .steps-viewport {
            overflow: hidden;
            position: relative;
            transition: height .45s cubic-bezier(.22, .61, .36, 1);
        }
        .steps-viewport.no-transition {
            transition: none !important;
        }
        .steps-track {
            display: flex;
            width: 200%;
            align-items: flex-start;
            transition: transform .55s cubic-bezier(.22, .61, .36, 1);
            will-change: transform;
        }
        .step {
            flex: 0 0 50%;
            width: 50%;
            min-width: 0;
            padding-inline: .5rem;
        }

        /* ---------- Step dots ---------- */
        .step-dot {
            width: 1.75rem;
            height: 1.75rem;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .75rem;
            font-weight: 700;
            transition: all .3s ease;
            position: relative;
            z-index: 1;
            box-sizing: border-box;
        }
        .step-dot.todo {
            background: #ffffff;
            border: 2px solid #d1d5db;
            color: #9ca3af;
        }
        .step-dot.active {
            background: #C13608;
            border: 2px solid #C13608;
            color: #ffffff;
            box-shadow: 0 0 0 4px rgba(193, 54, 8, .15);
        }
        .step-dot.done {
            background: #FFC000;
            border: 2px solid #FFC000;
            color: #333333;
        }
    </style>
</head>
<body class="relative min-h-screen flex flex-col items-center justify-center p-4 font-poppins bg-gray-50">

    <!-- Floating background elements -->
    <div class="absolute inset-0 overflow-hidden z-0 pointer-events-none">
        <div class="absolute top-1/5 left-1/4 w-96 h-96 rounded-full bg-primary/10 blur-3xl animate-float"></div>
        <div class="absolute bottom-1/5 right-1/4 w-80 h-80 rounded-full bg-accent1/10 blur-3xl animate-float"></div>
    </div>

    <!-- Logo above the card -->
    <div class="z-10 text-center animate-fade-in-down">
        <div class="inline-flex items-center justify-center mb-4 p-3">
            <a href="{{ route('home') }}">
                <img class="w-[200px] pointer-events-none" src="{{ asset('storage/logo/logo.svg') }}" alt="ProMart logo">
            </a>
        </div>
    </div>

    <!-- Signup Card -->
    <div class="w-full max-w-lg z-10">
        <div class="bg-white rounded-3xl overflow-hidden card-shadow transition-all duration-500 hover:shadow-xl">

            <!-- Form Panel -->
            <div class="p-8 sm:p-10">
                <div class="text-center mb-6">
                    <h2 class="text-3xl font-bold text-gray-800">Create Your Account</h2>
                    <p class="text-gray-600 mt-2">It only takes a minute to get started</p>
                </div>

                <!-- ============ STEP PROGRESS (redesigned) ============ -->
                <div class="relative mb-8">
                    <!-- Connector line -->
                    <div class="absolute top-3 left-8 right-8 h-1 bg-gray-200 rounded-full overflow-hidden">
                        <div id="progressBar" class="h-full w-0 rounded-full bg-gradient-to-r from-accent1 to-accent3 transition-all duration-500"></div>
                    </div>

                    <!-- Dots + labels -->
                    <div class="relative flex justify-between">
                        <div class="flex flex-col items-center gap-2 w-16">
                            <span id="dot1" class="step-dot todo">1</span>
                            <span id="label1" class="text-xs font-medium text-gray-400 transition-colors">Email</span>
                        </div>
                        <div class="flex flex-col items-center gap-2 w-16">
                            <span id="dot2" class="step-dot todo">2</span>
                            <span id="label2" class="text-xs font-medium text-gray-400 transition-colors">Details</span>
                        </div>
                    </div>
                </div>

                <form id="signup-form" method="POST" action="{{ route('register') }}" novalidate>
                    @csrf
                    <div class="steps-viewport" id="stepsViewport">
                        <div class="steps-track" id="stepsTrack">

                            <!-- ============ STEP 1: EMAIL ============ -->
                            <section class="step" id="step1">
                                <div class="space-y-5">
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                                <i class="fas fa-envelope"></i>
                                            </span>
                                            <input
                                                type="email" name="email" id="email" autocomplete="email"
                                                data-error="emailError"
                                                class="w-full pl-10 pr-4 py-3.5 bg-white border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 shadow-sm"
                                                placeholder="you@example.com" value="{{ old('email') }}">
                                        </div>
                                        <p id="emailError" class="{{ $errors->has('email') ? 'text-xs text-red-500 mt-1.5' : 'hidden text-xs text-red-500 mt-1.5' }}">@error('email'){{ $message }}@enderror</p>
                                    </div>

                                    <button type="button" id="continueBtn"
                                        class="w-full bg-gradient-to-r from-accent1 to-accent2 hover:from-accent2 hover:to-accent3 text-white py-4 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5 flex items-center justify-center">
                                        Continue <i class="fas fa-arrow-right ml-2"></i>
                                    </button>

                                    <p class="text-center text-xs text-gray-400">
                                        We'll never share your email — promise. 🤝
                                    </p>

                                    {{-- <div class="relative flex items-center my-2">
                                        <div class="flex-grow border-t border-gray-200"></div>
                                        <span class="flex-shrink mx-4 text-gray-500 text-sm">Or sign up with</span>
                                        <div class="flex-grow border-t border-gray-200"></div>
                                    </div>

                                    <div class="grid grid-cols-3 gap-3">
                                        <button type="button" class="py-3.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 transition flex items-center justify-center shadow-sm hover:shadow-md">
                                            <i class="fab fa-google text-red-500 text-xl"></i>
                                        </button>
                                        <button type="button" class="py-3.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 transition flex items-center justify-center shadow-sm hover:shadow-md">
                                            <i class="fab fa-facebook-f text-blue-600 text-xl"></i>
                                        </button>
                                        <button type="button" class="py-3.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 transition flex items-center justify-center shadow-sm hover:shadow-md">
                                            <i class="fab fa-apple text-gray-800 text-xl"></i>
                                        </button>
                                    </div> --}}
                                </div>
                            </section>

                            <!-- ============ STEP 2: DETAILS ============ -->
                            <section class="step" id="step2">
                                <div class="space-y-5">

                                    <!-- Email summary chip -->
                                    <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-gray-50 border border-gray-200">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="w-9 h-9 rounded-full bg-accent1/10 text-accent1 flex items-center justify-center shrink-0">
                                                <i class="fas fa-envelope"></i>
                                            </span>
                                            <div class="min-w-0">
                                                <p class="text-[11px] uppercase tracking-wide text-gray-400 leading-none mb-1">Signing up as</p>
                                                <p id="emailPreview" class="text-sm font-medium text-gray-800 truncate"></p>
                                            </div>
                                        </div>
                                        <button type="button" id="changeEmailBtn"
                                            class="text-xs font-medium text-accent1 hover:text-accent2 whitespace-nowrap transition">
                                            Change
                                        </button>
                                    </div>

                                    <!-- Full Name -->
                                    <div>
                                        <label for="fullName" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                                <i class="fas fa-user"></i>
                                            </span>
                                            <input
                                                type="text" name="full_name" id="fullName" autocomplete="name"
                                                data-error="fullNameError"
                                                class="w-full pl-10 pr-4 py-3.5 bg-white border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 shadow-sm"
                                                placeholder="John Doe" value="{{ old('full_name') }}">
                                        </div>
                                        <p id="fullNameError" class="{{ $errors->has('full_name') ? 'text-xs text-red-500 mt-1.5' : 'hidden text-xs text-red-500 mt-1.5' }}">@error('full_name'){{ $message }}@enderror</p>
                                    </div>

                                    <!-- Password -->
                                    <div>
                                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                                <i class="fas fa-lock"></i>
                                            </span>
                                            <input
                                                type="password" name="password" id="password" autocomplete="new-password"
                                                data-error="passwordError"
                                                class="w-full pl-10 pr-12 py-3.5 bg-white border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 shadow-sm"
                                                placeholder="••••••••">
                                            <button type="button" data-toggle="password"
                                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition-colors">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <p id="passwordError" class="{{ $errors->has('password') ? 'text-xs text-red-500 mt-1.5' : 'hidden text-xs text-red-500 mt-1.5' }}">@error('password'){{ $message }}@enderror</p>

                                        <div id="strength-wrap" class="hidden mt-2">
                                            <div class="h-1.5 w-full bg-gray-200 rounded-full overflow-hidden">
                                                <div id="strength-bar" class="h-full w-0 rounded-full transition-all duration-300"></div>
                                            </div>
                                            <p id="strength-text" class="text-xs mt-1 text-gray-500"></p>
                                        </div>
                                        <p class="text-xs text-gray-400 mt-1.5">Use 8+ characters with a mix of letters, numbers &amp; symbols.</p>
                                    </div>

                                    <!-- Confirm Password -->
                                    <div>
                                        <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                                <i class="fas fa-lock"></i>
                                            </span>
                                            <input
                                                type="password" name="password_confirmation" id="confirmPassword" autocomplete="new-password"
                                                data-error="confirmPasswordError"
                                                class="w-full pl-10 pr-12 py-3.5 bg-white border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 shadow-sm"
                                                placeholder="••••••••">
                                            <button type="button" data-toggle="confirmPassword"
                                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition-colors">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <p id="confirmPasswordError" class="hidden text-xs text-red-500 mt-1.5"></p>
                                    </div>

                                    <!-- Terms -->
                                    <div>
                                        <label class="flex items-start gap-3 cursor-pointer select-none">
                                            <input type="checkbox" name="terms" id="terms" value="1" @checked(old('terms')) data-error="termsError"
                                                class="mt-1 h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                                            <span class="text-sm text-gray-700 leading-relaxed">
                                                I agree to the
                                                <a href="#" class="text-accent1 hover:text-accent2 font-medium transition">Terms of Service</a>
                                                and
                                                <a href="#" class="text-accent1 hover:text-accent2 font-medium transition">Privacy Policy</a>
                                            </span>
                                        </label>
                                        <p id="termsError" class="{{ $errors->has('terms') ? 'text-xs text-red-500 mt-1.5' : 'hidden text-xs text-red-500 mt-1.5' }}">@error('terms'){{ $message }}@enderror</p>
                                    </div>

                                    <!-- Submit -->
                                    <button id="submit-btn" type="submit"
                                        class="w-full bg-gradient-to-r from-accent1 to-accent2 hover:from-accent2 hover:to-accent3 text-white py-4 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5 flex items-center justify-center">
                                        <i class="fas fa-user-plus mr-2"></i> Create Account
                                    </button>

                                    <button type="button" id="backBtn"
                                        class="w-full text-center text-sm text-gray-500 hover:text-accent1 transition">
                                        <i class="fas fa-arrow-left mr-1"></i> Back to email
                                    </button>
                                </div>
                            </section>

                        </div>
                    </div>
                </form>

                <p class="text-center text-gray-600 text-sm mt-7">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-accent1 hover:text-accent2 font-medium transition">Sign in</a>
                </p>
            </div>

            <!-- Card footer -->
            <div class="bg-gray-50 p-4 text-center">
                <p class="text-xs text-gray-500">
                    © 2026 ProMart. All rights reserved. Privacy Policy | Terms of Service
                </p>
            </div>
        </div>
    </div>

    <script>
        (function () {
            /* ---------- Elements ---------- */
            const form = document.getElementById('signup-form');
            const viewport = document.getElementById('stepsViewport');
            const track = document.getElementById('stepsTrack');
            const step1 = document.getElementById('step1');
            const step2 = document.getElementById('step2');

            const email = document.getElementById('email');
            const fullName = document.getElementById('fullName');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirmPassword');
            const terms = document.getElementById('terms');

            const continueBtn = document.getElementById('continueBtn');
            const changeEmailBtn = document.getElementById('changeEmailBtn');
            const backBtn = document.getElementById('backBtn');
            const submitBtn = document.getElementById('submit-btn');
            const emailPreview = document.getElementById('emailPreview');

            const dot1 = document.getElementById('dot1');
            const dot2 = document.getElementById('dot2');
            const label1 = document.getElementById('label1');
            const label2 = document.getElementById('label2');
            const bar = document.getElementById('progressBar');

            const strengthWrap = document.getElementById('strength-wrap');
            const strengthBar = document.getElementById('strength-bar');
            const strengthText = document.getElementById('strength-text');
            const hasStep2Errors = @json($errors->hasAny(['full_name', 'password', 'terms']));

            let currentStep = 1;

            /* ---------- Helpers ---------- */
            function setInert(el, on) {
                if (on) el.setAttribute('inert', '');
                else el.removeAttribute('inert');
            }

            function shake(el) {
                el.classList.remove('animate-shake');
                void el.offsetWidth;
                el.classList.add('animate-shake');
                setTimeout(() => el.classList.remove('animate-shake'), 500);
            }

            function setError(input, message) {
                const el = document.getElementById(input.dataset.error);
                if (!el) return;
                if (message) {
                    el.textContent = message;
                    el.classList.remove('hidden');
                    input.classList.add('border-red-400');
                    input.classList.remove('border-gray-300');
                } else {
                    el.textContent = '';
                    el.classList.add('hidden');
                    input.classList.remove('border-red-400');
                    input.classList.add('border-gray-300');
                }
            }

            /* ---------- Height syncing ---------- */
            function syncHeight() {
                const active = currentStep === 1 ? step1 : step2;
                const h = active.offsetHeight;
                if (h > 0) viewport.style.height = h + 'px';
            }

            if ('ResizeObserver' in window) {
                const ro = new ResizeObserver(() => syncHeight());
                ro.observe(step1);
                ro.observe(step2);
            }
            window.addEventListener('resize', syncHeight);

            /* ---------- Step navigation ---------- */
            function updateProgress() {
                const onStep2 = currentStep === 2;
                bar.style.width = onStep2 ? '100%' : '0%';

                // Step 1
                if (onStep2) {
                    dot1.className = 'step-dot done';
                    dot1.innerHTML = '<i class="fas fa-check text-[11px]"></i>';
                    label1.className = 'text-xs font-medium text-gray-700 transition-colors';
                } else {
                    dot1.className = 'step-dot active';
                    dot1.textContent = '1';
                    label1.className = 'text-xs font-semibold text-accent1 transition-colors';
                }

                // Step 2
                if (onStep2) {
                    dot2.className = 'step-dot active';
                    dot2.textContent = '2';
                    label2.className = 'text-xs font-semibold text-accent1 transition-colors';
                } else {
                    dot2.className = 'step-dot todo';
                    dot2.textContent = '2';
                    label2.className = 'text-xs font-medium text-gray-400 transition-colors';
                }
            }

            function setStep(n) {
                currentStep = n;
                viewport.scrollLeft = 0;
                track.style.transform = n === 1 ? 'translateX(0)' : 'translateX(-50%)';
                setInert(step1, n !== 1);
                setInert(step2, n !== 2);
                updateProgress();
                syncHeight();
            }

            /* ---------- Password visibility toggles ---------- */
            document.querySelectorAll('[data-toggle]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const input = document.getElementById(btn.dataset.toggle);
                    const icon = btn.querySelector('i');
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.replace('fa-eye', 'fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.replace('fa-eye-slash', 'fa-eye');
                    }
                });
            });

            /* ---------- Password strength ---------- */
            const strengthMeta = [
                { width: '0%',   color: '#e5e7eb', label: '' },
                { width: '25%',  color: '#ef4444', label: 'Weak' },
                { width: '50%',  color: '#fb923c', label: 'Fair' },
                { width: '75%',  color: '#facc15', label: 'Good' },
                { width: '100%', color: '#22c55e', label: 'Strong' }
            ];

            function scorePassword(pw) {
                let score = 0;
                if (pw.length >= 8) score++;
                if (/[a-z]/.test(pw) && /[A-Z]/.test(pw)) score++;
                if (/\d/.test(pw)) score++;
                if (/[^A-Za-z0-9]/.test(pw)) score++;
                return score;
            }

            function updateStrength() {
                const pw = password.value;
                if (!pw) {
                    strengthWrap.classList.add('hidden');
                    return;
                }
                strengthWrap.classList.remove('hidden');
                const meta = strengthMeta[scorePassword(pw)];
                strengthBar.style.width = meta.width;
                strengthBar.style.backgroundColor = meta.color;
                strengthText.textContent = meta.label
                    ? 'Password strength: ' + meta.label
                    : 'Password strength: too short';
                strengthText.style.color = meta.label ? meta.color : '#6b7280';
            }

            function validateConfirm() {
                if (!confirmPassword.value) {
                    setError(confirmPassword, '');
                    return false;
                }
                if (confirmPassword.value !== password.value) {
                    setError(confirmPassword, 'Passwords do not match');
                    return false;
                }
                setError(confirmPassword, '');
                return true;
            }

            /* ---------- Email step ---------- */
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            function validateEmail() {
                const value = email.value.trim();
                if (!value) {
                    setError(email, 'Please enter your email address');
                    return false;
                }
                if (!emailRegex.test(value)) {
                    setError(email, "Hmm, that email doesn't look quite right");
                    return false;
                }
                setError(email, '');
                return true;
            }

            function goToStep2() {
                if (!validateEmail()) {
                    shake(continueBtn);
                    return;
                }
                emailPreview.textContent = email.value.trim();
                setStep(2);
                setTimeout(() => fullName.focus({ preventScroll: true }), 400);
            }

            function goToStep1() {
                setStep(1);
                setTimeout(() => email.focus({ preventScroll: true }), 400);
            }

            continueBtn.addEventListener('click', goToStep2);
            changeEmailBtn.addEventListener('click', goToStep1);
            backBtn.addEventListener('click', goToStep1);

            email.addEventListener('keydown', e => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    goToStep2();
                }
            });

            /* ---------- Live validation ---------- */
            email.addEventListener('input', () => setError(email, ''));
            fullName.addEventListener('input', () => setError(fullName, ''));
            terms.addEventListener('change', () => {
                if (terms.checked) setError(terms, '');
            });

            password.addEventListener('input', () => {
                updateStrength();
                if (password.value) setError(password, '');
                if (confirmPassword.value) validateConfirm();
            });

            confirmPassword.addEventListener('input', validateConfirm);

            /* ---------- Submit ---------- */
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                // If somehow submitted from step 1, just advance
                if (currentStep === 1) {
                    goToStep2();
                    return;
                }

                let valid = true;

                if (!validateEmail()) valid = false;

                // Full name — database stores "John Doe"
                const nameValue = fullName.value.trim().replace(/\s+/g, ' ');
                if (!nameValue) {
                    setError(fullName, 'Please tell us your name');
                    valid = false;
                } else if (nameValue.split(' ').length < 2) {
                    setError(fullName, 'Please enter your first and last name');
                    valid = false;
                } else {
                    fullName.value = nameValue;
                    setError(fullName, '');
                }

                if (!password.value) {
                    setError(password, 'Password is required');
                    valid = false;
                } else if (password.value.length < 8) {
                    setError(password, 'Password must be at least 8 characters');
                    valid = false;
                } else {
                    setError(password, '');
                }

                if (!confirmPassword.value) {
                    setError(confirmPassword, 'Please confirm your password');
                    valid = false;
                } else if (confirmPassword.value !== password.value) {
                    setError(confirmPassword, 'Passwords do not match');
                    valid = false;
                } else {
                    setError(confirmPassword, '');
                }

                if (!terms.checked) {
                    setError(terms, 'You must accept the Terms and Privacy Policy');
                    valid = false;
                } else {
                    setError(terms, '');
                }

                if (!valid) {
                    shake(submitBtn);
                    return;
                }

                /* Loading state */
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-90', 'cursor-not-allowed');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Creating your account...';

                /* Simulated API call */
                // setTimeout(() => {
                //     submitBtn.innerHTML = '<i class="fas fa-check mr-2"></i> Account Created!';
                //     submitBtn.classList.remove('bg-gradient-to-r', 'from-accent1', 'to-accent2');
                //     submitBtn.classList.add('bg-green-500');

                //     setTimeout(() => {
                //         window.location.href = "{{ route('register') }}";
                //     }, 1200);
                // }, 1600);

                form.submit();
            });

            /* ---------- Init ---------- */
            viewport.classList.add('no-transition');
            emailPreview.textContent = email.value.trim();
            setStep(hasStep2Errors ? 2 : 1);
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    viewport.classList.remove('no-transition');
                });
            });
        })();
    </script>
</body>
</html>