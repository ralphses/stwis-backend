<x-app-layout>
    <section class="content-main">
        <div class="content-header mb-4">
            <div>
                <h2 class="content-title card-title">View Product Category</h2>
                <p class="text-muted">Details of the selected product category and its subcategories.</p>
            </div>
            <!-- Edit Category Button -->
            <div>
                <a href="{{ route('dashboard.products', ['category' => $category->reference]) }}" class="btn btn-primary">View Products</a>

            </div>
            @if($category->name !== 'Others')
                <div>
                    <a href="{{ route('dashboard.products.category.update', ['reference' => $category->reference]) }}" class="btn btn-primary">Edit Category</a>
                </div>
            @endif
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <!-- Display Category Name -->
                <div class="mb-3">
                    <h5>Category Name</h5>
                    <p>{{ $category->name }}</p>
                </div>

                <!-- Display Category Description -->
                <div class="mb-3">
                    <h5>Category Description</h5>
                    <p>{{ $category->description }}</p>
                </div>

                <!-- Display Category Image -->
                <div class="mb-3">
                    <h5>Category Image</h5>
                    @if($category->image)
                        <img src="{{ asset($category->image) }}" alt="Category Image" class="img-fluid" style="max-width: 150px;">
                    @else
                        <p class="text-muted">No image available for this category.</p>
                    @endif
                </div>

                <!-- Subcategory Table -->
                <div class="mb-3">
                    <h5>Subcategories</h5>
                    @if($category->subCategories->isEmpty())
                        <p class="text-muted">No sub-categories available for this category.</p>
                    @else
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($category->subCategories as $subcategory)
                                <tr>
                                    <td>{{ $subcategory->name }}</td>
                                    <td>{{ $subcategory->description }}</td>
                                    <td>
                                        <a href="{{ route('dashboard.products', ['subcategory' => $subcategory->reference]) }}" class="btn btn-primary btn-sm">
                                            Products
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>


                <!-- Back Button -->
                <div class="mt-4">
                    <a href="{{ route('dashboard.products.category') }}" class="btn btn-secondary">Back to Categories</a>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
