@extends('layouts.admin')

@section('title', 'Proxel - Service Request')
@section('admin-active', 'service-requests')
@section('admin-heading', 'Service Request')
@section('admin-crumbs', 'Workspace | Service Request')

@section('content')
    @php
        $mediaPaths = $request->media_paths;
        $sentAt = $request->sent_at ?: $request->created_at;
        $dispatchValue = (string) old('dispatch', (string) $request->dispatch);
        $paymentStateValue = (string) old('payment_state', (string) $request->payment_state);
        $billedValue = (string) old('billed', (string) (int) $request->billed);

        $customerDetails = [
            'Name' => $request->name,
            'Email' => $request->email,
            'Phone' => $request->phone,
            'Address' => $request->address,
            'Apartment' => $request->apartment,
            'City' => $request->city,
            'Province' => $request->province,
            'Postal code' => $request->postal_code,
        ];

        $applianceDetails = [
            'Brand' => $request->brand,
            'Type' => $request->type,
            'Model number' => $request->model_number,
            'Serial number' => $request->serial_number,
            'Under warranty' => $request->warranty_under ? 'Yes' : 'No',
            'Warranty until' => optional($request->warranty_until)->format('M j, Y'),
        ];

    @endphp

    @push('styles')
        <link rel="stylesheet" href="{{ asset('adminator/vendor/photoswipe/photoswipe.css') }}">
        <link rel="stylesheet" href="{{ asset('adminator/custom/service-request-detail.css') }}">
    @endpush
    <div class="detail-shell">
        <section class="card detail-hero-card">
            <div>
                <a class="back-link" href="{{ route('admin.service_requests') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5M12 19l-7-7 7-7" />
                    </svg>
                    Back to requests
                </a>

                {{-- <span class="eyebrow">Service request</span> --}}
                <h1 class="detail-title">{{ $request->formatted_request_id }}</h1>

                <button type="button" class="print-btn no-print" onclick="window.print()">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                        <path d="M6 14h12v8H6z" />
                    </svg>
                    Print
                </button>

                <div class="detail-meta">
                    <span
                        class="type-badge {{ $request->request_kind === 'commercial' ? 'is-commercial' : 'is-residential' }}">
                        {{ ucfirst($request->request_kind ?? 'residential') }}
                    </span>
                    <span>{{ optional($sentAt)->format('M j, Y g:i A') ?: 'No sent date' }}</span>
                </div>
            </div>

            <div class="hero-contact">
                <strong>{{ $request->name ?: 'Unknown customer' }}</strong>

                @if (filled($request->email))
                    <a href="mailto:{{ $request->email }}">{{ $request->email }}</a>
                @else
                    <span>No email</span>
                @endif

                @if (filled($request->phone))
                    <a href="tel:{{ $request->phone }}">{{ $request->phone }}</a>
                @else
                    <span>No phone</span>
                @endif
            </div>
        </section>

        @if (session('success'))
            <section class="card detail-card detail-alert">
                {{ session('success') }}
            </section>
        @endif

        <section class="card detail-card no-print">
            <div class="card-title-wrap">
                <span class="eyebrow">Admin</span>
                <h2 class="card-title">Update request status</h2>
            </div>

            <form class="status-form" method="POST" action="{{ route('admin.service_request.update', $request) }}">
                @csrf
                @method('PATCH')

                <div class="status-grid">
                    <label class="status-field">
                        <span>Dispatch to</span>
                        <select class="form-control" name="dispatch">
                            <option value="">Unassigned</option>
                            @foreach ($dispatchUsers ?? [] as $user)
                                <option value="{{ $user->id }}" @selected($dispatchValue === (string) $user->id || $dispatchValue === $user->name)>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('dispatch')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="status-field">
                        <span>Payment state</span>
                        <select name="payment_state" required>
                            <option value="1" @selected($paymentStateValue === '1')>Paid</option>
                            <option value="0" @selected($paymentStateValue === '0')>Unpaid</option>
                        </select>
                        @error('payment_state')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="status-field">
                        <span>Billed</span>
                        <select name="billed" required>
                            <option value="1" @selected($billedValue === '1')>Yes</option>
                            <option value="0" @selected($billedValue === '0')>No</option>
                        </select>
                        @error('billed')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>
                </div>

                <div class="status-actions">
                    <button class="status-save" type="submit">Save changes</button>
                </div>
            </form>
        </section>

        <section class="detail-grid">
            <article class="card detail-card">
                <div class="card-title-wrap">
                    <span class="eyebrow">Customer</span>
                    <h2 class="card-title">Contact & address</h2>
                </div>

                <dl class="detail-list">
                    @foreach ($customerDetails as $label => $value)
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ filled($value) ? $value : '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </article>

            <article class="card detail-card">
                <div class="card-title-wrap">
                    <span class="eyebrow">Appliance</span>
                    <h2 class="card-title">Product details</h2>
                </div>

                <dl class="detail-list">
                    @foreach ($applianceDetails as $label => $value)
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ filled($value) ? $value : '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </article>
        </section>

        <section class="card detail-card">
            <div class="card-title-wrap">
                <span class="eyebrow">Problem</span>
                <h2 class="card-title">Description</h2>
            </div>

            <div class="problem-box">
                {{ filled($request->problem_desc) ? $request->problem_desc : 'No problem description was provided.' }}
            </div>
        </section>

        <section class="card detail-card no-print">
            <div class="card-title-wrap">
                <span class="eyebrow">Uploads</span>
                <h2 class="card-title">Media files</h2>
            </div>

            @if (empty($mediaPaths))
                <div class="empty-panel">No media files were uploaded for this request.</div>
            @else
                <div class="media-grid" id="serviceRequestGallery">
                    @foreach ($mediaPaths as $path)
                        @php
                            $url = route('storage.public', ['path' => $path]);
                            $extension = Str::lower(pathinfo($path, PATHINFO_EXTENSION));
                            $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'], true);
                            $isVideo = in_array($extension, ['mp4', 'webm', 'avi', 'mov', 'm4v'], true);
                        @endphp

                        @if ($isImage)
                            @php
                                $absolutePath = \Illuminate\Support\Facades\Storage::disk('public')->path($path);
                                $dimensions = is_file($absolutePath) ? @getimagesize($absolutePath) : false;
                                $imageWidth = $dimensions[0] ?? 1600;
                                $imageHeight = $dimensions[1] ?? 1200;
                            @endphp

                            <a class="media-item is-link" href="{{ $url }}" data-pswp-src="{{ $url }}"
                                data-pswp-width="{{ $imageWidth }}" data-pswp-height="{{ $imageHeight }}">
                                <img src="{{ $url }}"
                                    alt="Uploaded media for {{ $request->formatted_request_id }}" loading="lazy">
                                <span>{{ basename($path) }}</span>
                            </a>
                        @elseif ($isVideo)
                            <a class="media-item is-link" href="{{ $url }}" target="_blank" rel="noopener">
                                <video src="{{ $url }}" muted playsinline preload="metadata"></video>
                                <span>{{ basename($path) }}</span>
                            </a>
                        @else
                            <a class="media-item is-link" href="{{ $url }}" target="_blank" rel="noopener">
                                <div class="file-preview">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <path d="M14 2v6h6" />
                                    </svg>
                                </div>
                                <span>{{ basename($path) }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    @if (false && !empty($mediaPaths))
        <div class="gallery-modal" id="mediaGallery" aria-hidden="true">
            <div class="gallery-backdrop" data-gallery-close></div>

            <div class="gallery-panel" role="dialog" aria-modal="true" aria-labelledby="galleryTitle">
                <div class="gallery-head">
                    <div>
                        <span class="eyebrow">Attachment preview</span>
                        <h2 id="galleryTitle">Media file</h2>
                    </div>

                    <div class="gallery-actions">
                        <a class="gallery-open" id="galleryOpenOriginal" href="#" target="_blank" rel="noopener">
                            Open file
                        </a>

                        <button type="button" class="gallery-close" data-gallery-close aria-label="Close gallery">
                            <svg viewBox="0 0 24 24">
                                <path d="M18 6 6 18M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="gallery-stage">
                    <button type="button" class="gallery-nav is-prev" id="galleryPrev"
                        aria-label="Previous attachment">
                        <svg viewBox="0 0 24 24">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </button>

                    <div class="gallery-preview" id="galleryPreview"></div>

                    <button type="button" class="gallery-nav is-next" id="galleryNext" aria-label="Next attachment">
                        <svg viewBox="0 0 24 24">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                </div>

                <div class="gallery-foot">
                    <div class="gallery-counter" id="galleryCounter"></div>

                    <div class="gallery-thumbs" id="galleryThumbs">
                        @foreach ($mediaPaths as $path)
                            @php
                                $url = route('storage.public', ['path' => $path]);
                                $extension = Str::lower(pathinfo($path, PATHINFO_EXTENSION));
                                $isImage = in_array(
                                    $extension,
                                    ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'],
                                    true,
                                );
                                $isVideo = in_array($extension, ['mp4', 'webm', 'avi', 'mov', 'm4v'], true);
                            @endphp

                            <button type="button" class="gallery-thumb" data-gallery-thumb="{{ $loop->index }}">
                                @if ($isImage)
                                    <img src="{{ $url }}" alt="" loading="lazy">
                                @elseif ($isVideo)
                                    <span class="thumb-icon">▶</span>
                                @else
                                    <span class="thumb-icon">FILE</span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script type="module" src="{{ asset('adminator/custom/service-request-detail.js') }}"></script>
@endpush
