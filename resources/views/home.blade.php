@extends('layouts.app')

@section('title', __('messages.page_title_home'))

@section('content')
    @php
        $heroSlides = !empty($heroSlides) ? $heroSlides : ['assets/images/hero.jpg'];
    @endphp

    <section class="slider style_three pag_position_two home_hero_slider reveal-section reveal-fade">
        <div class="banner_carousel owl-carousel owl_nav_none owl_dots_block theme_carousel owl-theme"
            data-options='{"loop": true, "margin": 0, "autoheight":true, "lazyload":true, "nav": true, "dots": true, "autoplay": true, "autoplayTimeout": 7000, "smartSpeed": 1800, "responsive":{ "0" :{ "items": "1" }, "768" :{ "items" : "1" } , "1000":{ "items" : "1" }}}'>
            @foreach ($heroSlides as $heroSlide)
                <div class="slide-item">
                    <div class="slide-item-content content_left">
                        <div class="image-layer" style="background-image: url({{ asset($heroSlide) }})"></div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="home_hero_fixed_content">
            <div class="auto-container">
                <div class="slider_content">
                    <h1 class="animated _fadeInDownBig goUP" data-i18n="messages.hero_title">
                        {{ __('messages.hero_title') }}</h1>
                    <p class="animated _flipInY" data-i18n="messages.hero_subtitle">
                        {{ __('messages.hero_subtitle') }}</p>
                    <div class="theme_btn_all color_one" style="margin-top: 30px;">
                        <a href="{{ route('service', ['locale' => app()->getLocale()]) }}" class="theme-btn five hero_cta_btn"
                            data-i18n="messages.service_request">{{ __('messages.service_request') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section reveal-section reveal-zoom-fast" id="parallax-about">
        <div class="pd_top_85"></div>
        <div class="container" style="position: relative; z-index: 2;">
            <div class="row">
                <div class="col-lg-12" id="about">
                    <div class="title_all_box style_three dark_color text-center">
                        <div class="title_sections three">
                            <div class="icon mb-4" style="display: flex; justify-content: center; padding: 0 15px;">
                                <img src="{{ asset('assets/images/pr/repair.png') }}" class="img-fluid svg_image"
                                    style="max-width: min(500px, 90vw);" alt="icon" />
                            </div>
                            <div class="before_title" data-i18n="messages.intelligent" style="color: #1f2533 !important;">
                                {{ __('messages.intelligent') }}</div>
                            <p data-i18n="messages.about_description"
                                style="text-align: justify; max-width: 900px; margin: 20px auto; padding: 0 15px; color: #2d3748 !important; font-weight: 500;">
                                {{ __('messages.about_description') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pd_bottom_60"></div>
    </section>

    <section class="service-section brand-section bg_light_1 reveal-section reveal-zoom-fast">
        <div class="pd_top_80"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="title_all_box style_three text-center dark_color">
                        <div class="title_sections three">
                            <div class="before_title" data-i18n="messages.effective_solutions">
                                {{ __('messages.effective_solutions') }}</div>
                            <p data-i18n="messages.service_description">{{ __('messages.service_description') }}</p>
                        </div>
                        <div class="mr_bottom_30"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    @php
                        $residentialBrands = [
                            ['name' => 'Asko', 'image' => 'residential/asko-red-no-tag-400.png'],
                            ['name' => 'Aviva', 'image' => 'residential/AVIVA!.png'],
                            ['name' => 'Aviva', 'image' => 'residential/AVIVA_logo_black.png'],
                            ['name' => 'Bertazzoni', 'image' => 'residential/Bertazzoni_logo.png'],
                            ['name' => 'Blomberg', 'image' => 'residential/Blomberg.png'],
                            ['name' => 'Falmec', 'image' => 'residential/Falmec1 (2).png'],
                            ['name' => 'Fhiaba', 'image' => 'residential/Fhiaba (1).png'],
                            ['name' => 'Forno', 'image' => 'residential/forno-logo.webp'],
                            ['name' => 'Fulgor Milano', 'image' => 'residential/Fulgor-Milano.jpg'],
                            ['name' => 'Huebsch', 'image' => 'residential/Huebsch_Color_CMYK.jpg'],
                            ['name' => 'Beko', 'image' => 'residential/IMG_9784.JPEG'],
                        ];

                        $commercialBrands = [
                            ['name' => 'Duke', 'image' => 'commercial/Duke.jpg'],
                            ['name' => 'Merrychef', 'image' => 'commercial/Merrychefnowy.png'],
                            ['name' => 'Nu-Vu', 'image' => 'commercial/NU-VU.jpg'],
                            ['name' => 'TurboChef', 'image' => 'commercial/turbochef-vector-logo.png'],
                        ];
                    @endphp

                    <div class="brand_carousel_group">
                        <div class="brand_carousel_block">
                            <h3 class="brand_carousel_title" data-i18n="messages.residential_brands">
                                {{ __('messages.residential_brands') }}
                            </h3>
                            <div id="residentialBrandCarousel" class="carousel slide brand_logo_carousel"
                                data-bs-ride="carousel" data-bs-touch="true" data-bs-pause="hover" data-bs-interval="6500">
                                <div class="carousel-inner">
                                    @foreach ($residentialBrands as $brand)
                                        <div class="carousel-item @if ($loop->first) active @endif">
                                            <div class="brand_logo_slide">
                                                <div class="brand_logo_item">
                                                    <img src="{{ asset('assets/images/brands/' . $brand['image']) }}"
                                                        alt="{{ $brand['name'] }} logo" loading="lazy" />
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button class="carousel-control-prev brand_carousel_control" type="button"
                                    data-bs-target="#residentialBrandCarousel" data-bs-slide="prev"
                                    aria-label="{{ __('messages.previous_residential_brand') }}"
                                    data-i18n-attr="aria-label:messages.previous_residential_brand">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next brand_carousel_control" type="button"
                                    data-bs-target="#residentialBrandCarousel" data-bs-slide="next"
                                    aria-label="{{ __('messages.next_residential_brand') }}"
                                    data-i18n-attr="aria-label:messages.next_residential_brand">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
                            </div>
                            <div class="brand_logo_grid">
                                @foreach ($residentialBrands as $brand)
                                    <div class="brand_logo_item">
                                        <img src="{{ asset('assets/images/brands/' . $brand['image']) }}"
                                            alt="{{ $brand['name'] }} logo" loading="lazy" />
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="brand_carousel_block">
                            <h3 class="brand_carousel_title" data-i18n="messages.commercial_brands">
                                {{ __('messages.commercial_brands') }}
                            </h3>
                            <div id="commercialBrandCarousel" class="carousel slide brand_logo_carousel"
                                data-bs-ride="carousel" data-bs-touch="true" data-bs-pause="hover" data-bs-interval="7000">
                                <div class="carousel-inner">
                                    @foreach ($commercialBrands as $brand)
                                        <div class="carousel-item @if ($loop->first) active @endif">
                                            <div class="brand_logo_slide">
                                                <div class="brand_logo_item">
                                                    <img src="{{ asset('assets/images/brands/' . $brand['image']) }}"
                                                        alt="{{ $brand['name'] }} logo" loading="lazy" />
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button class="carousel-control-prev brand_carousel_control" type="button"
                                    data-bs-target="#commercialBrandCarousel" data-bs-slide="prev"
                                    aria-label="{{ __('messages.previous_commercial_brand') }}"
                                    data-i18n-attr="aria-label:messages.previous_commercial_brand">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next brand_carousel_control" type="button"
                                    data-bs-target="#commercialBrandCarousel" data-bs-slide="next"
                                    aria-label="{{ __('messages.next_commercial_brand') }}"
                                    data-i18n-attr="aria-label:messages.next_commercial_brand">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
                            </div>
                            <div class="brand_logo_grid">
                                @foreach ($commercialBrands as $brand)
                                    <div class="brand_logo_item">
                                        <img src="{{ asset('assets/images/brands/' . $brand['image']) }}"
                                            alt="{{ $brand['name'] }} logo" loading="lazy" />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pd_bottom_60"></div>
    </section>

    <section class="testimonies-section reveal-section reveal-zoom-fast" id="parallax-testimonials">
        <div class="pd_top_80"></div>
        <div class="container zoom-entry" style="position: relative; z-index: 2;">
            <div class="row">
                <div class="col-lg-12">
                    <div class="title_all_box style_three text-center ">
                        <div class="title_sections three">
                            {{-- <div class="text_white" style="color: #fff !important;"
                                data-i18n="messages.what_clients_say">
                                {{ __('messages.what_clients_say') }}</div> --}}
                            <h2 style="color: #ffffff !important;" data-i18n="messages.client_testimonies">
                                {{ __('messages.client_testimonies') }}</h2>
                        </div>
                        <div class="pd_bottom_25"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="testimonies_carousel owl-carousel owl_nav_none owl_dots_none theme_carousel owl-theme"
                        data-options='{"loop": true, "margin": 20, "autoheight": true, "nav": false, "dots": false, "autoplay": true, "autoplayTimeout": 4000, "smartSpeed": 1000, "responsive":{ "0" :{ "items": "1" }, "768" :{ "items": "2" }, "1024":{ "items": "3" }}}'>

                        @if (isset($testimonials) && $testimonials->count() > 0)
                            @foreach ($testimonials as $testimonial)
                                <div class="testimony-item">
                                    <div class="glass-testimony-card">
                                        <div style="color: #ffb703; font-size: 20px; margin-bottom: 10px;">
                                            &#9733;&#9733;&#9733;&#9733;&#9733;
                                        </div>
                                        <h5 style="font-weight: 700; color: #181818 !important; margin-bottom: 15px;">
                                            {{ $testimonial->category }}</h5>
                                        <p
                                            style="font-style: italic; color: #383838 !important; font-size: 16px; line-height: 1.6; margin-bottom: 0;">
                                            "{!! nl2br(e($testimonial->review)) !!}"</p>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="pd_bottom_75"></div>
    </section>

    <section class="service-zones-section bg_light_1 reveal-section reveal-zoom-fast" id="zones">
        <div class="pd_top_70"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="title_all_box style_three text-center dark_color">
                        <div class="title_sections three">
                            <div class="before_title" data-i18n="messages.service_zones">
                                {{ __('messages.service_zones') }}
                            </div>
                        </div>
                        <div class="mr_bottom_30"></div>
                    </div>
                    <div class="service_zones_image_wrap">
                        <div id="service-zone-map"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pd_bottom_70"></div>
    </section>
@endsection

@section('extra_scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const revealSections = document.querySelectorAll(".reveal-section");
            const serviceZoneTranslations = {
                en: {
                    in_service: @json(trans('messages.zone_in_service', [], 'en')),
                    out_of_service: @json(trans('messages.zone_out_of_service', [], 'en')),
                    north: @json(trans('messages.zone_region_north', [], 'en')),
                    south: @json(trans('messages.zone_region_south', [], 'en')),
                    montreal: @json(trans('messages.zone_region_montreal', [], 'en')),
                },
                fr: {
                    in_service: @json(trans('messages.zone_in_service', [], 'fr')),
                    out_of_service: @json(trans('messages.zone_out_of_service', [], 'fr')),
                    north: @json(trans('messages.zone_region_north', [], 'fr')),
                    south: @json(trans('messages.zone_region_south', [], 'fr')),
                    montreal: @json(trans('messages.zone_region_montreal', [], 'fr')),
                },
            };

            function currentZoneTranslations() {
                return serviceZoneTranslations[document.documentElement.lang === "en" ? "en" : "fr"];
            }

            if (!("IntersectionObserver" in window)) {
                revealSections.forEach(section => section.classList.add("is-visible"));
            } else {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;

                        entry.target.classList.add("is-visible");
                        observer.unobserve(entry.target);
                    });
                }, {
                    threshold: 0.16,
                    rootMargin: "0px 0px -8% 0px"
                });

                revealSections.forEach(section => revealObserver.observe(section));
            }

            const GEOJSON_URL = "{{ asset('assets/maps/merged.geojson') }}";

            const zipcodeStatuses = @json($zipcodeStatuses);
            const postalCodesToShow = new Set(Object.keys(zipcodeStatuses));

            function isActive(code) {
                return Boolean(zipcodeStatuses[code]);
            }

            function getCode(feature) {
                return feature.properties["postal-fsa"] ||
                    feature.properties.CFSAUID ||
                    feature.properties.cfsauid ||
                    feature.properties.FSA ||
                    feature.properties.fsa;
            }

            function getBaseColor(code) {
                return isActive(code) ? "#9be7ae" : "#f4a28c";
            }

            function getHoverColor(code) {
                return isActive(code) ? "#22c55e" : "#ef4444";
            }

            const map = L.map("service-zone-map", {
                zoomControl: false,
                attributionControl: false,
                dragging: false,
                zoomSnap: 0,
                scrollWheelZoom: false,
                doubleClickZoom: false,
                boxZoom: false,
                keyboard: false,
                touchZoom: false
            });

            fetch(GEOJSON_URL)
                .then(response => response.json())
                .then(data => {
                    data.features = data.features.filter(feature => {
                        const code = getCode(feature);
                        return postalCodesToShow.has(code);
                    });

                    const geoLayer = L.geoJSON(data, {
                        style: feature => {
                            const code = getCode(feature);

                            return {
                                color: "#555",
                                weight: 1,
                                fillColor: getBaseColor(code),
                                fillOpacity: 0.65
                            };
                        },

                        onEachFeature: (feature, layer) => {
                            const code = getCode(feature);

                            layer.on("mouseover", () => {
                                layer.setStyle({
                                    fillColor: getHoverColor(code),
                                    fillOpacity: 0.9,
                                    weight: 2,
                                    color: "#222"
                                });

                                layer.bringToFront();
                            });

                            layer.on("mouseout", () => {
                                layer.setStyle({
                                    fillColor: getBaseColor(code),
                                    fillOpacity: 0.65,
                                    weight: 1,
                                    color: "#555"
                                });
                            });

                            layer.on("click", () => {
                                const zoneText = currentZoneTranslations();
                                let status;
                                let popupColor;
                                let clickColor;

                                if (isActive(code)) {
                                    status = zoneText.in_service;
                                    popupColor = "#16a34a";
                                    clickColor = "#22c55e";
                                } else {
                                    status = zoneText.out_of_service;
                                    popupColor = "#dc2626";
                                    clickColor = "#ef4444";
                                }

                                layer.setStyle({
                                    fillColor: clickColor,
                                    fillOpacity: 1,
                                    weight: 3,
                                    color: "#111"
                                });

                                layer.bindPopup(`
        <div style="text-align:center;">
            <strong>${code}</strong><br>
            <span style="color:${popupColor}; font-weight:bold;">
                ${status}
            </span>
        </div>
    `).openPopup();
                            });
                        }
                    }).addTo(map);

                    const regionOf = code => code.startsWith("J") ? "south" : (code.startsWith("H7") ? "north" : "montreal");
                    const regionCenters = {};
                    geoLayer.eachLayer(layer => {
                        const region = regionOf(getCode(layer.feature));
                        (regionCenters[region] = regionCenters[region] || []).push(layer.getBounds().getCenter());
                    });

                    // Anchor each label on the zone closest to the region's mean position,
                    // so the title always sits inside the shaded area.
                    const regionAnchors = {};
                    Object.entries(regionCenters).forEach(([region, centers]) => {
                        const mean = L.latLng(
                            centers.reduce((sum, c) => sum + c.lat, 0) / centers.length,
                            centers.reduce((sum, c) => sum + c.lng, 0) / centers.length
                        );
                        regionAnchors[region] = centers.reduce((best, c) =>
                            mean.distanceTo(c) < mean.distanceTo(best) ? c : best);
                    });

                    const regionText = currentZoneTranslations();
                    Object.entries(regionAnchors).forEach(([region, anchor]) => {
                        L.marker(anchor, {
                            interactive: false,
                            keyboard: false,
                            icon: L.divIcon({
                                className: "zone-region-label",
                                html: "<span>" + regionText[region] + "</span>",
                                iconSize: [0, 0]
                            })
                        }).addTo(map);
                    });

                    const fitZones = () => {
                        map.invalidateSize();
                        map.fitBounds(geoLayer.getBounds(), {
                            padding: window.innerWidth < 768 ? [8, 8] : [20, 20],
                            animate: false
                        });
                    };

                    fitZones();
                    setTimeout(fitZones, 300);

                    let resizeTimer;
                    window.addEventListener("resize", () => {
                        clearTimeout(resizeTimer);
                        resizeTimer = setTimeout(fitZones, 150);
                    });
                });

            const zoomEntryElements = document.querySelectorAll('.zoom-entry');

            if ("IntersectionObserver" in window) {
                const zoomEntryObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;

                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target); // one-time only
                    });
                }, {
                    threshold: 0.25
                });

                zoomEntryElements.forEach(el => zoomEntryObserver.observe(el));
            } else {
                zoomEntryElements.forEach(el => el.classList.add('is-visible'));
            }
        });
    </script>
    <script>
        (function() {
            document.addEventListener('DOMContentLoaded', function() {
                // 1. Owl Carousel Initialization
                setTimeout(function() {
                    const testimoniesCarousel = document.querySelector('.testimonies_carousel');
                    if (testimoniesCarousel && jQuery) {
                        if (jQuery(testimoniesCarousel).data('owl.carousel')) {
                            jQuery(testimoniesCarousel).trigger('destroy.owl.carousel');
                        }

                        jQuery(testimoniesCarousel).owlCarousel({
                            loop: true,
                            margin: 20,
                            autoheight: true,
                            nav: false,
                            dots: false,
                            autoplay: true,
                            autoplayTimeout: 4000,
                            autoplayHoverPause: false,
                            smartSpeed: 1000,
                            responsive: {
                                0: {
                                    items: 1
                                },
                                768: {
                                    items: 2
                                },
                                1024: {
                                    items: 3
                                }
                            }
                        });
                    }
                }, 500);

                // 2. Forced Multi-Axis Parallax Engine
                const aboutParallax = document.getElementById('parallax-about');
                const testimonialsParallax = document.getElementById('parallax-testimonials');

                if ((aboutParallax || testimonialsParallax) &&
                    !window.matchMedia('(prefers-reduced-motion: reduce)').matches &&
                    window.innerWidth > 0) {
                    let homeParallaxTicking = false;

                    function computeHomeParallaxMatrix() {
                        if (aboutParallax) {
                            const aboutBounds = aboutParallax.getBoundingClientRect();

                            if (aboutBounds.top < window.innerHeight && aboutBounds.bottom > 0) {
                                const aboutOffset = aboutBounds.top * -0.16;
                                aboutParallax.style.setProperty('--about-parallax-offset', `${aboutOffset}px`);
                            }
                        }

                        if (testimonialsParallax) {
                            const testimonialsBounds = testimonialsParallax.getBoundingClientRect();

                            if (testimonialsBounds.top < window.innerHeight && testimonialsBounds.bottom > 0) {
                                const testimonialsOffset = testimonialsBounds.top * -0.32;
                                testimonialsParallax.style.setProperty('--testimonials-parallax-offset',
                                    `${testimonialsOffset}px`);
                            }
                        }

                        homeParallaxTicking = false;
                    }

                    function requestHomeParallaxUpdate() {
                        if (!homeParallaxTicking) {
                            window.requestAnimationFrame(computeHomeParallaxMatrix);
                            homeParallaxTicking = true;
                        }
                    }

                    window.addEventListener('scroll', requestHomeParallaxUpdate, {
                        passive: true
                    });

                    document.addEventListener('scroll', requestHomeParallaxUpdate, true);

                    window.addEventListener('resize', requestHomeParallaxUpdate, {
                        passive: true
                    });

                    computeHomeParallaxMatrix();
                }
            });
        })();
    </script>
@endsection
