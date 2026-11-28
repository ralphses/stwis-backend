@if(session('success') || session('error'))
    <!-- Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header
                        @if(session('success')) bg-success text-white @elseif(session('error')) bg-danger text-white @endif">
                    <h5 class="modal-title" id="statusModalLabel">
                        @if(session('success')) Success @elseif(session('error')) Error @endif
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if(session('success'))
                        <p>{{ session('success') }}</p>
                    @elseif(session('error'))
                        <p>{{ session('error') }}</p>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Trigger the modal automatically on page load -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const statusModal = new bootstrap.Modal(document.getElementById('statusModal'));
            statusModal.show();
        });
    </script>
@endif
