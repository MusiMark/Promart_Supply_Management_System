@if($totalPages > 1)
    @php
        $desktopStartPage = max(1, $currentPage - 2);
        $desktopEndPage = min($totalPages, $currentPage + 2);

        if ($currentPage <= 2) {
            $desktopEndPage = min(5, $totalPages);
        }

        if ($currentPage >= $totalPages - 1) {
            $desktopStartPage = max(1, $totalPages - 4);
        }

        $mobileStartPage = max(1, $currentPage - 1);
        $mobileEndPage = min($totalPages, $currentPage + 1);
    @endphp

    <div class="mt-12 flex justify-center">
        <nav class="flex items-center gap-1 rounded-lg !shadow-sm" aria-label="{{ $ariaLabel ?? 'Pagination' }}">
            @if($currentPage > 1)
                <a href="{{ request()->fullUrlWithQuery(['page' => $currentPage - 1]) }}"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full text-[#C13608] transition-colors hover:bg-[#FFC000] hover:text-white sm:h-10 sm:w-10"
                    aria-label="Previous page">
                    <i class="fas fa-chevron-left text-sm"></i>
                </a>
            @else
                <span class="inline-flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-full text-[#C13608] opacity-50 sm:h-10 sm:w-10"
                    aria-disabled="true" aria-label="Previous page">
                    <i class="fas fa-chevron-left text-sm"></i>
                </span>
            @endif

            {{-- Mobile page numbers --}}
            <div class="flex items-center gap-1 sm:hidden">
                @if($mobileStartPage > 1)
                    <a href="{{ request()->fullUrlWithQuery(['page' => 1]) }}"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full text-gray-700 hover:bg-gray-100">1</a>
                    @if($mobileStartPage > 2)
                        <span class="inline-flex h-8 w-8 items-center justify-center text-gray-500">...</span>
                    @endif
                @endif

                @for($i = $mobileStartPage; $i <= $mobileEndPage; $i++)
                    @if($i == $currentPage)
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#C13608] text-white"
                            aria-current="page">{{ $i }}</span>
                    @else
                        <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-full text-gray-700 hover:bg-gray-100">{{ $i }}</a>
                    @endif
                @endfor

                @if($mobileEndPage < $totalPages)
                    @if($mobileEndPage < $totalPages - 1)
                        <span class="inline-flex h-8 w-8 items-center justify-center text-gray-500">...</span>
                    @endif
                    <a href="{{ request()->fullUrlWithQuery(['page' => $totalPages]) }}"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full text-gray-700 hover:bg-gray-100">{{ $totalPages }}</a>
                @endif
            </div>

            {{-- Desktop page numbers --}}
            <div class="hidden items-center gap-1 sm:flex">
                @if($desktopStartPage > 1)
                    <a href="{{ request()->fullUrlWithQuery(['page' => 1]) }}"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full text-gray-700 hover:bg-gray-100">1</a>
                    @if($desktopStartPage > 2)
                        <span class="inline-flex h-10 w-10 items-center justify-center text-gray-500">...</span>
                    @endif
                @endif

                @for($i = $desktopStartPage; $i <= $desktopEndPage; $i++)
                    @if($i == $currentPage)
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#C13608] text-white"
                            aria-current="page">{{ $i }}</span>
                    @else
                        <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full text-gray-700 hover:bg-gray-100">{{ $i }}</a>
                    @endif
                @endfor

                @if($desktopEndPage < $totalPages)
                    @if($desktopEndPage < $totalPages - 1)
                        <span class="inline-flex h-10 w-10 items-center justify-center text-gray-500">...</span>
                    @endif
                    <a href="{{ request()->fullUrlWithQuery(['page' => $totalPages]) }}"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full text-gray-700 hover:bg-gray-100">{{ $totalPages }}</a>
                @endif
            </div>

            @if($currentPage < $totalPages)
                <a href="{{ request()->fullUrlWithQuery(['page' => $currentPage + 1]) }}"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full text-[#C13608] transition-colors hover:bg-[#FFC000] hover:text-white sm:h-10 sm:w-10"
                    aria-label="Next page">
                    <i class="fas fa-chevron-right text-sm"></i>
                </a>
            @else
                <span class="inline-flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-full text-[#C13608] opacity-50 sm:h-10 sm:w-10"
                    aria-disabled="true" aria-label="Next page">
                    <i class="fas fa-chevron-right text-sm"></i>
                </span>
            @endif
        </nav>
    </div>
@endif
