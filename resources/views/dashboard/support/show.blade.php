@php use App\Utils\Utils; @endphp
<x-app-layout>
    <section class="content-main">
        <div class="content-header">
            <h2 class="content-title">Customer Support</h2>
        </div>

        <!-- Session Messages -->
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

        <div class="card">
            <div class="card-body">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <section class="content-body p-xl-4">
                            <!-- Ticket Info Section -->
                            <div class="mb-4">
                                <h4>Ticket Number: #{{ $ticket->ticket_no }}</h4>
                                <p>Status:
                                    <span class="badge {{ $ticket->status == Utils::STATUS_ACTIVE ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($ticket->status) }}
                                    </span>
                                </p>
                            </div>

                            <!-- Close Ticket Button -->
                            @if ($ticket->status === Utils::STATUS_ACTIVE && auth()->user()->role === Utils::USER_ROLE_ADMIN)
                                <form method="POST" action="{{ route('dashboard.settings.support.close', ['reference' => $ticket->reference]) }}" class="mb-4">
                                    @csrf
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to close this ticket? This action cannot be undone.');">
                                        Close Ticket
                                    </button>
                                </form>
                            @endif

                            <!-- Messages Section -->
                            <div class="chat-box border rounded p-3 mb-4" style="height: 400px; overflow-y: auto;">
                                @foreach ($ticket->messages as $message)
                                    <div class="d-flex {{ $message->sender_id === auth()->id() ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                                        <div class="chat-message {{ $message->user_id === auth()->id() ? 'bg-primary text-white' : 'bg-light' }} p-3 rounded" style="max-width: 70%;">
                                            <p class="mb-1">{{ $message->message }}</p>
                                            @if ($message->image)
                                                <div class="mt-2">
                                                    <img src="{{ $message->image }}" alt="image" style="max-width: 70%; height: auto; border-radius: 5px; cursor: pointer;" onclick="showImageModal('{{ $message->image }}')">
                                                </div>
                                            @endif
                                            <small class="text-muted">{{ $message->created_at->format('d M Y, h:i A') }}</small>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- New Message Form -->
                            @if ($ticket->status === Utils::STATUS_ACTIVE || ($ticket->status === Utils::STATUS_CREATED && auth()->user()->role === Utils::USER_ROLE_ADMIN))
                                <form method="POST" action="{{ route('dashboard.support.message.store', ['reference' => $ticket->reference]) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <textarea class="form-control @error('message') is-invalid @enderror" name="message" rows="3" placeholder="Type your message here" required></textarea>
                                        @error('message')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Attachment (Image Files)</label>
                                        <input class="form-control @error('attachment') is-invalid @enderror" type="file" name="attachment" accept="image/*">
                                        @error('attachment')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <button class="btn btn-primary" type="submit">Send Message</button>
                                </form>
                            @else
                                <p class="text-muted">This ticket is closed and cannot receive new messages.</p>
                            @endif
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Image Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Attachment" style="width: 100%; height: auto; border-radius: 5px;">
                </div>
            </div>
        </div>
    </div>

    <!-- Close Ticket Modal -->
    <div class="modal fade" id="closeTicketModal" tabindex="-1" aria-labelledby="closeTicketModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="closeTicketModalLabel">Close Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to close this ticket? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <form method="POST" action="{{ route('dashboard.settings.support.close', ['reference' => $ticket->reference]) }}">
                        @csrf
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Close Ticket</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript to load image in modal -->
    <script>
        function showImageModal(imageSrc) {
            document.getElementById('modalImage').src = imageSrc;
            var imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
            imageModal.show();
        }
    </script>
</x-app-layout>
