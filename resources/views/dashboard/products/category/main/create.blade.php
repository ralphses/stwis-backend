<x-app-layout>
    <section class="content-main">
        <div class="content-header mb-4">
            <div>
                <h2 class="content-title card-title">Create New Product Category</h2>
                <p class="text-muted">Add a new product category with specified details. Optionally, add subcategories.</p>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form action="{{ route('dashboard.products.category.create') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Category Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter category name" maxlength="50" required oninput="updateCharCount('name', 50, 'nameCounter')">
                        <small class="text-muted" id="nameCounter">0/50 characters</small>
                    </div>

                    <!-- Category Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Category Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter category description" maxlength="200" required oninput="updateCharCount('description', 200, 'descriptionCounter')"></textarea>
                        <small class="text-muted" id="descriptionCounter">0/200 characters</small>
                    </div>

                    <!-- Category Image -->
                    <div class="mb-3">
                        <label for="image" class="form-label">Category Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">Upload an image for the product category (optional).</small>
                    </div>

                    <!-- Add Subcategory Button -->
                    <div class="mb-3">
                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addSubcategoryModal">
                            Add Subcategory
                        </button>
                    </div>

                    <!-- Subcategory Table -->
                    <div class="mb-3">
                        <h5 class="mb-3">Subcategories</h5>
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody id="subcategoryTable">
                            <!-- Subcategories will be appended here dynamically -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Submit and Cancel Buttons -->
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Create Category</button>
                        <a href="{{ route('dashboard.products.category') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Add Subcategory Modal -->
    <div class="modal fade" id="addSubcategoryModal" tabindex="-1" aria-labelledby="addSubcategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addSubcategoryModalLabel">Add New Subcategory</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Subcategory Name -->
                    <div class="mb-3">
                        <label for="subcategoryName" class="form-label">Subcategory Name</label>
                        <input type="text" class="form-control" id="subcategoryName" placeholder="Enter subcategory name" maxlength="50" oninput="updateCharCount('subcategoryName', 50, 'subcategoryNameCounter')">
                        <small class="text-muted" id="subcategoryNameCounter">0/50 characters</small>
                    </div>

                    <!-- Subcategory Description -->
                    <div class="mb-3">
                        <label for="subcategoryDescription" class="form-label">Subcategory Description</label>
                        <textarea class="form-control" id="subcategoryDescription" rows="3" placeholder="Enter subcategory description" maxlength="200" oninput="updateCharCount('subcategoryDescription', 200, 'subcategoryDescriptionCounter')"></textarea>
                        <small class="text-muted" id="subcategoryDescriptionCounter">0/200 characters</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="addSubcategory()">Add Subcategory</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript to handle character counting and subcategory addition -->
    <script>
        function updateCharCount(fieldId, maxChars, counterId) {
            const field = document.getElementById(fieldId);
            const counter = document.getElementById(counterId);
            const charCount = field.value.length;
            counter.textContent = `${charCount}/${maxChars} characters`;
        }

        function addSubcategory() {
            // Get subcategory name and description
            const name = document.getElementById('subcategoryName').value;
            const description = document.getElementById('subcategoryDescription').value;

            // Check if both fields are filled
            if (name.trim() === '' || description.trim() === '') {
                alert('Please fill in both the name and description.');
                return;
            }

            // Add new row to the subcategory table
            const table = document.getElementById('subcategoryTable');
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><input type="hidden" name="subcategories[name][]" value="${name}">${name}</td>
                <td><input type="hidden" name="subcategories[description][]" value="${description}">${description}</td>
                <td><button type="button" class="btn btn-danger btn-sm" onclick="removeSubcategory(this)">Remove</button></td>
            `;
            table.appendChild(row);

            // Clear modal fields and close modal
            document.getElementById('subcategoryName').value = '';
            document.getElementById('subcategoryDescription').value = '';
            updateCharCount('subcategoryName', 50, 'subcategoryNameCounter');
            updateCharCount('subcategoryDescription', 200, 'subcategoryDescriptionCounter');

            const myModalEl = document.getElementById('addSubcategoryModal');
            const modal = bootstrap.Modal.getInstance(myModalEl);
            modal.hide();
        }

        function removeSubcategory(button) {
            // Remove the row containing this button
            const row = button.closest('tr');
            row.remove();
        }
    </script>
</x-app-layout>
