@extends('layouts.app')

@section('title', __('service.page_title'))

@section('content')
    <div class="wizard-bg" style="background: url('https://proxel.ca/test/public/assets/images/Slider/IMG_9617.JPEG')">
        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-8">
                    <div class="wizard-card" style="border-top: 3px #f14f23 solid;">

                        <!-- Header -->
                        <div class="wizard-header">
                            <h2 data-i18n="service.header">{{ __('service.header') }}</h2>
                            @if (!session('submitted'))
                                <p data-i18n="service.subtext">{{ __('service.subtext') }}</p>
                            @endif
                        </div>
                        {{-- Submission feedback messages --}}

                        @if (session('status'))
                            <div class="alert alert-success" style="white-space: pre-line;" role="alert">
                                @php $__status = session('status'); @endphp
                                @if (is_array($__status))
                                    @foreach ($__status as $__line)
                                        {{ $__line }}@if (!$loop->last)
                                            <br>
                                        @endif
                                    @endforeach
                                @else
                                    {{ $__status }}
                                @endif
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger mt-3" role="alert">
                                @php $__error = session('error'); @endphp
                                @if (is_array($__error))
                                    @foreach ($__error as $__e)
                                        {{ $__e }}@if (!$loop->last)
                                            <br>
                                        @endif
                                    @endforeach
                                @else
                                    {{ $__error }}
                                @endif
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger mt-3" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (!session('submitted'))
                            <!-- Step Indicators -->
                            <div class="step-progress-bar">
                                <div class="progress-line-active" id="progressLine"></div>

                                <!-- Step 1: Request Type -->
                                <div class="step-item active" data-step="1">
                                    <div class="step-circle">
                                        <i class="bi bi-layout-text-sidebar-reverse"></i>
                                    </div>
                                    <div class="step-label" data-i18n="service.steps.request_type">
                                        {{ __('service.steps.request_type') }}</div>
                                </div>

                                <!-- Step 2: Appliance -->
                                <div class="step-item" data-step="2">
                                    <div class="step-circle">
                                        <i class="bi bi-gear-fill"></i>
                                    </div>
                                    <div class="step-label" data-i18n="service.steps.appliance">
                                        {{ __('service.steps.appliance') }}</div>
                                </div>

                                <!-- Step 3: Information -->
                                <div class="step-item" data-step="3">
                                    <div class="step-circle">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div class="step-label" data-i18n="service.steps.information">
                                        {{ __('service.steps.information') }}</div>
                                </div>

                                <!-- Step 4: Media -->
                                <div class="step-item" data-step="4">
                                    <div class="step-circle">
                                        <i class="bi bi-camera-fill"></i>
                                    </div>
                                    <div class="step-label" data-i18n="service.steps.media">{{ __('service.steps.media') }}
                                    </div>
                                </div>
                            </div>

                            <!-- Form -->
                            <form id="wizardForm"
                                action="{{ route('service.request.store', ['locale' => app()->getLocale()]) }}"
                                method="POST" enctype="multipart/form-data" novalidate>
                                @csrf
                                <input type="hidden" id="requestKind" name="request_kind" value="residential">

                                <!-- Initial Choice: Request Type (Residential or Commercial) -->
                                <div class="form-section text-center active" id="step1">
                                    <h4 class="custom-header" data-i18n="service.select_request_type">
                                        {{ __('service.select_request_type') }}</h4>

                                    <div class="row g-4 mb-4 text-center">
                                        <div class="col-12 d-flex gap-3 text-center justify-content-center">
                                            <button type="button" class="btn btn-navigation btn-next"
                                                onclick="selectResidential()">
                                                <i class="bi bi-house-door-fill me-2" aria-hidden="true"></i>
                                                <span
                                                    data-i18n="service.residential_label">{{ __('service.residential_label') }}</span>
                                            </button>
                                            <button type="button" class="btn btn-navigation btn-next"
                                                onclick="selectCommercial()">
                                                <i class="bi bi-building me-2" aria-hidden="true"></i>
                                                <span
                                                    data-i18n="service.commercial_label">{{ __('service.commercial_label') }}</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-4 mb-4">
                                    <sub style="color: #f14f23">
                                        <b data-i18n="service.note_label">{{ __('service.note_label') }}</b>:
                                        <span data-i18n="service.note_text">{{ __('service.note_text') }}</span>
                                    </sub>
                                    {{-- <span class="sub">test</span> --}}
                                </div>
                                <!-- Step 2 Content: Your Appliance -->
                                <div class="form-section" id="step2">
                                    <h4 class="custom-header" data-i18n="service.appliance_info">
                                        {{ __('service.appliance_info') }}</h4>

                                    <div class="row g-4 mb-3">
                                        <div class="col-md-12">
                                            <label class="form-label"
                                                data-i18n="service.labels.brand">{{ __('service.placeholders.brand') }}</label>
                                            <select class="form-select" id="brand" name="brand" required>
                                                <option value="" selected disabled
                                                    data-i18n="service.placeholders.brand">
                                                    {{ __('service.placeholders.brand') }}</option>
                                                <option value="Other" data-i18n="service.other">{{ __('service.other') }}
                                                </option>
                                            </select>
                                            <input type="text" class="form-control mt-3 d-none" id="brandOther"
                                                name="brand_other"
                                                placeholder="{{ __('service.placeholders.brand_other') }}"
                                                data-i18n="service.placeholders.brand_other">
                                            <div class="invalid-feedback"
                                                data-i18n="service.validation.brand_other_required">
                                                {{ __('service.validation.brand_other_required') }}</div>
                                            <div class="invalid-feedback" data-i18n="service.validation.select_brand">
                                                {{ __('service.validation.select_brand') }}</div>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label"
                                                data-i18n="service.labels.type">{{ __('service.placeholders.type') }}</label>
                                            <select class="form-select" id="type" name="type" required>
                                                <option value="" selected disabled
                                                    data-i18n="service.placeholders.type">
                                                    {{ __('service.placeholders.type') }}</option>
                                                @foreach ($applianceTypes ?? [] as $type)
                                                    <option value="{{ $type }}">{{ $type }}</option>
                                                @endforeach
                                                <option value="Other" data-i18n="service.other">
                                                    {{ __('service.other') }}
                                                </option>
                                            </select>
                                            <input type="text" class="form-control mt-3 d-none" id="typeOther"
                                                name="type_other"
                                                placeholder="{{ __('service.placeholders.type_other') }}"
                                                data-i18n="service.placeholders.type_other">
                                            <div class="invalid-feedback"
                                                data-i18n="service.validation.type_other_required">
                                                {{ __('service.validation.type_other_required') }}</div>
                                            <div class="invalid-feedback" data-i18n="service.validation.select_type">
                                                {{ __('service.validation.select_type') }}</div>
                                        </div>
                                    </div>

                                    <div class="row g-4 mb-3">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" id="modelNumber"
                                                name="model_number"
                                                placeholder="{{ __('service.placeholders.model_number') }}"
                                                data-i18n="service.placeholders.model_number" required>
                                            <div class="invalid-feedback" data-i18n="service.validation.model_required">
                                                {{ __('service.validation.model_required') }}</div>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" id="serialNumber"
                                                name="serial_number"
                                                placeholder="{{ __('service.placeholders.serial_number') }}"
                                                data-i18n="service.placeholders.serial_number">
                                        </div>
                                    </div>

                                    <div class="row g-4 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label d-block" data-i18n="service.labels.warranty_under">
                                                {{ __('service.labels.warranty_under') }}
                                            </label>

                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="warranty_under"
                                                    id="warrantyYes" value="1">
                                                <label class="form-check-label" for="warrantyYes"
                                                    data-i18n="service.yes">{{ __('service.yes') }}</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="warranty_under"
                                                    id="warrantyNo" value="0" checked>
                                                <label class="form-check-label" for="warrantyNo"
                                                    data-i18n="service.no">{{ __('service.no') }}</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 d-none" id="warrantyUntilWrap">
                                            <input type="date" class="form-control" id="warrantyUntil"
                                                name="warranty_until"
                                                placeholder="{{ __('service.placeholders.warranty_until') }}"
                                                data-i18n="service.placeholders.warranty_until">
                                            <div class="invalid-feedback"
                                                data-i18n="service.validation.warranty_until_required">
                                                {{ __('service.validation.warranty_until_required') }}</div>
                                        </div>
                                        <div class="col-md-6 d-none" id="warrantyCallMsg">
                                            <div class="alert alert-warning mb-0" role="alert">
                                                <i class="bi bi-telephone-fill me-2" aria-hidden="true"></i>{{ __('service.warranty_call_message') }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-4 mb-4" id="problemDescRow">
                                        <div class="col-12">
                                            <textarea class="form-control" id="problemDesc" name="problem_desc"
                                                placeholder="{{ __('service.placeholders.problem_desc') }}" data-i18n="service.placeholders.problem_desc"
                                                required></textarea>
                                            <div class="invalid-feedback" data-i18n="service.validation.problem_required">
                                                {{ __('service.validation.problem_required') }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="service-action-row d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-navigation btn-prev"
                                            onclick="resetRequestType()">
                                            <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>
                                            <span
                                                data-i18n="service.change_request_type">{{ __('service.change_request_type') }}</span>
                                        </button>
                                        <button type="button" class="btn btn-navigation btn-next" id="step2NextBtn" onclick="nextStep(2)">
                                            <span data-i18n="service.next">{{ __('service.next') }}</span>
                                            <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Step 3 Content: Your Information -->
                                <div class="form-section" id="step3">
                                    <h4 class="custom-header" data-i18n="service.personal_info">
                                        {{ __('service.personal_info') }}</h4>

                                    <div class="row g-4 mb-3">
                                        <div class="col-md-12">
                                            <input type="text" class="form-control" id="name" name="name"
                                                placeholder="{{ __('service.placeholders.name') }}"
                                                data-i18n="service.placeholders.name" required>
                                            <div class="invalid-feedback" data-i18n="service.validation.name_required">
                                                {{ __('service.validation.name_required') }}</div>
                                        </div>
                                    </div>

                                    <div class="row g-4 mb-3">
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" id="address" name="address"
                                                placeholder="{{ __('service.placeholders.address') }}"
                                                data-i18n="service.placeholders.address" required>
                                            <div class="invalid-feedback" data-i18n="service.validation.address_required">
                                                {{ __('service.validation.address_required') }}
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" id="apartment" name="apartment"
                                                placeholder="{{ __('service.placeholders.apartment') }}"
                                                data-i18n="service.placeholders.apartment">
                                        </div>
                                    </div>

                                    <div class="row g-4 mb-3">
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" id="city" name="city"
                                                placeholder="{{ __('service.placeholders.city') }}"
                                                data-i18n="service.placeholders.city" required>
                                            <div class="invalid-feedback" data-i18n="service.validation.city_required">
                                                {{ __('service.validation.city_required') }}</div>
                                        </div>
                                        <div class="col-md-4">
                                            <select class="form-select" id="province" name="province" required>
                                                <option value="" selected disabled
                                                    data-i18n="service.placeholders.province">
                                                    {{ __('service.placeholders.province') }}</option>
                                                @foreach (trans('service.provinces') as $provinceValue => $provinceLabel)
                                                    <option value="{{ $provinceValue }}">{{ $provinceLabel }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback"
                                                data-i18n="service.validation.province_required">
                                                {{ __('service.validation.province_required') }}</div>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" id="postalCode"
                                                name="postal_code"
                                                placeholder="{{ __('service.placeholders.postal_code') }}"
                                                data-i18n="service.placeholders.postal_code" required>
                                            <div class="invalid-feedback" data-i18n="service.validation.postal_required">
                                                {{ __('service.validation.postal_required') }}</div>
                                        </div>
                                    </div>

                                    <div class="row g-4 mb-4">
                                        <div class="col-md-6">
                                            <input type="tel" class="form-control" id="phone" name="phone"
                                                placeholder="{{ __('service.placeholders.phone') }}"
                                                data-i18n="service.placeholders.phone" required>
                                            <div class="invalid-feedback" data-i18n="service.validation.phone_required">
                                                {{ __('service.validation.phone_required') }}</div>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="email" class="form-control" id="email" name="email"
                                                placeholder="{{ __('service.placeholders.email') }}"
                                                data-i18n="service.placeholders.email" required>
                                            <div class="invalid-feedback" data-i18n="service.validation.email_required">
                                                {{ __('service.validation.email_required') }}</div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-navigation btn-prev" onclick="prevStep(3)">
                                            <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>
                                            <span data-i18n="service.prev">{{ __('service.prev') }}</span>
                                        </button>
                                        <button type="button" class="btn btn-navigation btn-next" onclick="nextStep(3)">
                                            <span data-i18n="service.next">{{ __('service.next') }}</span>
                                            <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Step 4 Content: Upload Media -->
                                <div class="form-section" id="step4">
                                    <h4 class="custom-header" data-i18n="service.upload_media">
                                        {{ __('service.upload_media') }}</h4>

                                    <div class="row g-4 mb-5">
                                        <div class="col-12">
                                            <label class="file-upload-label"
                                                data-i18n="service.placeholders.upload_media">{{ __('service.placeholders.upload_media') }}</label>
                                            <div id="mediaUploads">
                                                <input type="file" class="form-control media-upload-input" id="mediaUpload"
                                                    name="media[]" accept="image/*,video/*" multiple>
                                            </div>
                                            <small class="text-muted mt-2 d-block"
                                                data-i18n="service.placeholders.supported_formats">{{ __('service.placeholders.supported_formats') }}</small>
                                        </div>
                                        {{-- Temporarily disabled anti-spam verification.
                                        <div class="col-12">
                                            <div class="cf-turnstile"
                                                data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
                                            @error('cf-turnstile-response')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        --}}
                                    </div>

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-navigation btn-prev" onclick="prevStep(4)">
                                            <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>
                                            <span data-i18n="service.prev">{{ __('service.prev') }}</span>
                                        </button>
                                        <button type="submit" class="btn btn-navigation btn-next"
                                            data-i18n="service.submit_request">{{ __('service.submit_request') }}</button>
                                    </div>
                                </div>

                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('extra_styles')
    <style>
        .service-action-row {
            gap: 12px;
        }

        .service-action-row .btn {
            min-width: 180px;
        }

        @media (max-width: 575px) {
            .service-action-row {
                flex-direction: column;
            }

            .service-action-row .btn {
                min-width: 0;
                width: 100%;
            }
        }
    </style>
@endsection

@section('extra_scripts')
    {{-- Temporarily disabled anti-spam verification.
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    --}}
    <script>
        const totalSteps = 4; // steps 1..4 (1=Request Type)
        let currentStep = 1; // start at request type
        const servicePlaceholderTranslations = {
            en: {
                name: @json(trans('service.placeholders.name', [], 'en')),
                business_name: @json(trans('service.placeholders.business_name', [], 'en')),
            },
            fr: {
                name: @json(trans('service.placeholders.name', [], 'fr')),
                business_name: @json(trans('service.placeholders.business_name', [], 'fr')),
            },
        };

        const serviceBrandsByKind = {
            residential: @json($residentialBrands ?? []),
            commercial: @json($commercialBrands ?? []),
        };

        function populateBrandOptions(kind) {
            const select = document.getElementById('brand');
            if (!select) return;

            const brands = serviceBrandsByKind[kind] || [];
            const otherOption = select.querySelector('option[value="Other"]');
            const previousValue = select.value;

            select.querySelectorAll('option').forEach(function(option) {
                if (option.value !== '' && option.value !== 'Other') {
                    option.remove();
                }
            });

            brands.forEach(function(brand) {
                const option = document.createElement('option');
                option.value = brand;
                option.textContent = brand;
                select.insertBefore(option, otherOption);
            });

            if (brands.includes(previousValue) || previousValue === 'Other') {
                select.value = previousValue;
            } else {
                select.value = '';
            }

            toggleOtherField('brand', 'brandOther');
        }

        function updateProgressBar(step) {
            document.querySelectorAll('.step-item').forEach(item => {
                const itemStep = parseInt(item.getAttribute('data-step'));
                if (step <= 0) {
                    item.classList.remove('active', 'completed');
                } else if (itemStep < step) {
                    item.classList.add('completed');
                    item.classList.remove('active');
                } else if (itemStep === step) {
                    item.classList.add('active');
                    item.classList.remove('completed');
                } else {
                    item.classList.remove('active', 'completed');
                }
            });

            const pl = document.getElementById('progressLine');
            if (!pl) return;
            let percentage = 0;
            if (step > 0) {
                percentage = ((step - 1) / (totalSteps - 1)) * 100;
            }
            pl.style.width = percentage + '%';
        }

        function validateStep(step) {
            const currentSection = document.getElementById('step' + step);
            if (!currentSection) return true;
            const inputs = currentSection.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.classList.add('is-invalid');
                    isValid = false;
                } else {
                    input.classList.remove('is-invalid');
                    if (input.type === 'email') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(input.value)) {
                            input.classList.add('is-invalid');
                            isValid = false;
                        }
                    }
                }
            });

            return isValid;
        }

        function setRequestKind(kind) {
            const requestKind = document.getElementById('requestKind');
            const nameInput = document.getElementById('name');

            if (requestKind) requestKind.value = kind;

            populateBrandOptions(kind);

            if (nameInput) {
                const locale = document.documentElement.lang === 'fr' ? 'fr' : 'en';
                if (kind === 'commercial') {
                    nameInput.setAttribute('placeholder', servicePlaceholderTranslations[locale].business_name);
                    nameInput.setAttribute('data-i18n', 'service.placeholders.business_name');
                } else {
                    nameInput.setAttribute('placeholder', servicePlaceholderTranslations[locale].name);
                    nameInput.setAttribute('data-i18n', 'service.placeholders.name');
                }
            }
        }

        function nextStep(step) {
            if (step === 2 && document.getElementById('warrantyYes')?.checked) return;
            if (validateStep(step)) {
                const from = document.getElementById('step' + step);
                const to = document.getElementById('step' + (step + 1));
                if (from) from.classList.remove('active');
                if (to) to.classList.add('active');
                currentStep = step + 1;
                updateProgressBar(currentStep);
            }
        }

        function prevStep(step) {
            const from = document.getElementById('step' + step);
            const to = document.getElementById('step' + (step - 1));
            if (from) from.classList.remove('active');
            if (to) to.classList.add('active');
            currentStep = step - 1;
            updateProgressBar(currentStep);
        }

        function resetRequestType() {
            setRequestKind('residential');

            const residentialForm = document.getElementById('wizardForm');
            if (residentialForm) residentialForm.classList.remove('d-none');

            document.querySelector('.step-progress-bar')?.classList.remove('d-none');
            document.querySelectorAll('#wizardForm .form-section').forEach(el => el.classList.remove('active'));
            document.getElementById('step1')?.classList.add('active');

            currentStep = 1;
            updateProgressBar(currentStep);
        }

        function selectResidential() {
            setRequestKind('residential');
            // hide initial choice (step1) and show appliance (step2)
            const choice = document.getElementById('step1');
            if (choice) choice.classList.remove('active');
            // ensure form and progress are visible
            const wf = document.getElementById('wizardForm');
            if (wf) wf.classList.remove('d-none');
            const pp = document.querySelector('.step-progress-bar');
            if (pp) pp.classList.remove('d-none');
            // show appliance section (step2)
            const s2 = document.getElementById('step2');
            if (s2) s2.classList.add('active');
            currentStep = 2;
            updateProgressBar(currentStep);
        }

        function selectCommercial() {
            setRequestKind('commercial');
            const choice = document.getElementById('step1');
            if (choice) choice.classList.remove('active');
            document.getElementById('wizardForm')?.classList.remove('d-none');
            document.querySelector('.step-progress-bar')?.classList.remove('d-none');
            document.getElementById('step2')?.classList.add('active');
            currentStep = 2;
            updateProgressBar(currentStep);
        }

        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('form-control') || e.target.classList.contains('form-select')) {
                if (e.target.value.trim()) {
                    e.target.classList.remove('is-invalid');
                }
            }
        });

        function toggleOtherField(selectId, inputId) {
            const select = document.getElementById(selectId);
            const input = document.getElementById(inputId);
            if (!select || !input) return;

            const isOther = select.value === 'Other';
            input.classList.toggle('d-none', !isOther);
            input.required = isOther;
            if (!isOther) {
                input.value = '';
                input.classList.remove('is-invalid');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            populateBrandOptions(document.getElementById('requestKind')?.value || 'residential');

            ['brand', 'type'].forEach(function(selectId) {
                const inputId = selectId + 'Other';
                const select = document.getElementById(selectId);
                if (select) {
                    select.addEventListener('change', function() {
                        toggleOtherField(selectId, inputId);
                    });
                    toggleOtherField(selectId, inputId);
                }
            });

            const warrantyRadios = document.querySelectorAll('input[name="warranty_under"]');
            const warrantyWrap = document.getElementById('warrantyUntilWrap');
            const warrantyUntil = document.getElementById('warrantyUntil');
            const warrantyCallMsg = document.getElementById('warrantyCallMsg');
            const step2NextBtn = document.getElementById('step2NextBtn');
            const toggleWarrantyDate = function() {
                const checked = document.querySelector('input[name="warranty_under"]:checked');
                const underWarranty = Boolean(checked && checked.value === '1');
                // Under warranty: no date field, show the "call the distributor" message and block "Next".
                warrantyWrap?.classList.add('d-none');
                warrantyCallMsg?.classList.toggle('d-none', !underWarranty);
                if (step2NextBtn) step2NextBtn.disabled = underWarranty;
                const problemRow = document.getElementById('problemDescRow');
                const problemDesc = document.getElementById('problemDesc');
                problemRow?.classList.toggle('d-none', underWarranty);
                if (problemDesc) {
                    problemDesc.required = !underWarranty;
                    problemDesc.classList.remove('is-invalid');
                }
                if (warrantyUntil) {
                    warrantyUntil.required = false;
                    warrantyUntil.value = '';
                    warrantyUntil.classList.remove('is-invalid');
                }
            };

            warrantyRadios.forEach(radio => radio.addEventListener('change', toggleWarrantyDate));
            toggleWarrantyDate();
        });

        // Media: once a file is chosen, offer another upload field to add more.
        (function() {
            const container = document.getElementById('mediaUploads');
            if (!container) return;
            const MAX_FIELDS = 10;

            container.addEventListener('change', function(e) {
                const input = e.target;
                if (!input.classList.contains('media-upload-input')) return;

                const fields = container.querySelectorAll('.media-upload-input');
                const isLast = fields[fields.length - 1] === input;

                if (!input.files.length && !isLast) {
                    input.remove(); // cleared an earlier field: drop it
                    return;
                }
                if (input.files.length && isLast && fields.length < MAX_FIELDS) {
                    const next = document.createElement('input');
                    next.type = 'file';
                    next.className = 'form-control media-upload-input mt-2';
                    next.name = 'media[]';
                    next.accept = 'image/*,video/*';
                    next.multiple = true;
                    container.appendChild(next);
                }
            });
        })();

        const wizardForm = document.getElementById('wizardForm');
        if (wizardForm) {
            wizardForm.addEventListener('submit', function(e) {
                // If not on last step, prevent submit
                if (currentStep < totalSteps) {
                    e.preventDefault();
                    // try to advance if current section valid
                    if (validateStep(currentStep)) {
                        nextStep(currentStep);
                    }
                    return;
                }

                // On final step, validate final fields. If invalid, prevent submit.
                if (!validateStep(currentStep)) {
                    e.preventDefault();
                    return;
                }

                // Allow normal form submission to server
            });
        }

        // Initialize progress line width
        document.addEventListener('DOMContentLoaded', function() {
            updateProgressBar(currentStep);
        });
    </script>
@endsection
