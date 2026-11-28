<x-app-layout>
    <div class="container-fluid">
        <div class="layout-specing">
            <div class="row">
                <div class="col-xl-12 mt-4">
                    <div class="card border-0">
                        <div class="p-4 shadow rounded-top">
                            <h6 class="fw-bold mb-4">Add New Product</h6>

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @elseif (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <!-- Product Form -->
                            <form id="productForm" action="{{ route("dashboard.products.update", $product->reference) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method("PUT")

                                <div class="row">
                                    <!-- Product Title -->
                                    <div class="mb-3 col-6">
                                        <label for="title" class="form-label">Product Title</label>
                                        <input type="text" class="form-control" id="title" name="product_title" value="{{ old('product_title', $product->title ?? '') }}">
                                        @error('product_title')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Category -->
                                    <div class="mb-3 col-6">
                                        <label for="category" class="form-label">Category</label>
                                        <select class="form-select" id="category" name="product_category">
                                            <option>Select</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category['reference'] }}" {{ (old('product_category', $product->category->reference ?? '') == strtoupper($category['name'])) ? 'selected' : '' }}>{{ ucfirst($category['name']) }}</option>
                                            @endforeach
                                        </select>
                                        @error('product_category')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Full Description -->
                                    <div class="mb-3 col-12">
                                        <label for="product_description" class="form-label">Full Description</label>
                                        <textarea class="form-control" id="product_description" rows="4" name="product_description" placeholder="Say something about this product...">{{ old('product_description', $product->description ?? '') }}</textarea>
                                        @error('product_description')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Regular Price -->
                                    <div class="mb-3 col-3">
                                        <label for="amount" class="form-label">Regular Price (N)</label>
                                        <input type="number" class="form-control" id="amount" name="product_price" value="{{ old('product_price', $product->price ?? '') }}">
                                        @error('product_price')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Quantity in Stock -->
                                    <div class="mb-3 col-3">
                                        <label for="product_quantity" class="form-label">Quantity in Stock</label>
                                        <input type="number" class="form-control" id="product_quantity" name="product_quantity" value="{{ old('product_quantity', $product->quantity ?? 1) }}">
                                        @error('product_quantity')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Open for Bidding -->
                                    <div class="mb-3 col-3">
                                        <label for="bidding_status" class="form-label">Open for Bidding</label>
                                        <select class="form-select" id="bidding_status" name="for_bidding" onchange="openBidding()">
                                            <option value="0" {{ $product->bidding == 0 ? 'selected' : '' }}>No</option>
                                            <option value="1" {{ $product->bidding == 1 ? 'selected' : '' }}>Yes</option>
                                        </select>
                                        @error('for_bidding')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Minimum Bidding Price -->
                                    <div class="mb-3 col-3" style="display: {{ (old('for_bidding', $product->bidding ?? 0) == 1) ? 'block' : 'none' }}" id="bidding_price">
                                        <label for="minimum_bidding" class="form-label">Minimum Bidding Price (N)</label>
                                        <input type="number" class="form-control" id="minimum_bidding" name="minimum_bidding" value="{{ old('minimum_bidding', $product->minimum_bidding ?? 0) }}">
                                        @error('minimum_bidding')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Featured Product -->
                                    <div class="mb-3 col-6">
                                        <label for="featured_product" class="form-label">Featured Product?</label>
                                        <select class="form-select" id="featured_product" name="featured_product">
                                            <option value="0" {{ (old('featured_product', $product->featured ?? 0) == 0) ? 'selected' : '' }}>No</option>
                                            <option value="1" {{ (old('featured_product', $product->featured ?? 0) == 1) ? 'selected' : '' }}>Yes</option>
                                        </select>
                                        @error('featured_product')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Product State -->
                                    <div class="mb-3 col-6">
                                        <label for="product_state" class="form-label">Product State</label>
                                        <select class="form-select" id="product_state" name="product_state">
                                            @foreach($states as $state)
                                                <option value="{{ $state }}" {{ (old('product_state', $product->state ?? '') == $state) ? 'selected' : '' }}>{{ ucfirst($state) }}</option>
                                            @endforeach
                                        </select>
                                        @error('product_state')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Image Upload -->
                                    <div class="mb-3 col-12">
                                        <label for="image" class="form-label">Upload Image</label>

                                        <input type="file" class="form-control" id="image" name="product_image" accept="image/*">
                                        <small class="text-muted">Please upload an image (jpeg, jpg, png)</small>
                                        @error('product_image')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                        <div class="mt-3">
                                            <img id="croppedImage" class="img-fluid" alt="Cropped Image" style="display: none;">
                                        </div>
                                    </div>

                                    <!-- Hidden Cropped Image Data -->
                                    <input type="hidden" id="croppedImageData" name="product_cropped_image_data">

                                    <!-- Specifications Section -->
                                    <div id="specificationFieldsContainer" class="row mb-3"></div>

                                    <div class="mb-3 col-12">
                                        <button type="button" class="btn btn-secondary btn-sm" onclick="addSpecificationField()">Add Specification</button>
                                    </div>
                                </div>

                                <!-- Specifications Table -->
                                <div class="mt-4">
                                    <h6 class="fw-bold mb-3">Specifications</h6>
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Value</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody id="specificationTableBody">
                                        @foreach ($specifications as $name => $value)
                                            <tr>
                                                <td>{{ $name }}</td>
                                                <td>{{ $value }}</td>
                                                <td>
                                                    <button class="btn btn-danger btn-sm" onclick="deleteSpecification(this)"
                                                            data-spec-id="{{ $name }}">Delete</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <button type="submit" class="btn btn-primary mt-4">Update Product</button>
                            </form>
                            <!-- End Product Form -->
                        </div>
                    </div>
                </div><!--end col-->
            </div><!--end row-->
        </div>
    </div><!--end container-->

    <!-- Cropper JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"
            integrity="sha512-9KkIqdfN7ipEW6B6k+Aq20PV31bjODg4AA52W+tYtAE0jE0kMx49bjJ3FgvS56wzmyfMUHbQ4Km2b7l9+Y/+Eg=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" />

    <script>
        let cropper;

        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('croppedImage').src = event.target.result;
                document.getElementById('croppedImage').style.display = file ? 'block' : 'none';
                if (cropper) {
                    cropper.destroy();
                }
                cropper = new Cropper(document.getElementById('croppedImage'), {
                    aspectRatio: 1,
                    viewMode: 2,
                    crop: function(event) {
                        convertAndLogCroppedImage();
                    }
                });
            };
            reader.readAsDataURL(file);
        });

        function convertAndLogCroppedImage() {
            document.getElementById('croppedImageData').value = cropper.getCroppedCanvas().toDataURL('image/jpeg');
        }

        function dataURLtoBlob(dataURL) {
            const arr = dataURL.split(',');
            const mime = arr[0].match(/:(.*?);/)[1];
            const b64 = atob(arr[1]);
            let n = b64.length;
            const u8arr = new Uint8Array(n);
            while (n--) {
                u8arr[n] = b64.charCodeAt(n);
            }
            return new Blob([u8arr], {
                type: mime
            });
        }

        function addValueToForm(specNameValueData, specValueData) {
            let form = document.getElementById('productForm');

            let name = document.createElement('input');
            name.style.display = "none";
            name.name = "specification_name[]";
            name.value = specNameValueData;

            let value = document.createElement('input');
            value.style.display = "none";
            value.name = "specification_value[]";
            value.value = specValueData;

            form.append(name, value);
        }

        function addSpecificationField() {
            const container = document.getElementById('specificationFieldsContainer');

            let specNameValue = document.getElementById("specification_name");
            let specValue = document.getElementById("specification_value");

            if(specNameValue && specValue) {

                let specNameValueData = specNameValue.value;
                let specValueData = specValue.value;

                if(specValueData.length > 0 && specNameValueData.length > 0) {
                    let specificationTableBody = document.getElementById('specificationTableBody');
                    let tableRow = document.createElement('tr');
                    tableRow.id = `${specValueData}_${specNameValueData}`;

                    let tdName = document.createElement('td');
                    let tdValue = document.createElement('td');
                    let tdAction = document.createElement('td');

                    tdName.textContent = specNameValueData;
                    tdValue.textContent = specValueData;

                    let deleteBtn = document.createElement('button');
                    deleteBtn.className = "btn btn-danger btn-sm";
                    deleteBtn.textContent = "Delete";
                    deleteBtn.id = `${specValueData}_${specNameValueData}`;
                    deleteBtn.addEventListener('click', function() {
                        specificationTableBody.removeChild(tableRow);
                    });

                    tdAction.append(deleteBtn);

                    tableRow.append(tdName, tdValue, tdAction);

                    specificationTableBody.append(tableRow);

                    addValueToForm(specNameValueData, specValueData);

                    specNameValue.value = "";
                    specValue.value = "";
                }

            }
            else {

                let containerDiv = document.createElement('div');
                containerDiv.className = "col-md-6";

                // Create input fields for specification name and value
                const inputName = document.createElement('input');
                inputName.type = 'text';
                inputName.className = 'form-control mb-2 col-5';
                inputName.placeholder = 'Specification Name';
                inputName.name = 'specification_name';
                inputName.id = 'specification_name';

                const inputValue = document.createElement('input');
                inputValue.type = 'text';
                inputValue.className = 'form-control mb-2 col-5';
                inputValue.placeholder = 'Specification Value';
                inputValue.name = 'specification_value';
                inputValue.id = 'specification_value';

                // Create cancel button for each specification pair
                const cancelButton = document.createElement('button');
                cancelButton.type = 'button';
                cancelButton.className = 'btn btn-primary btn-sm mb-2 col-12';
                cancelButton.innerText = 'Done Adding specifications';
                cancelButton.addEventListener('click', function() {
                    container.removeChild(containerDiv);
                });

                containerDiv.append(inputName, inputValue, cancelButton);
                container.append(containerDiv);
            }

        }

        function openBidding() {
            const forBiddingSelect = document.getElementById('bidding_status');
            const minimumBidding = document.getElementById('bidding_price');

            if (forBiddingSelect.value === '1') {
                minimumBidding.style.display = 'block';
            } else {
                minimumBidding.style.display = 'none';
            }
        }

        function deleteSpecification(btn) {
            const row = btn.closest('tr');
            row.remove();
            // You can also remove the corresponding hidden inputs from the form here if needed.
        }
    </script>
</x-app-layout>
