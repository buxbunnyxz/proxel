@php
    $currentLocale = app()->getLocale();
    $otherLocale = $currentLocale === 'fr' ? 'en' : 'fr';
    $localizedSegments = request()->segments();

    if (!empty($localizedSegments) && in_array($localizedSegments[0], ['en', 'fr'], true)) {
        $localizedSegments[0] = $otherLocale;
    } else {
        array_unshift($localizedSegments, $otherLocale);
    }

    $languageSwitchUrl = url('/' . implode('/', $localizedSegments));

    if (request()->getQueryString()) {
        $languageSwitchUrl .= '?' . request()->getQueryString();
    }
@endphp

<div class="header_area" id="header_contents">
    <header class="header header_default style_three">
        <div class="mobile_topbar">
            <div class="medium-container">
                <div class="mobile_topbar_inner">
                    <div class="navbar_togglers hamburger_menu color_white">
                        <span class="line"></span>
                        <span class="line"></span>
                        <span class="line"></span>
                    </div>
                    <div class="mobile_topbar_text">
                        <span class="mobile_topbar_hours"
                            data-i18n="messages.hours_range">{{ __('messages.hours_range') }}</span>
                        {{-- <span class="mobile_topbar_sep">|</span> --}}
                        <span class="mobile_topbar_days"
                            data-i18n="messages.monday_friday">{{ __('messages.monday_friday') }}</span>
                    </div>
                    <a class="mobile_topbar_phone" href="tel:+15145582225" aria-label="{{ __('messages.call_us') }}">
                        <span class="mobile_topbar_phone_number">514-558-2225</span>
                        <i class="icon-phone-call"></i>
                    </a>
                    <a href="{{ $languageSwitchUrl }}" class="lang-switcher-mobile lang-switch-btn"
                        data-locale="{{ $otherLocale }}"
                        style="display:inline-flex; align-items:center; gap:4px; padding:4px 6px; cursor:pointer; text-decoration:none; background:#fff; border-radius:4px; margin-left:4px; flex-shrink:0;">
                        @if ($otherLocale === 'en')
                            <img src="{{ asset('assets/images/flags/enflag.jpg') }}" alt="English"
                                class="lang-flag-img" height="20">
                            <span style="font-weight:700; color:#333; font-size:12px;">EN</span>
                        @else
                            <img src="{{ asset('assets/images/flags/frflag.jpg') }}" alt="Français"
                                class="lang-flag-img" height="20">
                            <span style="font-weight:700; color:#333; font-size:12px;">FR</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
        <div class="header_mid">
            <div class="medium-container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-2 col-md-12">
                        <div class="logo mid_logo_icon">
                            <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="logo_mid">
                                <img src="{{ asset('assets/images/logo-wide.png') }}"
                                    alt="{{ __('messages.app_name') }}" class="logo_default" />
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-10 col-md-12 col-sm-12 header_mid_info">
                        <div class="row">
                            <div class="col-lg-4 d-none d-lg-flex align-items-center justify-content-center same_column hidden-sm">
                                <div class="theme_btn_all color_one header_service_btn">
                                    <a href="{{ route('service', ['locale' => app()->getLocale()]) }}"
                                        class="theme-btn five"
                                        data-i18n="messages.service_request">{{ __('messages.service_request') }}</a>
                                </div>
                            </div>
                            <div class="col-6 col-lg-4 same_column">
                                <div class="mid_content one">
                                    <span class="icon-deadline mid_icon"></span>
                                    <div class="text">
                                        <h4 data-i18n="messages.hours_range">{{ __('messages.hours_range') }}</h4>
                                        <p data-i18n="messages.monday_friday">{{ __('messages.monday_friday') }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-4 same_column">
                                <div class="mid_content one">
                                    <span class="icon-telephone mid_icon"></span>
                                    <div class="text">
                                        <h4 data-i18n="messages.contact_number">{{ __('messages.contact_number') }}
                                        </h4>
                                        <p>+1-514-558-2225</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="navbar_outer mod_btn_enable get_sticky_header">
            <div class="medium-container">
                <div class="row align-items-center">
                    <div class="col-lg-12 menu_column">
                        <div class="navbar_togglers hamburger_menu">
                            <span class="line"></span>
                            <span class="line"></span>
                            <span class="line"></span>
                        </div>
                        @unless (request()->routeIs('service'))
                            <div class="sticky_service_btn theme_btn_all color_one">
                                <a href="{{ route('service', ['locale' => app()->getLocale()]) }}"
                                    class="theme-btn five"
                                    data-i18n="messages.service_request">{{ __('messages.service_request') }}</a>
                            </div>
                        @endunless
                        <div class="header_content_collapse">
                            <div class="header_menu_box">
                                <div class="navigation_menu">
                                    <ul id="myNavbar" class="navbar_nav">
                                        <li class="menu-item nav-item">
                                            <a href="{{ $languageSwitchUrl }}" id="lang-switcher"
                                                class="nav-link lang-switch-btn" data-locale="{{ $otherLocale }}"
                                                style="display:inline-flex; align-items:center; gap:6px; padding:6px 14px; cursor:pointer; text-decoration:none;">
                                                @if ($otherLocale === 'en')
                                                    <img src="{{ asset('assets/images/flags/enflag.jpg') }}"
                                                        alt="English" class="lang-flag-img" height="20">
                                                    <span style="font-weight:700; color:#fff; font-size:13px;">EN</span>
                                                @else
                                                    <img src="{{ asset('assets/images/flags/frflag.jpg') }}"
                                                        alt="Français" class="lang-flag-img" height="20">
                                                    <span style="font-weight:700; color:#fff; font-size:13px;">FR</span>
                                                @endif
                                            </a>
                                        </li>
                                        <li class="menu-item nav-item active">
                                            <a href="{{ route('home', ['locale' => app()->getLocale()]) }}"
                                                class="nav-link">
                                                <span data-i18n="messages.home">{{ __('messages.home') }}</span>
                                            </a>
                                        </li>
                                        <li class="menu-item nav-item">
                                            <a href="#about" class="nav-link">
                                                <span data-i18n="messages.about">{{ __('messages.about') }}</span>
                                            </a>
                                        </li>
                                        <li class="menu-item nav-item">
                                            <a href="#parallax-testimonials" class="nav-link">
                                                <span
                                                    data-i18n="messages.testimonials">{{ __('messages.testimonials') }}</span>
                                            </a>
                                        </li>
                                        <li class="menu-item nav-item">
                                            <a href="#zones" class="nav-link">
                                                <span data-i18n="messages.zones">{{ __('messages.zones') }}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</div>
