@extends('layouts.app')

@section('title', 'Lorem Ipsum Parallax Page')

@section('content')
    <section class="lorem-parallax-section reveal-section reveal-fade" id="layout-parallax-one">
        <div class="pd_top_80"></div>
        <div class="container" style="position: relative; z-index: 5;">
            <div class="row align-items-center">
                <div class="col-lg-7 col-md-12">
                    <div class="title_all_box style_three dark_color">
                        <div class="title_sections three">
                            <div class="before_title" style="color: #38bdf8 !important;">Section One</div>
                            <h2 style="color: #ffffff !important; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">Inspirations & Core Concepts</h2>
                        </div>
                    </div>
                    <div class="description_box mt-4">
                        <p style="text-align: justify; color: #f8fafc; font-weight: 500; line-height: 1.7; text-shadow: 0 1px 4px rgba(0,0,0,0.4);">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                        </p>
                        <p style="text-align: justify; color: #e2e8f0; line-height: 1.6; margin-top: 15px; text-shadow: 0 1px 4px rgba(0,0,0,0.4);">
                            Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident.
                        </p>
                    </div>
                    <div class="theme_btn_all color_one style_one mt-4">
                        <a href="#" class="theme-btn five">Explore More</a>
                    </div>
                </div>
                <div class="col-lg-5 col-md-12 mt-4 mt-lg-0">
                    <div class="image_box text-center">
                        <img src="https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&q=80&w=600" 
                             class="img-fluid rounded shadow-sm" 
                             alt="Feature Graphic Layout" 
                             style="max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);" />
                    </div>
                </div>
            </div>
        </div>
        <div class="pd_bottom_80"></div>
    </section>

    <div style="height: 15vh; background: transparent;"></div>

    <section class="lorem-parallax-section reveal-section reveal-zoom-fast" id="layout-parallax-two">
        <div class="pd_top_80"></div>
        <div class="container" style="position: relative; z-index: 5;">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="title_all_box style_three dark_color mb-5">
                        <div class="title_sections three">
                            <div class="before_title" style="color: #ef4444 !important;">Section Two</div>
                            <h2 style="color: #1e293b !important;">Comprehensive Details</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature_box_content text-center p-4">
                        <div class="icon mb-3" style="font-size: 2.5rem; color: #38bdf8;">
                            <i class="bi bi-layers"></i>
                        </div>
                        <h4 style="color: #0f172a;">Modular Structures</h4>
                        <p style="color: #334155; font-size: 0.95rem; line-height: 1.6; margin-bottom: 0;">
                            Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature_box_content text-center p-4">
                        <div class="icon mb-3" style="font-size: 2.5rem; color: #38bdf8;">
                            <i class="bi bi-speedometer2"></i>
                        </div>
                        <h4 style="color: #0f172a;">High Performance</h4>
                        <p style="color: #334155; font-size: 0.95rem; line-height: 1.6; margin-bottom: 0;">
                            Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature_box_content text-center p-4">
                        <div class="icon mb-3" style="font-size: 2.5rem; color: #38bdf8;">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4 style="color: #0f172a;">Secure Environments</h4>
                        <p style="color: #334155; font-size: 0.95rem; line-height: 1.6; margin-bottom: 0;">
                            Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="pd_bottom_80"></div>
    </section>
@endsection

