<x-app-layout>
    <section class="content-main">
        <div class="content-header">
            <h2 class="content-title">Profile Settings</h2>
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

        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                {{ session('warning') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <section class="content-body p-xl-4">
                            <!-- View Previous Support Tickets Button -->
                            <div class="mb-4">
                                <a href="{{ route('dashboard.support') }}" class="btn btn-secondary">
                                    View Previous Support Tickets
                                </a>
                            </div>

                            <form method="POST" action="{{ route('dashboard.settings.support.store') }}"
                                  enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="row gx-3">
                                            <!-- Support Form Section -->
                                            <div class="col-lg-12 mt-4">
                                                <h4>Support Form</h4>
                                            </div>

                                            <!-- Name -->
                                            <div class="col-lg-6 mb-3">
                                                <label class="form-label">Name</label>
                                                <input
                                                    class="form-control @error('name') is-invalid @enderror"
                                                    type="text"
                                                    value="{{ auth()->user()->name }}"
                                                    placeholder="Your name"
                                                    disabled
                                                    required>
                                                @error('name')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Email -->
                                            <div class="col-lg-6 mb-3">
                                                <label class="form-label">Email</label>
                                                <input
                                                    class="form-control @error('email') is-invalid @enderror"
                                                    type="email"
                                                    name="email"
                                                    value="{{ auth()->user()->email }}"
                                                    placeholder="Your email"
                                                    disabled
                                                    required>
                                                @error('email')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Subject -->
                                            <div class="col-lg-12 mb-3">
                                                <label class="form-label">Subject</label>
                                                <input
                                                    class="form-control @error('subject') is-invalid @enderror"
                                                    type="text"
                                                    name="subject"
                                                    value="{{ old('subject') }}"
                                                    placeholder="Subject of your message"
                                                    required>
                                                @error('subject')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Department -->
                                            <div class="col-lg-6 mb-3">
                                                <label class="form-label">Department</label>
                                                <select
                                                    class="form-control @error('department') is-invalid @enderror"
                                                    name="department"
                                                    required>
                                                    <option value="" disabled selected>Select department</option>
                                                    @foreach($departments as $department)
                                                        <option
                                                            value="{{$department}}" {{ old('department') == $department ? 'selected' : '' }}>
                                                            {{ $department }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                                @error('department')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Priority -->
                                            <div class="col-lg-6 mb-3">
                                                <label class="form-label">Priority</label>
                                                <select
                                                    class="form-control @error('priority') is-invalid @enderror"
                                                    name="priority"
                                                    required>
                                                    <option value="" disabled selected>Select priority level</option>
                                                    @foreach($priorities as $priority)
                                                        <option
                                                            value="{{ $priority }}" {{ old('priority') == $priority ? 'selected' : '' }}>
                                                            {{ $priority }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('priority')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Message -->
                                            <div class="col-lg-12 mb-3">
                                                <label class="form-label">Message</label>
                                                <textarea
                                                    class="form-control @error('message') is-invalid @enderror"
                                                    name="message"
                                                    rows="5"
                                                    placeholder="Type your message here"
                                                    required>{{ old('message') }}</textarea>
                                                @error('message')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Attachment -->
                                            <div class="col-lg-12 mb-3">
                                                <label class="form-label">Attachment (Image Files)</label>
                                                <input
                                                    class="form-control @error('attachment') is-invalid @enderror"
                                                    type="file"
                                                    name="attachment"
                                                    accept="image/*">
                                                @error('attachment')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-primary" type="submit">Submit Support Request</button>
                            </form>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
