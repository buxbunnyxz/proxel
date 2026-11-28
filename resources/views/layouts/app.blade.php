<!doctype html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', __('messages.app_name'))</title>
    <link rel="alternate" hreflang="fr"
        href="{{ url('/fr' . '/' . ltrim(request()->path() !== app()->getLocale() ? Str::after(request()->path(), app()->getLocale()) : '', '/')) }}" />
    <link rel="alternate" hreflang="en"
        href="{{ url('/en' . '/' . ltrim(request()->path() !== app()->getLocale() ? Str::after(request()->path(), app()->getLocale()) : '', '/')) }}" />
    <link rel="alternate" hreflang="x-default"
        href="{{ url('/fr' . '/' . ltrim(request()->path() !== app()->getLocale() ? Str::after(request()->path(), app()->getLocale()) : '', '/')) }}" />
    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-png" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700,800,900%7CSpartan%3A400%2C500%2C600%2C700%2C800%2C900%7CInter%3A300%2C400%2C500%2C600%2C700%2C800%2C900&subset=latin%2Clatin-ext"
        type="text/css" media="all" />

    {{-- <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" type="text/css" media="all" /> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css"
        type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/swiper.min.css') }}" type="text/css" media="all" />

    <link rel="stylesheet" href="{{ asset('assets/css/icomoon.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}" type="text/css" media="all" />

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/scss/elements/theme-css.css') }}" type="text/css"
        media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/jquery.fancybox.min.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/flexslider.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/woocommerce-layout.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/woocommerce.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('build/assets/custom.css') }}" type="text/css" media="all" />

    @yield('extra_styles')
</head>

<body class="home theme-creote page-home-default-one">
    <div id="page" class="page_wapper hfeed site">
        <div id="wrapper_full" class="content_all_warpper">
            @include('partials.header')

            <div id="content" class="site-content">
                @yield('content')
            </div>

            @include('components.footer')
        </div>

        @include('components.cookie-consent')

        <div class="crt_mobile_menu">
            <div class="menu-backdrop"></div>
            <nav class="menu-box">
                <div class="close-btn">
                    <i class="icon-close"></i>
                </div>
                <form role="search" method="get" action="#">
                    <input type="search" class="search" placeholder="{{ __('messages.search_placeholder') }}" />
                    <button type="submit" class="sch_btn">
                        <i class="icon-search"></i>
                    </button>
                </form>
                <div class="menu-outer"></div>
            </nav>
        </div>

        <div id="search-popup" class="search-popup">
            <div class="close-search">
                <i class="fa fa-times"></i>
            </div>
            <div class="popup-inner">
                <div class="overlay-layer"></div>
                <div class="search-form">
                    <fieldset>
                        <form role="search" method="get" action="#">
                            <input type="search" class="search"
                                placeholder="{{ __('messages.search_placeholder') }}" />
                            <button type="submit" class="sch_btn">
                                <i class="icon-search"></i>
                            </button>
                        </form>
                    </fieldset>
                </div>
            </div>
        </div>

        <div class="prgoress_indicator">
            <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
            </svg>
        </div>
        @unless (request()->routeIs('service'))
            <a href="{{ route('service', ['locale' => app()->getLocale()]) }}" class="mobile_service_fab"
                data-i18n="messages.service_request">{{ __('messages.service_request') }}</a>
        @endunless
    </div>

    <script type="text/javascript" src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/owl.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/swiper.min.js') }}"></script>

    <script type="text/javascript" src="{{ asset('assets/js/jquery.fancybox.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/jquery.flexslider-min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/isotope.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/countdown.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/simpleParallax.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/appear.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/jquery.countTo.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/sharer.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/validation.js') }}"></script>
    <script type="text/javascript" src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
    <script type="text/javascript" src="{{ asset('assets/js/creote-extension.js') }}"></script>

    <script>
        (function() {
            const header = document.querySelector("header.header_default.style_three");
            if (!header) return;
            const topbarHours = header.querySelector(".mobile_topbar_hours");
            const topbarDays = header.querySelector(".mobile_topbar_days");
            const topbarPhone = header.querySelector(".mobile_topbar_phone");
            const hoursSrc = header.querySelector(".header_mid_info .mid_content .text h4");
            const ps = header.querySelectorAll(".header_mid_info .mid_content .text p");
            const daysSrc = ps.length > 0 ? ps[0] : null;
            const phoneSrc = ps.length > 1 ? ps[1] : null;
            if (hoursSrc && topbarHours) topbarHours.textContent = hoursSrc.textContent.trim();
            if (daysSrc && topbarDays) topbarDays.textContent = daysSrc.textContent.trim();
            if (phoneSrc && topbarPhone) {
                const raw = phoneSrc.textContent.trim();
                const tel = raw.replace(/[^0-9+]/g, "");
                if (tel) topbarPhone.setAttribute("href", `tel:${tel}`);
                if (raw) topbarPhone.setAttribute("aria-label", `Call us at ${raw}`);
            }
        })();
    </script>

    <script>
        (function() {
            const scrollKey = 'scroll_pos_' + window.location.pathname;
            let restoring = false;
            let saveTimer = null;

            if ('scrollRestoration' in history) {
                history.scrollRestoration = 'manual';
            }

            function getScrollY() {
                return document.body.scrollTop || 0;
            }

            function setScrollY(y) {
                document.body.scrollTop = y;
            }

            function saveScrollSync() {
                if (restoring) return;

                const y = getScrollY();

                if (y > 20) {
                    sessionStorage.setItem(scrollKey, String(y));
                } else {
                    sessionStorage.removeItem(scrollKey);
                }
            }

            function saveScroll() {
                clearTimeout(saveTimer);
                saveTimer = setTimeout(saveScrollSync, 80);
            }

            function restoreScroll() {
                if (window.location.hash) return;

                const savedY = parseInt(sessionStorage.getItem(scrollKey), 10);

                if (!Number.isFinite(savedY) || savedY <= 20) return;

                restoring = true;
                setScrollY(savedY);

                setTimeout(function() {
                    restoring = false;
                }, 200);
            }

            document.body.addEventListener('scroll', saveScroll, {
                passive: true
            });

            window.addEventListener('pagehide', saveScrollSync);
            window.addEventListener('beforeunload', saveScrollSync);

            document.addEventListener('visibilitychange', function() {
                if (document.visibilityState === 'hidden') {
                    saveScrollSync();
                }
            });

            window.addEventListener('load', function() {
                restoreScroll();
                setTimeout(restoreScroll, 100);
                setTimeout(restoreScroll, 400);
                setTimeout(restoreScroll, 900);
            });
        })();
    </script>

    @yield('extra_scripts')
</body>

</html>