@section('extra_styles')
    <style>
        /* Core layout styling alignment updates */
        .lorem-parallax-section {
            position: relative;
            overflow: hidden;
            width: 100%;
            background-color: transparent !important;
        }

        /* --- Background Matrix Layer 1 Config --- */
        #layout-parallax-one::before {
            content: '';
            position: absolute;
            top: -35%;
            left: 0;
            width: 100%;
            height: 170%;
            background-image: linear-gradient(rgba(15, 23, 42, 0.72), rgba(15, 23, 42, 0.72)), 
                              url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&q=80&w=1600');
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
            transform: translate3d(0, var(--layout-parallax-one-offset, 0px), 0);
            will-change: transform;
            z-index: 1;
        }

        /* --- Background Matrix Layer 2 Config --- */
        #layout-parallax-two::before {
            content: '';
            position: absolute;
            top: -35%;
            left: 0;
            width: 100%;
            height: 170%;
            background-image: linear-gradient(rgba(248, 250, 252, 0.88), rgba(248, 250, 252, 0.88)), 
                              url('https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&q=80&w=1600');
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
            transform: translate3d(0, var(--layout-parallax-two-offset, 0px), 0);
            will-change: transform;
            z-index: 1;
        }

        .feature_box_content {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }

        .feature_box_content:hover {
            border-color: #38bdf8 !important;
            box-shadow: 0 15px 35px rgba(56, 189, 248, 0.18);
            transform: translateY(-5px);
        }
        
        /* Reveal view transitions */
        .reveal-section {
            opacity: 0;
            transition: all 0.85s cubic-bezier(0.215, 0.61, 0.355, 1);
            will-change: transform, opacity;
        }

        .reveal-fade {
            transform: translateY(0);
        }

        .reveal-zoom-fast {
            transform: scale(0.98) translateY(20px);
        }

        .reveal-section.is-visible {
            opacity: 1;
        }

        .reveal-section.reveal-fade.is-visible {
            transform: none;
        }

        .reveal-section.reveal-zoom-fast.is-visible {
            transform: scale(1) translateY(0);
        }

        /* Graceful degradation block for smaller views or low performance profiles */
        @media (max-width: 991px) {
            #layout-parallax-one::before,
            #layout-parallax-two::before {
                height: 100% !important;
                top: 0 !important;
                transform: none !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal-section {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
            #layout-parallax-one::before,
            #layout-parallax-two::before {
                transform: none !important;
            }
        }
    </style>
@endsection

@section('extra_scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Structural Fade Reveal Setup via IntersectionObserver
            const itemsToReveal = document.querySelectorAll(".reveal-section");
            if (itemsToReveal.length > 0 && "IntersectionObserver" in window) {
                const layoutObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;
                        entry.target.classList.add("is-visible");
                        layoutObserver.unobserve(entry.target);
                    });
                }, {
                    threshold: 0.10,
                    rootMargin: "0px 0px -4% 0px"
                });
                itemsToReveal.forEach(el => layoutObserver.observe(el));
            }

            // 2. Fallback Multi-Axis Parallax Engine Core
            const p1 = document.getElementById('layout-parallax-one');
            const p2 = document.getElementById('layout-parallax-two');
            
            if ((p1 || p2) && !window.matchMedia('(prefers-reduced-motion: reduce)').matches && window.innerWidth > 991) {
                let layoutTicking = false;

                function computeParallaxMatrix() {
                    // Layer 1 Matrix: Slower Speed Factor (-0.16)
                    if (p1) {
                        const bounds1 = p1.getBoundingClientRect();
                        if (bounds1.top < window.innerHeight && bounds1.bottom > 0) {
                            const offsetValue1 = bounds1.top * -0.16;
                            p1.style.setProperty('--layout-parallax-one-offset', `${offsetValue1}px`);
                        }
                    }

                    // Layer 2 Matrix: Deeper Speed Factor (-0.32)
                    if (p2) {
                        const bounds2 = p2.getBoundingClientRect();
                        if (bounds2.top < window.innerHeight && bounds2.bottom > 0) {
                            const offsetValue2 = bounds2.top * -0.32;
                            p2.style.setProperty('--layout-parallax-two-offset', `${offsetValue2}px`);
                        }
                    }
                    layoutTicking = false;
                }

                // Attach across multiple listeners to bypass layout structural blockades safely
                window.addEventListener('scroll', function() {
                    if (!layoutTicking) {
                        window.requestAnimationFrame(computeParallaxMatrix);
                        layoutTicking = true;
                    }
                }, { passive: true });

                document.addEventListener('scroll', function() {
                    if (!layoutTicking) {
                        window.requestAnimationFrame(computeParallaxMatrix);
                        layoutTicking = true;
                    }
                }, true);

                // Run an initial configuration calibration cycle
                computeParallaxMatrix();
            }
        });
    </script>
@endsection