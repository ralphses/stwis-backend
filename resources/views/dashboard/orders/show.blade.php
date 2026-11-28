<x-app-layout>

    <div class="container-fluid">
        <div class="layout-specing">
            <!-- Section Title (Reusable Component) -->
            @php
                function sectionTitle($title): string
                {
                    return "<div class='d-flex justify-content-between p-4 shadow rounded-top'>
                                <h6 class='fw-bold mb-0'>$title</h6>
                            </div>";
                }
            @endphp

                <!-- Order Details Section -->
            <div class="row mt-4">
                <div class="col-xl-12">
                    <div class="card border-0">
                        {!! sectionTitle('Order Details') !!}
                        <div class="table-responsive shadow rounded-bottom" data-simplebar>
                            <table class="table table-center bg-white mb-0">
                                <tbody>
                                <tr>
                                    <th class="border-bottom p-3">Order No:</th>
                                    <td class="p-3">{{ $order->order_no }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Order Type:</th>
                                    <td class="p-3">{{ $order->order_type }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Order Description:</th>
                                    <td class="p-3">{{ $order->description }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Order Source:</th>
                                    <td class="p-3">{{ $order->order_source }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Total Cost of Items:</th>
                                    <td class="p-3">N{{ number_format($order->total_price) }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Delivery Fee:</th>
                                    <td class="p-3">N{{ number_format($order->total_delivery_cost) }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Total Amount:</th>
                                    <td class="p-3">
                                        N{{ number_format($order->total_price + $order->total_delivery_cost) }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Order Status:</th>
                                    <td class="p-3">{{ $order->order_status }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Order Date:</th>
                                    <td class="p-3">{{ $order->created_at->format('l, j F, Y g:iA') }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Payment Status:</th>
                                    <td class="p-3">{{ $order->payment_status }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Shipping Address:</th>
                                    <td class="p-3">{{ $order->shipping_address }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Delivery Method:</th>
                                    <td class="p-3">{{ $order->delivery_method }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Processed By:</th>
                                    <td class="p-3">{{ $order->processedBy->name ?? "NOT PROCESSED" }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Details Section -->
            <div class="row mt-4">
                <div class="col-xl-12">
                    <div class="card border-0">
                        {!! sectionTitle('Customer Details') !!}
                        <div class="table-responsive shadow rounded-bottom" data-simplebar>
                            <table class="table table-center bg-white mb-0">
                                <tbody>
                                <tr>
                                    <th class="border-bottom p-3">Customer Name:</th>
                                    <td class="p-3">{{ $order->user->name }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Email:</th>
                                    <td class="p-3">{{ $order->user->email }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Phone Number:</th>
                                    <td class="p-3">{{ $order->user->phone }}</td>
                                </tr>
                                <tr>
                                    <th class="border-bottom p-3">Address:</th>
                                    <td class="p-3">{{ $order->user->address }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Process Order Button -->
            <div class="row mt-4">
                <div class="col-xl-12">
                    @can('isAdmin', \App\Models\User::class)
                        <div class="d-flex justify-content-center">
                            <form action="{{ route('dashboard.orders.process', ['reference' => $order->reference]) }}"
                                  method="POST">
                                @csrf
                                @if($order->order_status == "COMPLETED")
                                    <button type="submit" class="btn btn-primary">Mark Delivered</button>
                                @elseif($order->order_status == "DELIVERED")
                                    <button type="submit" class="btn btn-success disabled">Order already Delivered
                                    </button>
                                @elseif($order->order_status == "CANCELED")
                                    <button type="submit" class="btn btn-outline-danger disabled">Order Cancelled
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-secondary">Process Order</button>
                                @endif
                            </form>
                        </div>
                    @endcan

                    <!-- Back to Orders Button -->
                    <div class="d-flex justify-content-center mt-4 mb-3">
                        <a href="{{ route('dashboard.orders') }}" class="btn btn-outline-primary">Back to Orders</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
