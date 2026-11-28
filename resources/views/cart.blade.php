<x-guest-layout>
    <main class="main">
        <div class="section-box">
            <x-status-modal/>
        </div>
        <section class="section-box shop-template">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="box-carts">
                            <div class="head-wishlist">
                                <div class="item-wishlist">
                                    <div class="wishlist-product"><span
                                            class="font-md-bold color-brand-3">Product</span></div>
                                    <div class="wishlist-price"><span
                                            class="font-md-bold color-brand-3">Unit Price</span></div>
                                    <div class="wishlist-status"><span
                                            class="font-md-bold color-brand-3">Quantity</span></div>
                                    <div class="wishlist-action"><span
                                            class="font-md-bold color-brand-3">Subtotal</span></div>
                                    <div class="wishlist-remove"><span class="font-md-bold color-brand-3">Remove</span>
                                    </div>
                                </div>
                            </div>

                            <div class="content-wishlist mb-20">
                                @if($cartItems->isEmpty())
                                    <p>No Items added yet</p>
                                @else
                                    @foreach($cartItems as $prod)
                                        <div class="item-wishlist"
                                             data-product-reference="{{ $prod->getProduct()->reference }}">
                                            <div class="wishlist-product">
                                                <div class="product-wishlist">
                                                    <div class="product-image">
                                                        <a href="{{ route('product', ['productReference' => $prod->getProduct()->reference]) }}">
                                                            <img src="{{ asset($prod->getProduct()->main_image_url) }}"
                                                                 alt="Ecom">
                                                        </a>
                                                    </div>
                                                    <div class="product-info">
                                                        <a href="{{ route('product', ['productReference' => $prod->getProduct()->reference]) }}">
                                                            <h6 class="color-brand-3">{{ $prod->getProduct()->title }}</h6>
                                                        </a>
                                                        <div class="rating">
                                                            @for($count = 0; $count < $prod->getProduct()->current_rating; $count++)
                                                                <img
                                                                    src="{{ asset('assets/guest/imgs/template/icons/star.svg') }}"
                                                                    alt="Ecom">
                                                            @endfor
                                                            <span class="font-xs color-gray-500">({{ $prod->getProduct()->reviews->count() }})</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="wishlist-price">
                                                <h4 class="color-brand-3 unit-price"
                                                    data-price="{{ $prod->getProduct()->price }}">
                                                    N{{ number_format($prod->getProduct()->price) }}
                                                </h4>
                                            </div>
                                            <div class="wishlist-status">
                                                <div class="box-quantity">
                                                    <div class="input-quantity">
                                                        <input class="font-xl color-brand-3 quantity" type="number"
                                                               name="quantity[{{ $prod->getProduct()->reference }}]"
                                                               value="{{ $prod->getQuantity() }}" min="1" max="{{ $prod->getMaxQuantity() }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="wishlist-action">
                                                <h4 class="color-brand-3 subtotal">
                                                    N{{ number_format($prod->getAmount()) }}
                                                </h4>
                                            </div>
                                            <div class="wishlist-remove">
                                                <form method="POST"
                                                      action="{{ route('cart.remove', ['productReference' => $prod->getProduct()->reference]) }}"
                                                      onsubmit="return confirmDelete();">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-delete"></button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>


                            <div class="row mb-40">
                                <div class="col-lg-6 col-md-6 col-sm-6-col-6">
                                    <a class="btn btn-buy w-auto arrow-back mb-10" href="{{ route('shop') }}">Continue
                                        shopping</a>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6-col-6 text-md-end">
                                    <button id="update-cart" type="submit" class="btn btn-buy w-auto update-cart mb-10"
                                            formaction="{{ route('cart.update') }}">Update Cart
                                    </button>
                                </div>
                            </div>

                            @if(!$cartItems->isEmpty())
                                <div class="row mb-50">
                                    <div class="col-lg-6 col-md-6">
                                        <div class="box-cart-right p-20">
                                            <h5 class="font-md-bold mb-10">Apply Coupon</h5><span
                                                class="font-sm-bold mb-5 d-inline-block color-gray-500">Using A Promo Code?</span>
                                            <form method="POST" action="{{ route('coupon.apply') }}">
                                                @csrf
                                                <div class="form-group d-flex">
                                                    <input class="form-control mr-15" placeholder="Enter Your Coupon"
                                                           name="coupon_code" required>
                                                    <button class="btn btn-buy w-auto" type="submit">Apply</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if(!$cartItems->isEmpty())
                        <div class="col-lg-3">
                            <div class="summary-cart">
                                <div class="mb-10">
                                    <div class="row">
                                        <div class="col-6"><span class="font-md-bold color-gray-500">Total</span></div>
                                        <div class="col-6 text-end">
                                            <h4 id="total-amount">N{{ number_format($totalAmount) }}</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-button">
                                    <a class="btn btn-buy" href="{{ route('checkout') }}">Proceed To Checkout</a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <h4 class="color-brand-3">You may also like</h4>
                <div class="list-products-5 mt-20 mb-40">
                    @foreach($similarProducts as $prod)
                        <div class="card-grid-style-3">
                            <div class="card-grid-inner">
                                <div class="image-box">
                                    <a href="{{ route('product', ['productReference' => $prod->reference]) }}">
                                        <img src="{{ asset($prod->main_image_url) }}" alt="Ecom">
                                    </a>
                                </div>
                                <div class="info-right">
                                    <a class="font-xs color-gray-500"
                                       href="{{ asset($prod->main_image_url) }}">{{ $prod->brand }}</a><br>
                                    <a class="color-brand-3 font-sm-bold"
                                       href="{{ route('product', ['productReference' => $prod->reference]) }}">{{ $prod->title }}</a>
                                    <div class="rating">
                                        @for($count = 0; $count < $prod->current_rating; $count++)
                                            <img src="{{ asset('assets/guest/imgs/template/icons/star.svg') }}"
                                                 alt="Ecom">
                                        @endfor
                                        <span class="font-xs color-gray-500">({{ $prod->reviews->count() }})</span>
                                    </div>
                                    <div class="price-info">
                                        <strong
                                            class="font-lg-bold color-brand-3 price-main">N{{ number_format($prod->price) }}</strong>
                                    </div>
                                    <div class="mt-20 box-btn-cart">
                                        <a class="btn btn-cart"
                                           href="{{ route('cart.add', ['productReference' => $prod->reference]) }}">Add
                                            To Cart</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <x-benefits/>
        <x-newsletter/>
    </main>

    <script>


        // Initialize the current total amount
        let currentTotalAmount = {{ $totalAmount }};

        // Update the total amount when quantity changes
        document.querySelectorAll('.quantity').forEach((input) => {
            input.addEventListener('input', (event) => {
                const quantity = parseInt(event.target.value);
                const productRow = event.target.closest('.item-wishlist');
                const unitPriceElement = productRow.querySelector('.unit-price');
                const subtotalElement = productRow.querySelector('.subtotal');
                const unitPrice = parseFloat(unitPriceElement.getAttribute('data-price'));

                // Ensure subtotal element exists
                if (subtotalElement) {
                    // Calculate the new subtotal for this item
                    const newSubtotal = Math.round(unitPrice * quantity); // Round to nearest whole number
                    subtotalElement.textContent = 'N' + newSubtotal;

                    // Recalculate the total amount by summing all subtotals
                    recalculateTotalAmount();
                }
            });
        });

        // Function to recalculate the total amount
        function recalculateTotalAmount() {
            let newTotalAmount = 0;

            // Loop through each item and sum the subtotals
            document.querySelectorAll('.item-wishlist').forEach((productRow) => {
                const subtotalElement = productRow.querySelector('.subtotal');
                if (subtotalElement) {
                    const subtotal = subtotalElement.textContent.replace('N', '').trim();
                    newTotalAmount += parseInt(subtotal.replace(',', ''));
                }
            });


            // Update the total amount in the summary
            document.getElementById('total-amount').textContent = formatMoneyNGN(newTotalAmount);
        }

        // Initial calculation to set the total amount on page load
        recalculateTotalAmount();

        function formatMoneyNGN(number) {
            return new Intl.NumberFormat('en-NG', {
                style: 'currency',
                currency: 'NGN',
            }).format(number);
        }


        document.getElementById('update-cart').addEventListener('click', function () {
            const quantities = {};

            // Collect quantities of all items
            document.querySelectorAll('.item-wishlist').forEach(function (item) {
                const productReference = item.getAttribute('data-product-reference');
                if (productReference) {
                    quantities[productReference] = item.querySelector('.quantity').value;
                }
            });

            // Make the PUT request to update the cart
            fetch("{{ route('cart.update') }}", {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({quantities: quantities})
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        location.reload();   // Reload to show updated cart
                    } else {
                        alert('There was an error updating the cart.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('There was an error updating the cart.');
                });
        });

        function confirmDelete() {
            return confirm('Are you sure you want to remove this item from your cart?');
        }

    </script>

</x-guest-layout>
