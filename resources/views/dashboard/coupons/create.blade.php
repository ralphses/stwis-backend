<x-app-layout>
    <section class="content-main">
        <div class="content-header mb-4">
            <div>
                <h2 class="content-title card-title">Create New Coupon</h2>
                <p class="text-muted">Add a new coupon code with specified details.</p>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form action="{{ route('dashboard.coupons.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="code" class="form-label">Coupon Code</label>
                        <input type="text" class="form-control" id="code" name="code" placeholder="Enter coupon code" required>
                    </div>

                    <div class="mb-3">
                        <label for="rate" class="form-label">Discount Rate (%)</label>
                        <input type="number" class="form-control" id="rate" name="rate" min="1" max="100" placeholder="Enter discount rate" required>
                    </div>

                    <div class="mb-3">
                        <label for="available_slots" class="form-label">Available Slots</label>
                        <input type="number" class="form-control" id="available_slots" name="available_slots" min="1" placeholder="Enter available slots" required>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="ACTIVE">Active</option>
                            <option value="INACTIVE">Inactive</option>
                        </select>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Create Coupon</button>
                        <a href="{{ route('dashboard.coupons') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
