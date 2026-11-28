<div class="footer_area footer_four bg_dark_3">
    <div class="footer_certification">
        <div class="pd_top_25"></div>
        <div class="auto-container">
            <div class="text-center">
                <span class="certi">{{ __('messages.certified_by') }}</span><br>
                <img src="{{ asset('assets/images/certified.png') }}" alt="Certified service badge"
                    class="footer_certification_image" />
            </div>
        </div>
        <div class="pd_bottom_20"></div>
    </div>
    <div class="footer-copyright bg_dark_1">
        <div class="pd_top_15"></div>
        <div class="auto-container">
            <div class="footer_copy_right style_two">
                <div class="row">
                    <div class="col-12">
                        <div class="footer_copy_content d-flex justify-content-between align-items-center">
                            <span class="color_white">
                                © 2026
                                <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="color_white">
                                    {{ __('messages.company_name') }}.
                                </a>
                                {{ __('messages.all_rights_reserved') }}
                            </span>

                            <a href="https://www.imerdjaoui.com/?utm_source={{ Str::slug(request()->getHost()) }}"
                                target="_blank" rel="noopener">
                                <span class="right_side">
                                    <b class="color_white">{{ __('messages.made_with') }}</b> <i
                                        class="bi bi-heart-fill color_red"></i>
                                    <b class="color_white">{{ __('messages.by') }}</b>
                                    <i class="color_white">IM</i>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pd_bottom_10"></div>
    </div>
</div>

<style>
    .footer_certification_image {
        display: inline-block;
        height: auto;
        max-width: min(100%, 560px);
    }

    .footer_certification {
        background: #f7f8fa;
    }

    @media (max-width: 767px) {
        .footer_certification_image {
            max-width: min(100%, 320px);
        }
    }
</style>
