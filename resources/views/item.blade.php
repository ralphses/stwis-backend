<x-guest-layout>
    <main class="main">
        <div class="section-box">

        </div>

        <section class="section-box shop-template">
            <div class="container">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        {{ session('warning') }}
                    </div>
                @endif
                <div class="row">
                    <!-- Product Image Gallery -->
                    <div class="col-lg-5">
                        <div class="gallery-image">
                            <div class="galleries">
                                <div class="detail-gallery">
                                    <div class="product-image-slider">
                                        <figure class="border-radius-10">
                                            <img src="{{ asset($product->main_image_url) }}" alt="{{ $product->title }}">
                                        </figure>
                                        @foreach($product->other_images as $image)
                                            <figure class="border-radius-10">
                                                <img src="{{ asset($image) }}" alt="{{ $product->title }}">
                                            </figure>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="slider-nav-thumbnails">
                                    <div class="item-thumb">
                                        <img src="{{ asset($product->main_image_url) }}" alt="{{ $product->title }}">
                                    </div>
                                    @foreach($product->other_images as $image)
                                        <div>
                                            <div class="item-thumb">
                                                <img src="{{ asset($image) }}" alt="{{ $product->title }}">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="col-lg-7">
                        <h3 class="color-brand-3 mb-25">{{ $product->title }}</h3>
                        <div class="row align-items-center">
                            <div class="col-lg-4 col-md-4 col-sm-3 mb-mobile">
                                <span class="bytext color-gray-500 font-xs font-medium">by</span>
                                <a class="byAuthor color-gray-900 font-xs font-medium" href="#">{{ $product->user->name }}</a>
                            </div>
                            <div class="col-lg-8 col-md-8 col-sm-9">
                                <span class="font-sm color-gray-500">Category: </span>
                                <span class="font-sm color-gray-900 font-medium">{{ $product->category->name }}</span>
                                <span class="font-sm color-gray-500 ml-10">Subcategory: </span>
                                <span class="font-sm color-gray-900 font-medium">{{ $product->subcategory->name }}</span>
                            </div>
                        </div>
                        <div class="border-bottom pt-10 mb-20"></div>

                        <!-- Price -->
                        <div class="box-product-price">
                            <h3 class="color-brand-3 price-main d-inline-block mr-10">
                                N{{ number_format($product->price) }}</h3>
                        </div>

                        <!-- Product Description -->
                        <div class="product-description mt-20 color-gray-900">
                            <h4 class="font-medium">Description</h4>
                            <p>{{ $product->description }}</p>
                        </div>

                        <!-- Product Features -->
                        <div class="product-description mt-20 color-gray-900">
                            <h4 class="font-medium">Features</h4>
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <ul class="list-dot">
                                        @foreach($product->features as $feature)
                                            <li>{{ $feature }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Product Colors -->
                        @if(count($product->colors) > 0)
                            <div class="box-product-color mt-20">
                                <p class="font-sm color-gray-900">Color: <span
                                        class="color-brand-2 nameColor">{{ ucfirst($product->colors[0]) }}</span></p>
                                <ul class="list-colors">
                                    @foreach($product->colors as $color)
                                        <li><img src="{{ asset($product->main_image_url) }}" alt="Ecom" title="{{ ucfirst($color) }}">
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Buy Product Section -->
                        <div class="buy-product mt-30">
                            <p class="font-sm mb-20">Quantity</p>
                            <form method="POST" action="{{ route('cart.add') }}">
                                @csrf
                                <div class="box-quantity">
                                    <div class="input-quantity">
                                        <input class="font-xl color-brand-3" name="quantity" type="number" value="1" min="1" max="{{ $product->quantity }}">
                                        <input type="hidden" name="product" value="{{ $product->reference }}">
                                    </div>
                                    <div class="button-buy">
                                        @if(!$product->bidding)
                                            <button type="submit" class="btn btn-cart">Add to Cart</button>
                                            <button type="submit" name="checkout" value="1" class="btn btn-buy">Buy Now</button>
                                        @else
                                            <div class="mt-20">
                                                <input type="text" name="for_bidding" value="true" hidden>
                                                <label class="font-sm color-gray-900">Minimum Bid: N{{ number_format($product->minimum_bidding) }}</label>
                                                <input type="number" name="bid_amount" class="form-control mt-10" placeholder="Enter your bid amount" min="{{ number_format($product->minimum_bidding) }}" required>
                                                <input type="text" name="bidder_name" class="form-control mt-10" placeholder="Enter your name (optional)">
                                                <input type="tel" name="bidder_phone" class="form-control mt-10" placeholder="Enter your phone number" required>
                                                <button type="submit" name="place_bid" value="true" class="btn btn-buy mt-10">Place A Bid</button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Reviews Section -->
                        <div class="reviews-section mt-40">
                            <h4 class="font-medium">Reviews</h4>
                            @if($product->reviews->isEmpty())
                                <p class="font-sm color-gray-500">No reviews yet. Be the first to review this product!</p>
                            @else
                                <ul class="list-reviews">
                                    @foreach($product->reviews as $review)
                                        <li class="mb-10">
                                            <strong class="color-brand-3">{{ $review->name }}</strong>
                                            <span
                                                class="font-sm color-gray-500"> - {{ $review->created_at->format('d M, Y') }}</span>
                                            <p class="font-sm">{{ $review->comment }}</p>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                            <button class="btn btn-outline-primary mt-3" data-bs-toggle="modal" data-bs-target="#addReviewModal">
                                Add Review
                            </button>
                        </div>

                        <!-- Additional Product Info -->
                        <div class="info-product mt-40">
                            <div class="row align-items-end">
                                <div class="col-lg-4 col-md-4 mb-20">
                    <span class="font-sm font-medium color-gray-900">
                        @foreach($product->specifications as $key => $value)
                            {{ ucfirst($key) }}: <span class="color-gray-500">{{ ucfirst($value) }}</span>
                            <br>
                        @endforeach
                    </span>
                                </div>
                                <div class="col-lg-4 col-md-4 mb-20">
                    <span class="font-sm font-medium color-gray-900">Free Delivery
                        <br>
                        <span
                            class="color-gray-500">{{ $product->free_delivery_all ? "Available for all locations." : "Not Available" }}</span>
                    </span>
                                </div>
                                <div class="col-lg-4 col-md-4 mb-20">
                    <span class="font-sm font-medium color-gray-900">Open for Bidding?
                        <br>
                        <span class="color-gray-500">{{ $product->bidding ? "Yes" : "No" }}</span>
                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal for Adding Review -->

                </div>


                <div class="border-bottom pt-30 mb-40"></div>
            </div>
        </section>
        <section class="section-box shop-template">
            <div class="container">
                <div class="pt-30 mb-10">
                    <h4 class="color-brand-3">Similar products to compare</h4>
                    <div class="list-products-5 mt-20">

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
                                           href="{{ asset($prod->main_image_url) }}">{{ $prod->brand }}</a>
                                        <br>
                                        <a class="color-brand-3 font-sm-bold"
                                           href="{{ route('product', ['productReference' => $prod->reference]) }}">{{ $prod->title }}</a>
                                        <div class="rating">
                                            @for($count = 0; $count < $prod->current_rating; $count++)
                                                <img src="{{ asset('assets/guest/imgs/template/icons/star.svg') }}"
                                                     alt="Ecom">
                                            @endfor
                                            <span class="font-xs color-gray-500">({{ $prod->reviews->count() }})</span>
                                        </div>
                                        <div class="price-info"><strong
                                                class="font-lg-bold color-brand-3 price-main">N{{ number_format($prod->price) }}</strong>
                                        </div>
                                        <div class="mt-20 box-btn-cart"><a class="btn btn-cart"
                                                                           href="{{ route('cart', ['product' => $prod->reference]) }}">Add
                                                To Cart</a></div>

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        <x-iphone-banner/>
        <x-benefits/>
        <x-newsletter/>
        <div class="modal fade" id="addReviewModal" tabindex="-1" aria-labelledby="addReviewModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addReviewModalLabel">Add Review</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="#">
                            @csrf
                            <div class="mb-3">
                                <label for="reviewName" class="form-label">Name</label>
                                <input type="text" class="form-control" id="reviewName" name="name"
                                       value="{{ auth()->check() ? auth()->user()->name : '' }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="reviewEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="reviewEmail" name="email"
                                       value="{{ auth()->check() ? auth()->user()->email : '' }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="reviewMessage" class="form-label">Message</label>
                                <textarea class="form-control" id="reviewMessage" name="message" rows="3"
                                          placeholder="Write your review here" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="reviewRating" class="form-label">Rating</label>
                                <select class="form-select" id="reviewRating" name="rating" required>
                                    <option value="">Select Rating</option>
                                    <option value="1">1 - Poor</option>
                                    <option value="2">2 - Fair</option>
                                    <option value="3">3 - Good</option>
                                    <option value="4">4 - Very Good</option>
                                    <option value="5">5 - Excellent</option>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Submit Review</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </main>
</x-guest-layout>

