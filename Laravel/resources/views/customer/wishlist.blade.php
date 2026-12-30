@extends('layouts.customer-nav')

@section('title', 'Wishlist')

@section('content')

<div class="container mx-auto px-4 py-8">
    {{-- Page Title & Breadcrumbs --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="flex text-3xl font-bold text-gray-800 mb-2 items-center"><i
                    class="fas fa-heart text-[#C13608] mr-2"></i> My Wishlist <span
                    class="text-base font-medium text-gray-500 ml-2">(<span>{{$totalProducts}}</span> items)</span></h1>
            <div class="flex items-center text-gray-600">
                @if (Auth::check())
                <a href="{{ route('home') }}" class="hover:text-[#C13608] transition-colors">Home</a>
                <span class="mx-2">></span>
                <a href="/profile" class="hover:text-[#C13608] transition-colors">My Account</a>
                <span class="mx-2">></span>
                <span class="text-[#C13608]">Wishlist</span>
                @else
                <a href="{{ route('home') }}" class="hover:text-[#C13608] transition-colors">Home</a>
                <span class="mx-2">></span>
                <span class="text-[#C13608]">Wishlist</span>
                @endif
            </div>
        </div>
        <a href="{{ route('home') }}"
            class="inline-flex items-center gap-2 px-5 py-3 bg-white border border-gray-200 rounded-lg font-medium text-gray-700 hover:border-[#C13608] hover:text-[#C13608] transition-colors shadow-sm">
            <i class="fas fa-arrow-left"></i> Continue Shopping
        </a>
    </div>

    {{-- Products Grid --}}
    @if (!empty($products) && count($products) > 0)
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($products as $product)
        <a href="{{ route('products.show', [$product->category_id,$product->subcategory_id,$product->id]) }}">
            <div class="group bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 flex flex-col h-full border border-[#e0e0e0]/70">
                <div class="block relative overflow-hidden">
                    <img src="{{ asset($product->image_url ?? 'storage/logo/placeholder.avif') }}" alt="{{ $product->product_name }}" class="w-full h-26 sm:h-52 object-cover transition duration-500 group-hover:scale-105" loading="lazy" />
                    <div class="absolute top-3 left-3 flex flex-col items-start gap-2">
                        @if(isset($product->badge))
                            <span class="bg-[#C13608] text-white text-xs font-semibold px-3 py-1 rounded-full shadow-sm">{{ $product->badge }}</span>
                        @endif
                        @if(isset($product->discount))
                            <span class="bg-[#FFC000] text-gray-900 text-xs font-semibold px-3 py-1 rounded-full shadow-sm">{{ $product->discount }}</span>
                        @endif
                    </div>
                </div>
                <div class="p-4 flex flex-col flex-grow">
                    <div class="flex items-center mb-2">
                        <div class="flex text-[#FFC000]">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($product->ratings))
                                    <i class="fas fa-star text-sm"></i>
                                @elseif($i == ceil($product->ratings) && !is_int($product->ratings))
                                    <i class="fas fa-star-half-alt text-sm"></i>
                                @else
                                    <i class="far fa-star text-sm"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="text-gray-500 text-xs ml-2">({{ $product->previews }})</span>
                    </div>
                    <h3
                        class="text-xs font-semibold text-[#333333] group-hover:text-[#C13608] transition-colors line-clamp-2 mb-1 lg:text-[17px] lg:line-clamp-1">
                        {{ $product->product_name }}</h3>
                    <p class="text-[#666666] text-sm mb-1 flex-grow line-clamp-1 lg:line-clamp-2">{{
                        $product->description }}</p>
                    <div
                        class="flex justify-between gap-2 flex-nowrap mt-auto pt-0 sm:pt-3 flex-col items-start sm:flex-row sm:items-end">
                        <div class="min-w-0 sm:block flex items-center gap-2">
                            <span
                                class="block text-[9px] font-bold uppercase tracking-[0.14em] text-[#666666]">UGX</span>
                            <span
                                class="block text-base font-extrabold tabular-nums whitespace-nowrap truncate text-[#C13608]">{{
                                number_format($product->price) }}</span>
                        </div>
                        {{-- Cart controls · joined stepper, hooks preserved --}}
                        <div class="product-cart-controls shrink-0 ml-auto" data-product-id="{{ $product->id }}"
                            data-name="{{ $product->product_name }}">
                            @if (session()->has('cart') && isset(session('cart')[$product->id]))
                            <button type="button"
                                class="add-to-cart bg-[#FFC000] hover:bg-[#e6ac00] text-gray-900 font-semibold h-8 px-3.5 rounded-full transition flex items-center gap-1.5 shrink-0 hidden"
                                data-loading="false" data-quantity="0"
                                aria-label="Add {{ $product->product_name }} to cart">
                                <x-icons.cart-filled class="h-4 w-auto" /><span class="text-sm">Add</span>
                            </button>
                            <div class="quantity-controls inline-flex items-center rounded-full overflow-hidden shrink-0 border border-[#e0e0e0] bg-white "
                                data-quantity="{{ session('cart')[$product->id]['quantity'] }}">
                                <button type="button"
                                    class="decrease-qty w-7 h-8 flex items-center justify-center text-[#333333] hover:bg-[#FFC000]/30 transition-colors"
                                    aria-label="Decrease quantity"><i class="fas fa-minus text-[10px]"></i></button>
                                <span class="qty w-6 text-center text-sm font-bold tabular-nums text-[#333333]">{{
                                    session('cart')[$product->id]['quantity'] }}</span>
                                <button type="button"
                                    class="increase-qty w-7 h-8 flex items-center justify-center text-[#333333] hover:bg-[#FFC000]/30 transition-colors"
                                    aria-label="Increase quantity"><i class="fas fa-plus text-[10px]"></i></button>
                                <span class="added-text sr-only">Added</span>
                            </div>
                            @else
                            <button type="button"
                                class="add-to-cart bg-[#FFC000] hover:bg-[#e6ac00] text-gray-900 font-semibold h-8 px-3.5 rounded-full transition flex items-center gap-1.5 shrink-0 unset-all"
                                data-loading="false" data-quantity="0"
                                aria-label="Add {{ $product->product_name }} to cart">
                                <x-icons.cart-filled class="h-4 w-auto" /><span class="text-sm">Add</span>
                            </button>
                            <div class="quantity-controls flex items-center rounded-full overflow-hidden shrink-0 border border-[#e0e0e0] bg-white hidden"
                                data-quantity="0">
                                <button type="button"
                                    class="decrease-qty w-7 h-8 flex items-center justify-center text-[#333333] hover:bg-[#FFC000]/30 transition-colors"
                                    aria-label="Decrease quantity"><i class="fas fa-minus text-[10px]"></i></button>
                                <span class="qty w-6 text-center text-sm font-bold tabular-nums text-[#333333]">0</span>
                                <button type="button"
                                    class="increase-qty w-7 h-8 flex items-center justify-center text-[#333333] hover:bg-[#FFC000]/30 transition-colors"
                                    aria-label="Increase quantity"><i class="fas fa-plus text-[10px]"></i></button>
                                <span class="added-text sr-only">Added</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    @else
    <div id="emptyState" class="bg-white rounded-xl shadow-md p-12 text-center">
        <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-[#f8f9fa] flex items-center justify-center">
            <i class="far fa-heart text-5xl text-[#C13608]"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Your wishlist is empty</h2>
        <p class="text-gray-600 mb-6 max-w-md mx-auto">Looks like you haven't saved anything yet. Browse our products
            and tap the heart icon to add items to your wishlist.</p>
        <a href="{{ route('home') }}"
            class="inline-flex items-center gap-2 px-6 py-3 bg-[#FFC000] hover:bg-[#e6ac00] text-gray-800 font-bold rounded-lg transition-colors">
            <i class="fas fa-shopping-bag"></i> Start Shopping
        </a>
    </div>
    @endif

    {{-- Pagination --}}
    @if($totalPages > 1)
    <div class="mt-12 flex justify-center">
        <nav class="flex items-center space-x-1">
            {{-- Previous --}}
            <a href="{{ $currentPage > 1 ? '?page=' . ($currentPage -1) : '#' }}"
                class="inline-flex items-center justify-center w-10 h-10 text-[#C13608] rounded-full hover:bg-[#FFC000] hover:text-white transition-colors {{ $currentPage <= 1 ? 'opacity-50 cursor-not-allowed' : '' }}">
                <i class="fas fa-chevron-left text-sm"></i>
            </a>

            {{-- Page Numbers --}}
            @if($startPage > 1)
            <a href="?page=1"
                class="inline-flex items-center justify-center w-10 h-10 text-gray-700 rounded-full hover:bg-gray-100 transition-colors">1</a>
            @if($startPage > 2)
            <span class="inline-flex items-center justify-center w-10 h-10 text-gray-500">...</span>
            @endif
            @endif

            @for($i = $startPage; $i <= $endPage; $i++) @if($i==$currentPage) <span
                class="inline-flex items-center justify-center w-10 h-10 text-white bg-[#C13608] rounded-full">{{ $i
                }}</span>
                @else
                <a href="?page={{ $i }}"
                    class="inline-flex items-center justify-center w-10 h-10 text-gray-700 rounded-full hover:bg-gray-100 transition-colors">{{
                    $i }}</a>
                @endif
                @endfor

                @if($endPage < $totalPages) @if($endPage < $totalPages -1) <span
                    class="inline-flex items-center justify-center w-10 h-10 text-gray-500">...</span>
                    @endif
                    <a href="?page={{ $totalPages }}"
                        class="inline-flex items-center justify-center w-10 h-10 text-gray-700 rounded-full hover:bg-gray-100 transition-colors">{{
                        $totalPages }}</a>
                    @endif

                    {{-- Next --}}
                    <a href="{{ $currentPage < $totalPages ? '?page=' . ($currentPage+1) : '#' }}"
                        class="inline-flex items-center justify-center w-10 h-10 text-[#C13608] rounded-full hover:bg-[#FFC000] hover:text-white transition-colors {{ $currentPage >= $totalPages ? 'opacity-50 cursor-not-allowed' : '' }}">
                        <i class="fas fa-chevron-right text-sm"></i>
                    </a>
        </nav>
    </div>
    @endif
</div>
@endsection

@section('script')
<script>
    document.addEventListener('DOMContentLoaded', () => {
    // Define routes and CSRF token
    const cartAddUrl = "{{ route('cart.add') }}";
    const cartUpdateUrl = "{{ route('cart.update') }}";
    const cartRemoveUrl = "{{ route('cart.remove') }}";
    const token = "{{ csrf_token() }}";
    const cartCountSpan = document.querySelector('.cart-count');

    // Function to trigger cart animation
    function triggerCartAnimation() {
        cartCountSpan.classList.remove('cart-animation');
        void cartCountSpan.offsetWidth; // Trigger reflow
        cartCountSpan.classList.add('cart-animation');
    }

    // Handle "Add to Cart"
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', function(event) {
            if (this.getAttribute('data-loading') === 'true') return;
            
            // stops the click from bubbling to the <a>
            event.stopPropagation(); 
            event.preventDefault();

            const container = this.closest('.product-cart-controls');
            const productId = container.getAttribute('data-product-id');
            const qtyDiv = container.querySelector('.quantity-controls');
            const qtySpan = qtyDiv.querySelector('.qty');
            const addedText = qtyDiv.querySelector('.added-text');
            
            // Set loading state
            this.setAttribute('data-loading', 'true');
            this.innerHTML = `<i class="fas fa-spinner fa-spin mr-2"></i> Adding...`;

            // AJAX request to add item
            fetch(cartAddUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update UI
                    window.updateCartCount();
                    triggerCartAnimation();
                    
                    qtyDiv.classList.remove('hidden');
                    this.classList.add('hidden');
                    qtySpan.textContent = 1;
                    
                    // Add animation
                    qtyDiv.classList.add('animate-pulse');
                    setTimeout(() => qtyDiv.classList.remove('animate-pulse'), 500);

                    //Notification
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: {
                            type: data.type, // directly use server's type
                            message: data.toastNotification
                        }
                    }));
                } else {
                    //Notification
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: {
                            type: 'error',
                            message: data.message,
                        }
                    }));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                //Notification
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: {
                        type: 'error',
                        message: 'An error occurred. Please try again.',
                    }
                }));
            })
            .finally(() => {
                this.setAttribute('data-loading', 'false');
                this.innerHTML = `<i class="fas fa-shopping-cart mr-2 text-sm"></i> Add`;
            });
        });
    });


    // Handle quantity controls
    document.querySelectorAll('.quantity-controls').forEach(div => {
        const qtySpan = div.querySelector('.qty');
        const addedText = div.querySelector('.added-text');
        const increaseBtn = div.querySelector('.increase-qty');
        const decreaseBtn = div.querySelector('.decrease-qty');
        const container = div.closest('.product-cart-controls');
        const productId = container.getAttribute('data-product-id');

        // Handle quantity increase
        increaseBtn.addEventListener('click', (event) => {
            const currentQty = parseInt(qtySpan.textContent);
            const newQuantity = currentQty + 1;
            
            // stops the click from bubbling to the <a>
            event.stopPropagation(); 
            event.preventDefault();

            // Disable buttons during request
            increaseBtn.disabled = true;
            decreaseBtn.disabled = true;
            
            qtySpan.innerHTML = `<i class="fa-solid fa-arrow-rotate-right fa-spin"></i>`;
            updateCartItem(productId, newQuantity, qtySpan);
        });

        // Handle quantity decrease
        decreaseBtn.addEventListener('click', (event) => {
            const currentQty = parseInt(qtySpan.textContent);
            const newQuantity = currentQty - 1;

            // stops the click from bubbling to the <a>
            event.stopPropagation(); 
            event.preventDefault();
            
            // Disable buttons during request
            increaseBtn.disabled = true;
            decreaseBtn.disabled = true;
            
            if (newQuantity <= 0) {
                removeCartItem(productId, container);
            } else {
                qtySpan.innerHTML = `<i class="fa-solid fa-arrow-rotate-right fa-spin"></i>`;
                updateCartItem(productId, newQuantity, qtySpan);
            }
        });
    });

    // Update cart item quantity
    function updateCartItem(productId, quantity, qtySpan) {
        fetch(cartUpdateUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({
                item_id: productId,
                quantity: quantity,
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                //cartCountSpan.textContent = data.cart_total;
                qtySpan.textContent = quantity;

                 //Notification
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: {
                        type: 'success',
                        message: 'Cart Updated.' ,
                    }
                }));
            } else {
                // Save message and refresh
                localStorage.setItem('notification', JSON.stringify({
                    type: 'error',
                    message: data.message
                }));
                location.reload(); // Refresh the page
            }
        })
        .catch(error => {
            console.error('Error:', error);
            //Notification
            window.dispatchEvent(new CustomEvent('toast', {
                detail: {
                    type: 'error',
                    message: 'An error occurred. Please try again.',
                }
            }));
            qtySpan.innerHTML = quantity-1;
        })
        .finally(() => {
            const controls = qtySpan.closest('.quantity-controls');
            controls.querySelector('.increase-qty').disabled = false;
            controls.querySelector('.decrease-qty').disabled = false;
        });
    }

    // Remove item from cart
    function removeCartItem(productId, container) {
        fetch(cartRemoveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({ item_id: productId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.updateCartCount();
                triggerCartAnimation();
                
                // Show Add button, hide controls
                container.querySelector('.add-to-cart').classList.remove('hidden');
                container.querySelector('.quantity-controls').classList.add('hidden');

                //Notification
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: {
                        type: 'success',
                        message: 'Cart Updated' ,
                    }
                }));
            } else {
                //Notification
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: {
                        type: 'error',
                        message: data.message ,
                    }
                }));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            //Notification
            window.dispatchEvent(new CustomEvent('toast', {
                detail: {
                    type: 'error',
                    message: 'An error occurred. Please try again.',
                }
            }));
        })
        .finally(() => {
            const controls = container.querySelector('.quantity-controls');
            controls.querySelector('.increase-qty').disabled = false;
            controls.querySelector('.decrease-qty').disabled = false;
        });
    }

    document.querySelectorAll('.quantity-controls').forEach(div => {});

});
</script>
@endsection