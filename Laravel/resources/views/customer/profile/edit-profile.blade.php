@extends('layouts.customer-nonav')

@section('title', 'Edit')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Profile Header -->
    <div class="bg-white py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div class="flex items-center space-x-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Edit Profile</h1>
                        <p class="text-gray-600 mt-1">Keep your personal information up to date to get the best
                            experience.</p>
                    </div>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href=" {{ route('profile') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col-reverse lg:flex-row gap-8">
            <!-- Sidebar Navigation -->
            <div class="w-full lg:w-1/4">
                <div class="hidden sm:block">
                    @include('components.account-setting-menu')
                </div>
                <div class="mt-6 bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Profile Completeness</h2>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-600">Progress</span>
                            <span class="text-sm font-semibold text-orange-600" id="profilePercent">75%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                            <div id="profileBar" class="bg-orange-600 h-2 rounded-full transition-all"
                                style="width:75%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-3">
                            Complete your profile to unlock faster checkout and personalized recommendations.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="w-full lg:w-3/4">
                <form id="editProfileForm" action="{{ route('profile.save') }}" method="POST"
                    enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="mb-8 rounded-lg bg-white shadow">
                        <!-- Avatar uploader -->
                        <div
                            class="flex flex-col items-center gap-6 border-b border-gray-200 p-6 sm:flex-row sm:items-start">
                            <div class="relative h-[120px] w-[120px] shrink-0">
                                <img id="avatarPreview" src="{{ asset(Auth::user()->profile) }}" alt="Profile photo"
                                    class="h-full w-full rounded-full border-2 border-white object-cover shadow-[0_4px_20px_rgba(0,0,0,0.12)]"
                                    {{ Auth::user()->profile ? '' : 'hidden'}}>

                                <div id="avatarFallBack" class="h-full w-full" {{ Auth::user()->profile ? 'hidden' :
                                    ''}}>
                                    <div
                                        class="h-full w-full rounded-full bg-gradient-to-br from-orange-500 to-red-700 flex items-center justify-center text-white text-4xl font-bold">
                                        {{ Auth::user()->initials }}
                                    </div>
                                </div>

                                <label for="avatarInput" title="Change photo"
                                    class="absolute bottom-0.5 right-0.5 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border-[3px] border-white bg-[#C13608] text-[0.85rem] text-white transition hover:scale-110 hover:bg-[#D24C0E]">
                                    <i class="fas fa-camera"></i>
                                </label>
                                <input type="file" id="avatarInput" name="avatar"
                                    accept="image/png,image/jpeg,image/gif" class="hidden">
                                <input type="hidden" id="removeAvatarFlag" name="remove_avatar" value="0">
                            </div>

                            <div class="text-center sm:text-left">
                                <h3 class="text-sm font-semibold text-gray-900">Profile Photo</h3>
                                <p class="mt-1 text-sm text-gray-500">JPG, PNG or GIF. Maximum size 2 MB.</p>
                                <div class="mt-3 flex flex-wrap justify-center gap-3 sm:justify-start">
                                    <label for="avatarInput"
                                        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-[10px] border border-[#e0e0e0] bg-white px-[1.35rem] py-[0.7rem] text-sm font-medium leading-tight text-[#333] transition hover:border-[#FFC000] hover:bg-[#f8f9fa] hover:text-[#C13608]">
                                        <i class="fas fa-upload"></i> Upload New
                                    </label>
                                    <button type="button" id="removeAvatar"
                                        class="inline-flex items-center justify-center gap-2 rounded-[10px] border border-[#fca5a5] bg-transparent px-[1.35rem] py-[0.7rem] text-sm font-medium leading-tight text-[#dc2626] transition hover:border-[#dc2626] hover:bg-[#fef2f2]">
                                        <i class="fas fa-trash-alt"></i> Remove
                                    </button>
                                </div>
                                @error('avatar')
                                <p
                                    class="mt-2 flex items-center justify-center gap-1.5 text-xs text-[#dc2626] sm:justify-start">
                                    <i class="fas fa-exclamation-circle"></i>{{ $message }}
                                </p>
                                @enderror
                            </div>
                        </div>
                        <div class="p-6">
                            <div data-panel="personal" role="tabpanel">
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                                    <div>
                                        <label class="mb-1.5 block text-[0.85rem] font-medium text-[#333]"
                                            for="firstName">
                                            Full Names <span class="text-[#C13608]">*</span>
                                        </label>
                                        <input type="text" id="fullNames" name="full_names" autocomplete="given-name"
                                            required value="{{ old('full_names', $userProfile->name ?? '') }}"
                                            class="w-full rounded-[10px] border border-[#e0e0e0] bg-white px-4 py-[0.7rem] text-[0.95rem] text-[#333] transition focus:border-[#FFC000] focus:outline-none focus:ring-[3px] focus:ring-[#FFC000]/20 @error('full_names') border-[#dc2626] ring-[3px] ring-[#dc2626]/10 @enderror">
                                        @error('full_names')
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-[#dc2626]">
                                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                                        </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="mb-1.5 block text-[0.85rem] font-medium text-[#333]" for="email">
                                            Email Address <span class="text-[#C13608]">*</span>
                                        </label>
                                        <input type="email" id="email" name="email" autocomplete="email" required
                                            value="{{ old('email', $userProfile->email ?? '') }}"
                                            class="w-full rounded-[10px] border border-[#e0e0e0] bg-white px-4 py-[0.7rem] text-[0.95rem] text-[#333] transition focus:border-[#FFC000] focus:outline-none focus:ring-[3px] focus:ring-[#FFC000]/20 @error('email') border-[#dc2626] ring-[3px] ring-[#dc2626]/10 @enderror">
                                        @error('email')
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-[#dc2626]">
                                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                                        </p>
                                        @enderror
                                    </div>

                                    <div>
                                        @php
                                        $savedPhone = old('phone', $userProfile->phone ?? '');
                                        $phoneDigits = preg_replace('/\D+/', '', $savedPhone);

                                        $localPhone = str_starts_with($phoneDigits, '256') ? substr($phoneDigits, 3) :
                                        (str_starts_with($phoneDigits, '0') ? substr($phoneDigits, 1) : $phoneDigits);
                                        @endphp
                                        <label class="mb-1.5 block text-[0.85rem] font-medium text-[#333]"
                                            for="phone">Phone Number</label>
                                        <div
                                            class="flex rounded-[10px] border border-[#e0e0e0] bg-white focus-within:border-[#FFC000] focus-within:ring-[3px] focus-within:ring-[#FFC000]/20">
                                            <span
                                                class="flex items-center border-r border-[#e0e0e0] px-4 text-sm text-gray-500">+256</span>
                                            <input type="tel" id="phone" name="phone" value="{{ $localPhone }}"
                                                inputmode="numeric" maxlength="9" autocomplete="tel-national"
                                                placeholder="712345678"
                                                class="min-w-0 flex-1 rounded-r-[10px] bg-transparent px-4 py-[0.7rem] text-[0.95rem] text-[#333] focus:outline-none">
                                        </div>
                                        @error('phone')
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-[#dc2626]">
                                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                                        </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="mb-1.5 block text-[0.85rem] font-medium text-[#333]"
                                            for="dob">Date of Birth</label>
                                        <input type="date" id="dob" name="date_of_birth"
                                            value="{{ old('date_of_birth', $userProfile->date_of_birth ?? '') }}"
                                            class="w-full rounded-[10px] border border-[#e0e0e0] bg-white px-4 py-[0.7rem] text-[0.95rem] text-[#333] transition focus:border-[#FFC000] focus:outline-none focus:ring-[3px] focus:ring-[#FFC000]/20 @error('date_of_birth') border-[#dc2626] ring-[3px] ring-[#dc2626]/10 @enderror">
                                        @error('date_of_birth')
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-[#dc2626]">
                                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                                        </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="mb-1.5 block text-[0.85rem] font-medium text-[#333]"
                                            for="gender">Gender</label>
                                        <div class="relative">
                                            <select id="gender" name="gender"
                                                class="w-full cursor-pointer appearance-none rounded-[10px] border border-[#e0e0e0] bg-white px-4 py-[0.7rem] pr-10 text-[0.95rem] text-[#333] transition focus:border-[#FFC000] focus:outline-none focus:ring-[3px] focus:ring-[#FFC000]/20 @error('gender') border-[#dc2626] ring-[3px] ring-[#dc2626]/10 @enderror">
                                                <option value="" disabled>Select gender</option>
                                                <option value="male" @selected(old('gender', $userProfile->gender ?? '')
                                                    === 'male')>Male</option>
                                                <option value="female" @selected(old('gender', $userProfile->gender ??
                                                    '') === 'female')>Female</option>
                                            </select>
                                            <i
                                                class="fas fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#666]"></i>
                                        </div>
                                        @error('gender')
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-[#dc2626]">
                                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                                        </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="mb-1.5 block text-[0.85rem] font-medium text-[#333]"
                                            for="ageGroup">Age Group</label>
                                        <div class="relative">
                                            <select id="ageGroup" name="age_group"
                                                class="w-full cursor-pointer appearance-none rounded-[10px] border border-[#e0e0e0] bg-white px-4 py-[0.7rem] pr-10 
                                                text-[0.95rem] text-[#333] transition focus:border-[#FFC000] focus:outline-none focus:ring-[3px] focus:ring-[#FFC000]/20 
                                                @error('age_group') border-[#dc2626] ring-[3px] ring-[#dc2626]/10 @enderror">
                                                <option value="">Select Age Group</option>
                                                <option value="18-25" @selected(old('age_group', $userProfile->age_group
                                                    ?? '') === '18-25')>18-25</option>
                                                <option value="26-35" @selected(old('age_group', $userProfile->age_group
                                                    ?? '') === '26-35')>26-35</option>
                                                <option value="36-45" @selected(old('age_group', $userProfile->age_group
                                                    ?? '') === '36-45')>36-45</option>
                                                <option value="46-55" @selected(old('age_group', $userProfile->age_group
                                                    ?? '') === '46-55')>46-55</option>
                                                <option value="56-65" @selected(old('age_group', $userProfile->age_group
                                                    ?? '') === '56-65')>56-65</option>
                                                <option value="65+" @selected(old('age_group', $userProfile->age_group
                                                    ?? '') === '65+')>65+</option>
                                            </select>
                                            <i
                                                class="fas fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#666]"></i>
                                        </div>
                                        @error('age_group')
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-[#dc2626]">
                                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                                        </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="mb-1.5 block text-[0.85rem] font-medium text-[#333]"
                                            for="incomeBracket">Income Bracket</label>
                                        <div class="relative">
                                            <select id="incomeBracket" name="income_bracket"
                                                class="w-full cursor-pointer appearance-none rounded-[10px] border border-[#e0e0e0] bg-white px-4 py-[0.7rem] pr-10 
                                                text-[0.95rem] text-[#333] transition focus:border-[#FFC000] focus:outline-none focus:ring-[3px] focus:ring-[#FFC000]/20 
                                                @error('income_bracket') border-[#dc2626] ring-[3px] ring-[#dc2626]/10 @enderror">
                                                <option value="prefer-not-to-say" @selected(old('income_bracket',
                                                    $userProfile->income_bracket ?? '') ===
                                                    'prefer-not-to-say')>Prefer-not-to-say</option>
                                                <option value="low" @selected(old('income_bracket', $userProfile->
                                                    income_bracket ?? '') === 'low')>Low</option>
                                                <option value="middle-low" @selected(old('income_bracket',
                                                    $userProfile->income_bracket ?? '') === 'middle-low')>Middle-low
                                                </option>
                                                <option value="middle" @selected(old('income_bracket', $userProfile->
                                                    income_bracket ?? '') === 'middle')>Middle</option>
                                                <option value="middle-high" @selected(old('income_bracket',
                                                    $userProfile->income_bracket ?? '') === 'middle-high')>Middle-high
                                                </option>
                                                <option value="high" @selected(old('income_bracket', $userProfile->
                                                    income_bracket ?? '') === 'high')>High</option>
                                            </select>
                                            <i
                                                class="fas fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#666]"></i>
                                        </div>
                                        @error('income_bracket')
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-[#dc2626]">
                                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                                        </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="mb-1.5 block text-[0.85rem] font-medium text-[#333]"
                                            for="purchaseFrequency">Purchase Frequency</label>
                                        <div class="relative">
                                            <select id="purchaseFrequency" name="purchase_frequency"
                                                class="w-full cursor-pointer appearance-none rounded-[10px] border border-[#e0e0e0] bg-white px-4 py-[0.7rem] pr-10 
                                                text-[0.95rem] text-[#333] transition focus:border-[#FFC000] focus:outline-none focus:ring-[3px] focus:ring-[#FFC000]/20 
                                                @error('purchase_frequency') border-[#dc2626] ring-[3px] ring-[#dc2626]/10 @enderror">
                                                <option value="">Select Purchase Frequency</option>
                                                <option value="weekly" @selected(old('purchase_frequency',
                                                    $userProfile->purchase_frequency ?? '') === 'weekly')>Weekly
                                                </option>
                                                <option value="monthly" @selected(old('purchase_frequency',
                                                    $userProfile->purchase_frequency ?? '') === 'monthly')>Monthly
                                                </option>
                                                <option value="quarterly" @selected(old('purchase_frequency',
                                                    $userProfile->purchase_frequency ?? '') === 'quarterly')>Quarterly
                                                </option>
                                                <option value="yearly" @selected(old('purchase_frequency',
                                                    $userProfile->purchase_frequency ?? '') === 'yearly')>Yearly
                                                </option>
                                                <option value="occasional" @selected(old('purchase_frequency',
                                                    $userProfile->purchase_frequency ?? '') === 'occasional')>Occasional
                                                </option>
                                            </select>
                                            <i
                                                class="fas fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#666]"></i>
                                        </div>
                                        @error('purchase_frequency')
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-[#dc2626]">
                                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                                        </p>
                                        @enderror
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="mb-1.5 block text-[0.85rem] font-medium text-[#333]"
                                            for="firstName">
                                            Shopping Preferences</span>
                                        </label>
                                        <input type="text" id="shoppingPreferences" name="shopping_preferences"
                                            autocomplete="given-name" disabled placeholder="Coming Soon!!"
                                            class="w-full rounded-[10px] border border-[#e0e0e0] bg-white px-4 py-[0.7rem] text-[0.95rem] text-[#333] transition focus:border-[#FFC000] focus:outline-none focus:ring-[3px] focus:ring-[#FFC000]/20 @error('shopping_preferences') border-[#dc2626] ring-[3px] ring-[#dc2626]/10 @enderror">
                                        @error('shopping_preferences')
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-[#dc2626]">
                                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                                        </p>
                                        @enderror
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="mb-1.5 block text-[0.85rem] font-medium text-[#333]" for="bio">
                                            Bio
                                            <span class="float-right text-xs font-normal text-gray-400">
                                                <span id="bioCount">0</span>/300
                                            </span>
                                        </label>
                                        <textarea id="bio" name="bio" maxlength="300"
                                            placeholder="Tell us a little about yourself…"
                                            class="min-h-[100px] w-full resize-y rounded-[10px] border border-[#e0e0e0] bg-white px-4 py-[0.7rem] text-[0.95rem] text-[#333] transition focus:border-[#FFC000] focus:outline-none focus:ring-[3px] focus:ring-[#FFC000]/20 @error('bio') border-[#dc2626] ring-[3px] ring-[#dc2626]/10 @enderror">{{ old('bio', $userProfile->bio ?? '') }}</textarea>
                                        @error('bio')
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-[#dc2626]">
                                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                                        </p>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Sticky action bar -->
                        <div
                            class="sticky bottom-0 z-10 flex justify-end gap-3 rounded-b-lg border-t border-[#e0e0e0] bg-[#f8f9fa] px-6 py-4">
                            <a href="{{ route('profile') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-[10px] border border-[#e0e0e0] bg-white px-[1.35rem] py-[0.7rem] text-sm font-medium leading-tight text-[#333] no-underline transition hover:border-[#FFC000] hover:bg-[#f8f9fa] hover:text-[#C13608]">
                                Cancel
                            </a>
                            <button type="submit" id="saveBtn"
                                class="inline-flex items-center justify-center gap-2 rounded-[10px] border border-transparent bg-[#C13608] px-[1.35rem] py-[0.7rem] text-sm font-medium leading-tight text-white shadow-[0_4px_14px_rgba(193,54,8,0.25)] transition hover:-translate-y-px hover:bg-[#D24C0E] hover:shadow-[0_6px_18px_rgba(193,54,8,0.3)] active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0">
                                <i class="fas fa-check"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    /* ---------- Avatar upload / preview ---------- */
    const avatarInput   = document.getElementById('avatarInput');
    const avatarPreview = document.getElementById('avatarPreview');
    const avatarFallBack = document.getElementById('avatarFallBack');
    const removeAvatar  = document.getElementById('removeAvatar');
    const removeAvatarFlag = document.getElementById('removeAvatarFlag');

    const MAX_AVATAR_SIZE = 2 * 1024 * 1024; // 2 MB
    const ALLOWED_TYPES    = ['image/jpeg', 'image/png', 'image/gif'];

    avatarInput?.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;

        if (!ALLOWED_TYPES.includes(file.type)) {
            alert('Please choose a valid JPG, PNG, or GIF image.');
            this.value = '';
            return;
        }
        if (file.size > MAX_AVATAR_SIZE) {
            alert('Image must be smaller than 2 MB.');
            this.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = e => { avatarPreview.src = e.target.result; };
        reader.readAsDataURL(file);

        // Display image
        avatarFallBack.hidden = true;
        avatarPreview.hidden = false;
        removeAvatar.classList.remove('hidden');

        // Reset Flag
        removeAvatarFlag.value = '0';
    });

    removeAvatar?.addEventListener('click', function () {
        avatarPreview.src ="";
        avatarInput.value = '';

        avatarPreview.hidden = true;
        avatarFallBack.hidden = false;
        removeAvatar.classList.add('hidden');

        removeAvatarFlag.value = '1';
    });

    /* ---------- Bio character counter ---------- */
    const bio       = document.getElementById('bio');
    const bioCount  = document.getElementById('bioCount');

    function updateBioCount() {
        if (!bio || !bioCount) return;
        bioCount.textContent = bio.value.length;
        bioCount.style.color = bio.value.length > 280 ? '#dc2626' : '';
    }
    if (bio) {
        updateBioCount();
        bio.addEventListener('input', updateBioCount);
    }

    /* ---------- Profile completeness (simple live estimate) ---------- */
    function updateProfilePercent() {
        const required = ['fullNames', 'email', 'phone', 'dob', 'gender', 'ageGroup', 'incomeBracket', 'purchaseFrequency', 'bio'];
        let filled = 0;
        required.forEach(id => {
            const el = document.getElementById(id);
            if (el && el.value && el.value.trim() !== '') filled++;
        });
        const pct = Math.round((filled / required.length) * 100);
        const bar = document.getElementById('profileBar');
        const label = document.getElementById('profilePercent');
        if (bar) bar.style.width = pct + '%';
        if (label) label.textContent = pct + '%';
    }

    document.querySelectorAll('#editProfileForm input, #editProfileForm textarea').forEach(el => {
        el.addEventListener('input', updateProfilePercent);
    });
    updateProfilePercent();

    /* ---------- Phone Number Edit ---------- */
    const profileForm = document.getElementById('editProfileForm');
    const phoneInput = document.getElementById('phone');
    
    phoneInput.addEventListener('input', () => {
        phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 9);
    });
    
    profileForm.addEventListener('submit', (event) => {
        const localNumber = phoneInput.value.replace(/\D/g, '');
    
        if (localNumber && localNumber.length !== 9) {
            event.preventDefault();
            phoneInput.setCustomValidity('Enter 9 digits after +256.');
            phoneInput.reportValidity();
            return;
        }
    
        phoneInput.setCustomValidity('');
        phoneInput.value = localNumber ? `+256${localNumber}` : '';
    });
</script>
@endsection