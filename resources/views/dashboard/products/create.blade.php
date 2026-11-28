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
                            <form id="productForm" action="#" method="post" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    <div class="mb-3 col-4">
                                        <label for="title" class="form-label">Product Title</label>
                                        <input type="text" class="form-control" id="title" name="product_title" value="{{ old('product_title') }}">
                                        @error('product_title')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-4">
                                        <label for="title" class="form-label">Brand</label>
                                        <input type="text" class="form-control" id="title" name="product_brand" value="{{ old('product_brand') }}">
                                        @error('product_brand')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-4">
                                        <label for="title" class="form-label">Model</label>
                                        <input type="text" class="form-control" id="title" name="product_model" value="{{ old('product_model') }}">
                                        @error('product_model')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Category Field -->
                                    <div class="mb-3 col-6">
                                        <label for="category" class="form-label">Category</label>
                                        <select class="form-select" id="category" name="product_category">
                                            <option>Select</option>
                                            @foreach($categories as $category)
                                                <option value="{{$category['reference']}}">{{ ucfirst($category['name']) }}</option>
                                            @endforeach
                                        </select>
                                        @error('product_category')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Sub Category Field (Dynamically Populated) -->
                                    <div class="mb-3 col-6">
                                        <label for="sub-category" class="form-label">Sub Category</label>
                                        <select class="form-select" id="sub-category" name="product_sub_category">
                                            <option>Select</option>
                                        </select>
                                        @error('product_sub_category')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Features Field -->
                                    <div class="mb-3 col-12">
                                        <label for="feature" class="form-label">Features</label>
                                        <input type="text" class="form-control" id="feature" placeholder="Enter a feature">
                                        <button type="button" class="btn btn-secondary btn-sm mt-2" onclick="addFeature()">Add Feature</button>
                                    </div>

                                    <!-- Features Table -->
                                    <div class="mb-3 col-12">
                                        <h6>Features</h6>
                                        <table class="table">
                                            <thead>
                                            <tr>
                                                <th>Feature</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody id="featuresTableBody"></tbody>
                                        </table>
                                    </div>

                                    <!-- Hidden Input Field to Store Features -->
                                    <input type="hidden" name="features" id="featuresField" value="[]">

                                    <!-- Delivery to All Field -->
                                    <div class="mb-3 col-6">
                                        <label for="delivery_to_all" class="form-label">Delivery to All?</label>
                                        <select class="form-select" id="delivery_to_all" name="delivery_to_all" onchange="toggleStateSelection()">
                                            <option value="0">No</option>
                                            <option value="1">Yes</option>
                                        </select>
                                        @error('delivery_to_all')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- State Selection Field (Shown when "No" is selected) -->
                                    <div class="mb-3 col-6" id="stateSelection" style="display: none;">
                                        <label for="states" class="form-label">Select Delivery States</label>
                                        <select class="form-select" id="states" name="delivery_states[]" multiple>
                                            @foreach($states as $state)
                                                <option value="{{$state}}">{{ucfirst($state)}}</option>
                                            @endforeach
                                        </select>
                                        @error('delivery_states')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Color Field -->
                                    <div class="mb-3 col-12">
                                        <label for="color" class="form-label">Color</label>
                                        <input type="text" class="form-control" id="color" placeholder="Enter color">
                                        <input type="number" class="form-control mt-2" id="colorQuantity" placeholder="Quantity">
                                        <button type="button" class="btn btn-secondary btn-sm mt-2" onclick="addColor()">Add Color</button>
                                    </div>

                                    <!-- Colors Table -->
                                    <div class="mb-3 col-12">
                                        <h6>Selected Colors</h6>
                                        <table class="table">
                                            <thead>
                                            <tr>
                                                <th>Color</th>
                                                <th>Quantity</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody id="colorsTableBody"></tbody>
                                        </table>
                                    </div>

                                    <div class="mb-3 col-12">
                                        <label for="product_description" class="form-label">Full Description</label>
                                        <textarea class="form-control" id="product_description" rows="4" name="product_description" placeholder="Say something about this product...">{{ old('product_description') }}</textarea>
                                        @error('product_description')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-3">
                                        <label for="amount" class="form-label">Regular Price (N)</label>
                                        <input type="number" class="form-control" id="amount" name="product_price" value="{{ old('product_price') }}">
                                        @error('product_price')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-3">
                                        <label for="product_quantity" class="form-label">Quantity in Stock</label>
                                        <input type="number" class="form-control" id="product_quantity" name="product_quantity" value="{{ old('product_quantity', 1) }}">
                                        @error('product_quantity')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-3">
                                        <label for="bidding_status" class="form-label">Open for Bidding</label>
                                        <select class="form-select" id="bidding_status" name="for_bidding" onchange="openBidding()">
                                            <option value="0">No</option>
                                            <option value="1">Yes</option>
                                        </select>
                                        @error('for_bidding')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-3" style="display: none" id="bidding_price">
                                        <label for="minimum_bidding" class="form-label">Minimum Bidding Price (N)</label>
                                        <input type="number" class="form-control" id="minimum_bidding" name="minimum_bidding" value="{{ old('minimum_bidding', 0) }}">
                                        @error('minimum_bidding')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-6">
                                        <label for="featured_product" class="form-label">Featured Product?</label>
                                        <select class="form-select" id="featured_product" name="featured_product">
                                            <option value="0">No</option>
                                            <option value="1">Yes</option>
                                        </select>
                                        @error('featured_product')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-6">
                                        <label for="product_state" class="form-label">Product State</label>
                                        <select class="form-select" id="product_state" name="product_state">
                                            @foreach($states as $state)
                                                <option value="{{$state}}">{{ucfirst($state)}}</option>
                                            @endforeach
                                        </select>
                                        @error('product_state')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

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

                                    <input type="hidden" id="croppedImageData" name="product_cropped_image_data">

                                    <div id="specificationFieldsContainer" class="row mb-3"></div>

                                    <div class="mb-3 col-12">
                                        <button type="button" class="btn btn-secondary btn-sm" onclick="addSpecificationField()">Add Specification</button>
                                    </div>

                                </div>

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
                                        <tbody id="specificationTableBody"></tbody>
                                    </table>
                                </div>

                                <button type="submit" class="btn btn-primary mt-4">Save Product</button>
                            </form>

                            <!-- End Product Form -->

                        </div>
                    </div>
                </div><!--end col-->

            </div><!--end row-->

        </div>
    </div><!--end container-->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"
            integrity="sha512-9KkIqdfN7ipEW6B6k+Aq20PV31bjODg4AA52W+tYtAE0jE0kMx49bjJ3FgvS56wzmyfMUHbQ4Km2b7l9+Y/+Eg=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" />

    <script>

        let featuresArray = [];

        document.getElementById('category').addEventListener('change', function() {
            const categoryReference = this.value;
            const subCategorySelect = document.getElementById('sub-category');
            subCategorySelect.innerHTML = '<option>Select</option>';

            if (categoryReference) {
                fetch(`/product/${categoryReference}/sub-categories`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(subCategory => {
                            const option = new Option(subCategory.name, subCategory.reference);
                            subCategorySelect.add(option);
                        });
                    })
                    .catch(error => console.error('Error fetching subcategories:', error));
            }
        });

        let cropper;

        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const reader = new FileReader();
            reader.onload = function(event) {
                const croppedImage = document.getElementById('croppedImage');
                croppedImage.src = event.target.result;
                croppedImage.style.display = file ? 'block' : 'none';
                cropper?.destroy();
                cropper = new Cropper(croppedImage, {
                    aspectRatio: 1,
                    viewMode: 2,
                    crop: convertAndLogCroppedImage
                });
            };
            reader.readAsDataURL(file);
        });

        function convertAndLogCroppedImage() {
            document.getElementById('croppedImageData').value = cropper.getCroppedCanvas().toDataURL('image/jpeg');
        }

        function addValueToForm(name, value) {
            ['specification_name[]', 'specification_value[]'].forEach((field, i) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = field;
                input.value = i === 0 ? name : value;
                document.getElementById('productForm').appendChild(input);
            });
        }

        function addSpecificationField() {
            const container = document.getElementById('specificationFieldsContainer');
            const [specNameValue, specValue] = ['specification_name', 'specification_value'].map(id => document.getElementById(id));

            if (specNameValue?.value && specValue?.value) {
                const specificationTableBody = document.getElementById('specificationTableBody');
                const row = document.createElement('tr');
                row.innerHTML = `<td>${specNameValue.value}</td><td>${specValue.value}</td><td><button class="btn btn-danger btn-sm" onclick="removeRow(this)">Delete</button></td>`;
                specificationTableBody.appendChild(row);

                addValueToForm(specNameValue.value, specValue.value);
                specNameValue.value = '';
                specValue.value = '';
            } else {
                container.insertAdjacentHTML('beforeend', `
                <div class="col-md-6">
                    <input type="text" class="form-control mb-2 col-5" placeholder="Specification Name" id="specification_name">
                    <input type="text" class="form-control mb-2 col-5" placeholder="Specification Value" id="specification_value">
                    <button type="button" class="btn btn-primary btn-sm mb-2 col-12" onclick="this.parentElement.remove()">Done Adding specifications</button>
                </div>
            `);
            }
        }

        function openBidding() {
            document.getElementById('bidding_price').style.display = document.getElementById('bidding_status').value === '1' ? 'block' : 'none';
        }

        function addFeature() {
            const featureInput = document.getElementById('feature');
            const feature = featureInput.value.trim();

            if (feature && !featuresArray.includes(feature)) {
                // Update the table
                const row = `
            <tr>
                <td>${feature}</td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm" onclick="deleteFeature(this, '${feature}')">Remove</button>
                </td>
            </tr>`;
                document.getElementById('featuresTableBody').insertAdjacentHTML('beforeend', row);

                // Update the array
                featuresArray.push(feature);
                updateFeaturesField();

                // Clear the input field
                featureInput.value = '';
            }
        }

        // Remove a feature from the table and the array
        function deleteFeature(button, feature) {
            // Remove the row from the table
            const row = button.closest('tr');
            row.remove();

            // Update the array
            featuresArray = featuresArray.filter(item => item !== feature);
            updateFeaturesField();
        }

        // Update the hidden input field with the current array
        function updateFeaturesField() {
            document.getElementById('featuresField').value = JSON.stringify(featuresArray);
        }

        // function addFeature() {
        //     const feature = document.getElementById('feature').value;
        //     if (feature) {
        //         const row = `<tr><td>${feature}</td><td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Remove</button></td></tr>`;
        //         document.getElementById('featuresTableBody').insertAdjacentHTML('beforeend', row);
        //         document.getElementById('feature').value = '';
        //     }
        // }

        function addColor() {
            const color = document.getElementById('color').value;
            const quantity = document.getElementById('colorQuantity').value;
            if (color && quantity) {
                const row = `<tr><td>${color}</td><td>${quantity}</td><td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Remove</button></td></tr>`;
                document.getElementById('colorsTableBody').insertAdjacentHTML('beforeend', row);
                document.getElementById('color').value = '';
                document.getElementById('colorQuantity').value = '';
            }
        }

        function removeRow(button) {
            button.closest('tr').remove();
        }

        function toggleStateSelection() {
            document.getElementById('stateSelection').style.display = document.getElementById('delivery_to_all').value === '0' ? 'block' : 'none';
        }
    </script>

</x-app-layout>
