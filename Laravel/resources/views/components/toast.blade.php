<div
    x-data="{ show: false, expanded: false, messageReady: false, message: '', type: '', t1: null, t2: null, t3: null, t4: null }"
    x-init="
        const header = document.querySelector('body > header');

        const updateToastTop = () => {
            const headerBottom = header?.getBoundingClientRect().bottom ?? 0;
            $el.style.top = `${Math.max(12, headerBottom + 12)}px`;
        };

        updateToastTop();

        if (header) {
            new ResizeObserver(updateToastTop).observe(header);
        }

        window.addEventListener('resize', updateToastTop);
        window.addEventListener('scroll', updateToastTop, { passive: true });
    "
    @toast.window="
        message = $event.detail.message;
        type = $event.detail.type || 'info';
        clearTimeout(t1); clearTimeout(t2); clearTimeout(t3); clearTimeout(t4);
        show = true;
        expanded = false;
        messageReady = false;
        t1 = setTimeout(() => expanded = true, 300);
        t2 = setTimeout(() => messageReady = true, 800);
        t3 = setTimeout(() => { expanded = false; messageReady = false; }, 3300);
        t4 = setTimeout(() => show = false, 3600);
    "
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="-translate-y-4 scale-95 opacity-0"
    x-transition:enter-end="translate-y-0 scale-100 opacity-100"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="translate-y-0 scale-100 opacity-100"
    x-transition:leave-end="-translate-y-4 scale-95 opacity-0"
    class="fixed z-50 right-5"
    aria-live="assertive"
>
    <div
        class="relative flex items-center overflow-hidden transition-all duration-500 ease-in-out shadow-[0_8px_20px_rgba(0,0,0,0.10)] "
        x-bind:class="{
            'h-12 w-max min-w-12 max-w-12 justify-center rounded-full p-2': !expanded,
            'min-h-12 w-max min-w-48 max-w-[calc(100vw-2.5rem)] sm:max-w-sm justify-start gap-3 rounded-full py-2 pl-2 pr-4': expanded,
            'bg-[#E7F3E8] text-[#333333] ring-1 ring-[#2E7D32]/25': type === 'success',
            'bg-[#F9E7E0] text-[#333333] ring-1 ring-[#C13608]/25': type === 'error',
            'bg-[#FFF3CC] text-[#333333] ring-1 ring-[#FFC000]/50': type === 'warning',
            'bg-[#E9F0F8] text-[#333333] ring-1 ring-[#4A6FA5]/25': type === 'info'
        }"
    >
        <div
            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full "
            x-bind:class="{
                'bg-[#2E7D32] text-white': type === 'success',
                'bg-[#C13608] text-white': type === 'error',
                'bg-[#FFC000] text-[#333333]': type === 'warning',
                'bg-[#4A6FA5] text-white': type === 'info'
            }"
        >
            <div class="h-[18px] w-[18px]" x-html="{
                success: `<svg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2' class='h-full w-full'><path stroke-linecap='round' stroke-linejoin='round' d='M5 13l4 4L19 7'/></svg>`,
                error: `<svg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2' class='h-full w-full'><path stroke-linecap='round' stroke-linejoin='round' d='M6 18L18 6M6 6l12 12'/></svg>`,
                warning: `<svg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2' class='h-full w-full'><path stroke-linecap='round' stroke-linejoin='round' d='M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'/></svg>`,
                info: `<svg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2' class='h-full w-full'><path stroke-linecap='round' stroke-linejoin='round' d='M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'/></svg>`
            }[type] || ''"></div>
        </div>

        <span
            x-show="expanded"
            x-transition.opacity
            x-text="message"
            x-bind:class="messageReady ? 'whitespace-normal' : 'whitespace-nowrap'"
            class="min-w-0 flex-1 break-words text-sm font-semibold leading-snug"
        ></span>
    </div>
</div>

@if(session('toast'))
<script>
    window.addEventListener('load', () => {
        window.dispatchEvent(new CustomEvent('toast', {
            detail: {{ \Illuminate\Support\Js::from(session('toast')) }}
        }));
    }, { once: true });
</script>
@endif
