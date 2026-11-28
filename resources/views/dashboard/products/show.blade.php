@php use App\Models\Product; @endphp
<x-app-layout>
    <section class="content-main">
        <div class="content-header">
            <h2 class="content-title card-title">{{ $product->title }}</h2>
            @can('update', $product, Product::class)
                <a class="btn btn-primary btn-sm rounded"
                   href="{{ route('dashboard.products.edit', ['reference' => $product->reference]) }}">
                    <i class="material-icons md-edit"></i> Edit Product
                </a>
            @endcan
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-6">
                        <img class="img-fluid img-thumbnail" src="{{ $product->main_image_url }}"
                             alt="{{ $product->title }}">
                    </div>
                    <div class="col-lg-6">
                        <h5>Price: N{{ number_format($product->price) }}</h5>
                        <p><strong>Status:</strong>
                            @if ($product->active)
                                <span class="badge rounded-pill alert-success">Active</span>
                            @else
                                <span class="badge rounded-pill alert-danger">Deactivated</span>
                            @endif
                        </p>
                        <p>Model: {{ ucfirst($product->model) }}</p>
                        <p>Brand: {{ ucfirst($product->brand) }}</p>
                        <p>Category: {{ ucfirst($product->category->name) }}</p>
                        <p>Sub Category: {{ ucfirst($product->subCategory->name) }}</p>
                        <p><strong>Current Rating:</strong> {{ $product->current_rating }}</p>
                        <p><strong>Features:</strong> {{ $features }}</p>
                        <p><strong>Free Delivery States:</strong> {{ $freeDeliveryStates }}</p>
                        <p><strong>Available Colors:</strong> {{ $availableColors }}</p>
                        <p><strong>Description:</strong> {{ $product->description }}</p>
                        <p><strong>Quantity Available:</strong> {{ $product->quantity }}</p>
                        <p><strong>Minimum Bidding:</strong> N{{ number_format($product->minimum_bidding) }}</p>
                        @can('isSuperAdmin', User::class)
                            <form
                                action="{{ route('dashboard.products.status', ['reference' => $product->reference]) }}"
                                method="POST" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                @if ($product->active)
                                    <input type="hidden" name="status" value="0">
                                    <button type="submit" class="btn btn-light rounded">Deactivate</button>
                                @else
                                    <input type="hidden" name="status" value="1">
                                    <button type="submit" class="btn btn-success rounded">Activate</button>
                                @endif
                            </form>
                        @endcan

                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs for Specifications, Reviews, Bidding History, and Gallery -->
        <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active" id="specifications-tab" data-bs-toggle="tab" href="#specifications"
                   role="tab" aria-controls="specifications" aria-selected="true">Specifications</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="reviews-tab" data-bs-toggle="tab" href="#reviews" role="tab"
                   aria-controls="reviews" aria-selected="false">Reviews</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="bidding-history-tab" data-bs-toggle="tab" href="#bidding-history" role="tab"
                   aria-controls="bidding-history" aria-selected="false">Bidding History</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="gallery-tab" data-bs-toggle="tab" href="#gallery" role="tab"
                   aria-controls="gallery" aria-selected="false">Gallery</a>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="specifications" role="tabpanel"
                 aria-labelledby="specifications-tab">
                <div class="card mb-4">
                    <div class="card-body">
                        @if(!$specs)
                            <p>No specifications yet.</p>
                        @else
                            <ul>
                                @foreach($specs as $key => $value)
                                    <li><strong>{{ ucfirst($key) }}:</strong> {{ $value }}</li>
                                @endforeach
                            </ul>
                        @endif

                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Reviews</h5>
                    </div>
                    <div class="card-body">
                        @if ($reviews->isEmpty())
                            <p>No reviews yet.</p>
                        @else
                            @foreach($reviews as $review)
                                <div class="review-item mb-3">
                                    <strong>{{ $review->name }} ({{ $review->email }})</strong>
                                    <div class="rating">Rating: {{ $review->rating }} / 5</div>
                                    <p>{{ $review->comment }}</p>
                                    <form action="{{ route('dashboard.products.reviews.destroy', $review->reference) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this review?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            @endforeach

                            <!-- Custom Pagination for Reviews -->
                            <div class="d-flex justify-content-center mt-4 mb-3">
                                <ul class="pagination mb-0">
                                    <li class="page-item {{ $reviews->currentPage() == 1 ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $reviews->previousPageUrl() }}"
                                           aria-label="Previous">Prev</a>
                                    </li>

                                    @for ($page = 1; $page <= $reviews->lastPage(); $page++)
                                        <li class="page-item {{ $reviews->currentPage() == $page ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $reviews->url($page) }}">{{ $page }}</a>
                                        </li>
                                    @endfor

                                    <li class="page-item {{ $reviews->currentPage() == $reviews->lastPage() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $reviews->nextPageUrl() }}"
                                           aria-label="Next">Next</a>
                                    </li>
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="bidding-history" role="tabpanel" aria-labelledby="bidding-history-tab">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Bidding History</h5>
                    </div>
                    <div class="card-body">
                        @if ($biddings->isEmpty())
                            <p>No bidding history available.</p>
                        @else
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Phone</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($biddings as $bidding)
                                    <tr>
                                        <td>{{ $bidding->bidder->name ?? "No Name" }}</td>
                                        <td>{{ $bidding->bidder->phone}}</td>
                                        <td>N{{ number_format($bidding->amount) }}</td>
                                        <td>{{ $bidding->created_at->format('d-m-Y') }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                            <!-- Custom Pagination for Biddings -->
                            <div class="d-flex justify-content-center mt-4 mb-3">
                                <ul class="pagination mb-0">
                                    <li class="page-item {{ $biddings->currentPage() == 1 ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $biddings->previousPageUrl() }}"
                                           aria-label="Previous">Prev</a>
                                    </li>

                                    @for ($page = 1; $page <= $biddings->lastPage(); $page++)
                                        <li class="page-item {{ $biddings->currentPage() == $page ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $biddings->url($page) }}">{{ $page }}</a>
                                        </li>
                                    @endfor

                                    <li class="page-item {{ $biddings->currentPage() == $biddings->lastPage() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $biddings->nextPageUrl() }}" aria-label="Next">Next</a>
                                    </li>
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="gallery" role="tabpanel" aria-labelledby="gallery-tab">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Gallery</h5>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#uploadModal">Upload Images
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @if($product->other_images)
                                @foreach($product->other_images as $image)
                                    <div class="col mt-4">
                                        <div
                                            class="card work-container work-modern position-relative overflow-hidden shadow rounded border-0">
                                            <div class="card-body p-0">
                                                <a href="{{$image}}" class="lightbox d-inline-block" title="">
                                                    <img src="{{$image}}" class="img-fluid rounded" alt="work-image">
                                                </a>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                @endforeach
                            @else
                                <p>No other images found.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal for Uploading Images -->
        <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="uploadModalLabel">Upload Images</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('dashboard.products.images.store', ['reference' => $product->reference]) }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="images" class="form-label">Select Images (Max 10)</label>
                                <input type="file" class="form-control" id="images" name="images[]" multiple
                                       accept="image/*" required>
                                <small class="form-text text-muted">You can upload multiple images at once.</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
