@php
    $reseller = $reseller ?? (app()->bound('tenant_reseller') ? app('tenant_reseller') : null);

    if ($reseller) {
        $resellerSettings = $reseller->getLandingPageSettings();
        // Overlay reseller settings on top of platform defaults
        $settings = array_merge($settings ?? [], $resellerSettings);

        $brandName = (string) ($resellerSettings['brand_name'] ?: $reseller->brand_name ?: $reseller->company_name ?: $reseller->name);
        $brandLogo = !empty($reseller->brand_logo) ? asset('storage/' . $reseller->brand_logo) : null;
        $supportPhone = (string) (!empty($resellerSettings['phone']) ? $resellerSettings['phone'] : ($reseller->support_phone ?: $reseller->phone ?: ''));
        $supportEmail = (string) (!empty($resellerSettings['email']) ? $resellerSettings['email'] : ($reseller->support_email ?: $reseller->email ?: ('support@' . request()->getHost())));
        $activeHours = (string) ($resellerSettings['active_hours'] ?? '10AM - 6PM');

        $loginUrl = (! empty($reseller->custom_domain) && $reseller->custom_domain_verified_at)
            ? 'https://' . $reseller->custom_domain . '/login'
            : url(($reseller->username ?: $reseller->id) . '/' . $reseller->id . '/login');

        $registerUrl = (! empty($reseller->custom_domain) && $reseller->custom_domain_verified_at)
            ? 'https://' . $reseller->custom_domain . '/register'
            : url(($reseller->username ?: $reseller->id) . '/' . $reseller->id . '/register');

        $homeUrl = (! empty($reseller->custom_domain) && $reseller->custom_domain_verified_at)
            ? 'https://' . $reseller->custom_domain
            : url('/' . ($reseller->username ?: $reseller->id));

        $aboutUs = $resellerSettings['about_us'] ?? ($brandName . ' is a reliable telecom & voice messaging solution provider delivering secure connectivity, high-speed call routing, voice broadcasting, and enterprise messaging services.');
        $copyrightText = $resellerSettings['copyright_text'] ?? ('© ' . date('Y') . ' ' . $brandName . ', all rights reserved.');
        $facebookUrl = (string) ($resellerSettings['facebook_url'] ?? '');
        $twitterUrl = (string) ($resellerSettings['twitter_url'] ?? '');
        $youtubeUrl = (string) ($resellerSettings['youtube_url'] ?? '');
    } else {
        $brandName = (string) ($settings['brand_name'] ?? config('app.name', 'Softcents SMS'));
        $brandLogo = file_exists(public_path('logo.png')) ? url('logo.png') : url('uploads/25/11/1763435128-702.svg');
        $supportPhone = (string) ($settings['phone'] ?? '09617510222');
        $supportEmail = (string) ($settings['email'] ?? 'support@softcents.com');
        $activeHours = (string) ($settings['active_hours'] ?? '10AM - 5PM');
        $loginUrl = url('/login');
        $registerUrl = url('/register');
        $homeUrl = url('/');
        $aboutUs = $settings['about_us'] ?? 'SoftCents Systems is a trusted SMSC & Telecom Solution provider delivering secure connectivity, high-speed SMS routing, Bulk SMS, and enterprise messaging services with reliable uptime and advanced telecom automation.';
        $copyrightText = $settings['copyright_text'] ?? ('© ' . date('Y') . ' Softcents SMS, all rights reserved.');
        $facebookUrl = (string) ($settings['facebook_url'] ?? '');
        $twitterUrl = (string) ($settings['twitter_url'] ?? '');
        $youtubeUrl = (string) ($settings['youtube_url'] ?? '');
    }
@endphp
<!DOCTYPE html>
<html lang="en" dir="auto">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $brandName }} | Voice SMS Platform</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ $brandLogo ?: url('favicon.png') }}">
<link rel="stylesheet" href="{{ url('/') }}/web/css/bootstrap.min.css" />
<link rel="stylesheet" href="{{ url('/') }}/web/css/swiper-bundle.min.css" />
<link rel="stylesheet" href="{{ url('/') }}/web/fonts/fontawesome/css/fontawesome-all.min.css" />
<link rel="stylesheet" href="{{ url('/') }}/assets/css/toastr.min.css">
<link rel="stylesheet" href="{{ url('/') }}/web/css/lity.min.css" />
<link rel="stylesheet" href="{{ url('/') }}/web/css/style.css" />


</head>

<body>
    <style>
/* Hide mobile-only elements on desktop */
@media (min-width: 1000px) {
    .mobile-sidebar-auth {
        display: none !important;
    }
    .sidebar-btn {
        display: none !important;
    }
    .mobile-header-auth-btn {
        display: none !important;
    }
}

/* Mobile & Tablet view */
@media (max-width: 999px) {
    .mobile-sidebar-auth {
        display: block !important;
    }
    .sidebar-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 20px !important;
        width: 38px !important;
        height: 38px !important;
        border-radius: 8px !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        background: rgba(255, 255, 255, 0.1) !important;
        color: #ffffff !important;
    }
    .header-button-group a.mobile-header-auth-btn {
        display: inline-flex !important;
        align-items: center;
        text-decoration: none;
    }
    .header-button-group {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
    }
}

@media (max-width: 480px) {
    .header-button-group a.mobile-header-auth-btn {
        padding: 6px 12px !important;
        font-size: 13px !important;
    }
    .header-logo img {
        max-width: 115px !important;
    }
}

.mobile-sidebar-auth .btn {
    text-transform: none;
}
.header-button-group .btn-outline-light:hover {
    background: #ffffff !important;
    color: #0d0d16 !important;
}
</style>

<div class="overlay"></div>
<!-- header-section -->
<header class="header-section">
    <div class="header-top clearfix">
        <div class="container">
            <div class="row justify-content-between py-1">
                <div class="col-md-9 contact align-self-center">
                    <ul>
                        @if(!empty($supportPhone))
                        <li><img src="{{ url('/') }}/web/img/Calling.png" alt="Not found"> {{ $supportPhone }}@if(!empty($activeHours)) ({{ $activeHours }})@endif</li>
                        @endif
                        @if(!empty($supportEmail))
                        <li><img src="{{ url('/') }}/web/img/Message.png" alt="Not found">{{ $supportEmail }}</li>
                        @endif
                    </ul>
                </div>
                <div class="col-md-3">
                    <div class="right-header">
                        <div class="language-change">
                            <div class="dropdown">
                                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    English
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ url('/') }}/?lang=en">English</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/') }}/?lang=bn">Bengali</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="text-end social-icons align-self-center pe-0">
                            <ul>
                                @if(!empty($twitterUrl))
                                <li>
                                    <a href="{{ $twitterUrl }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ url('/') }}/uploads/24/06/1717500376_665ef9d8918ad.svg" alt="icon">
                                    </a>
                                </li>
                                @endif
                                @if(!empty($facebookUrl))
                                <li>
                                    <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ url('/') }}/uploads/24/06/1717500376_665ef9d89a329.svg" alt="icon">
                                    </a>
                                </li>
                                @endif
                                @if(!empty($youtubeUrl))
                                <li>
                                    <a href="{{ $youtubeUrl }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ url('/') }}/uploads/24/06/1717500376_665ef9d89b3c2.svg" alt="icon">
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container clearfix header-menu">
        <div class="header-wrapper">
            <a href="{{ $homeUrl }}" class="header-logo">
                @if(!empty($brandLogo))
                    <img src="{{ $brandLogo }}" alt="{{ $brandName }}" style="max-height: 48px; width: auto; object-fit: contain;" />
                @else
                    <span class="fs-4 fw-bold text-white tracking-wide">{{ $brandName }}</span>
                @endif
            </a>
            <div class="header-main-menu-wrapper mobile-menu">
                <div class="sidebar-mobile-header mobile-sidebar">
                    <a href="{{ $homeUrl }}" class="header-logo header-mobile-logo">
                        @if(!empty($brandLogo))
                            <img src="{{ $brandLogo }}" alt="{{ $brandName }}" style="max-height: 42px; width: auto; object-fit: contain;" />
                        @else
                            <span class="fs-5 fw-bold text-white tracking-wide">{{ $brandName }}</span>
                        @endif
                    </a>

                    <button class="sidebar-close-btn" type="button" aria-label="Close Menu">
                        <i class="far fa-times" aria-hidden="true"></i>
                    </button>
                </div>

                <ul>
                    <li><a href="{{ $homeUrl }}">Home</a></li>
                    <li><a href="{{ $homeUrl }}#about">About Us</a></li>
                    <li><a href="{{ $homeUrl }}#pricing">Pricing</a></li>
                    <li><a href="{{ $homeUrl }}#faqs">FAQs</a></li>
                    <li><a href="{{ $homeUrl }}#contact">Contact Us</a></li>
                </ul>

                <!-- Mobile Drawer Auth Buttons (Strictly Mobile Only) -->
                <div class="mobile-sidebar-auth mt-4 pt-3 border-top d-block d-lg-none">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn theme-btn w-100 py-2 d-flex align-items-center justify-content-center" style="border-radius: 8px;">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                    @else
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ $registerUrl }}" class="btn theme-btn w-100 py-2 fw-semibold d-flex align-items-center justify-content-center" style="border-radius: 8px; font-size: 15px;">
                                <i class="fas fa-user-plus me-2"></i> Register
                            </a>
                            <a href="{{ $loginUrl }}" class="btn btn-outline-primary w-100 py-2 fw-semibold d-flex align-items-center justify-content-center" style="border: 2px solid #4876FF; color: #4876FF; border-radius: 8px; font-size: 15px;">
                                <i class="fas fa-sign-in-alt me-2"></i> Login
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            <div class="header-button-group d-flex align-items-center">
@auth
                <!-- Desktop button -->
                <a href="{{ url('/dashboard') }}" class="btn theme-btn header-nav-btn d-none d-lg-inline-block px-3 py-2 fw-semibold" style="border-radius: 6px;">
                    <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                </a>
                <!-- Mobile button -->
                <a href="{{ url('/dashboard') }}" class="btn theme-btn mobile-header-auth-btn d-inline-flex d-lg-none align-items-center" style="border-radius: 6px; font-size: 13px; padding: 6px 12px !important;">
                    <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                </a>
@else
                <!-- Desktop buttons -->
                <a href="{{ $loginUrl }}" class="btn btn-outline-light header-nav-btn d-none d-lg-inline-block px-3 py-2 fw-semibold" style="border-radius: 6px; border: 1.5px solid rgba(255,255,255,0.4); color: #fff;">
                    <i class="fas fa-sign-in-alt me-1"></i> Login
                </a>
                <a href="{{ $registerUrl }}" class="btn theme-btn header-nav-btn d-none d-lg-inline-block px-3 py-2 fw-semibold" style="border-radius: 6px;">
                    <i class="fas fa-user-plus me-1"></i> Register
                </a>

                <!-- Mobile top navbar: Clean Login button -->
                <a href="{{ $loginUrl }}" class="btn btn-outline-light mobile-header-auth-btn d-inline-flex d-lg-none align-items-center" style="border-radius: 6px; border: 1.5px solid rgba(255,255,255,0.6); color: #fff; font-size: 13px; padding: 6px 14px; font-weight: 600;">
                    <i class="fas fa-sign-in-alt me-1"></i> Login
                </a>
@endauth
                <!-- Mobile 3-dot Menu Toggle Button (Strictly Mobile Only) -->
                <button class="sidebar-btn ms-2 d-inline-flex d-lg-none" type="button" aria-label="Toggle Navigation">
                    <i class="fas fa-ellipsis-v" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
</header>

        <section class="banner-section" data-background="{{ asset('web/img/banner/banner.jpg') }}" style="background-color: #0d0d16; background-image: url('{{ asset('web/img/banner/banner.jpg') }}'); background-repeat: no-repeat; background-size: cover; background-position: center;">
        <div class="container py-0 my-0 my-lg-5 py-lg-5">
            <div class="banner-section-wrapper">
                <div class="row align-items-center">
                    <div class="col-lg-6 mt-4 mt-md-0">
                        <div class="banner-content">
                            <h1>
                                {{ $settings['slider_title'] ?? 'বাল্ক এসএমএস সেবা' }}

@php
    $rawKws = $settings['slider_keywords'] ?? 'Voice OTP, Audio Broadcast, Bulk Calling, IVR Campaign';
    $kwList = is_array($rawKws) ? $rawKws : array_values(array_filter(array_map('trim', explode(',', (string)$rawKws))));
    $kwList = array_values(array_filter($kwList, function($item) {
        return !stripos($item, 'masking');
    }));
    if (empty($kwList)) {
        $kwList = ['Voice OTP', 'Audio Broadcast', 'Bulk Calling', 'IVR Campaign'];
    }
    $kwJson = json_encode(['targets' => $kwList], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    $firstKw = $kwList[0];
@endphp
                                <span data-typer-targets='{!! $kwJson !!}'>{{ $firstKw }}</span>
                            </h1>
                            <p>
                                আপনার ব্যবসার বার্তা এখন পৌঁছাবে আরও দ্রুত ও নির্ভরযোগ্যভাবে।
আমরা আপনার জন্য সব ধরনের বাল্ক এসএমএস কমিউনিকেশন সহজ করে দিই।
                            </p>

                            <div class="demo-btn-group">
                                <a href="#pricing"
                                    class="btn theme-btn">Buy Now<i
                                        class="fas fa-arrow-right ms-1"></i></a>
                                <a href="#videoModal" data-bs-toggle="modal" class="mt-1 video-button">
                                    <span class="play-button"></span>
                                    <span>Watch Video</span>
                                </a>
                            </div>

                            <!-- Video Modal -->
                            <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="videoModalLabel">Video</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="embed-responsive embed-responsive-16by9">
                                                <iframe class="embed-responsive-item"
                                                    src="https://www.youtube.com"
                                                    allowfullscreen></iframe>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-6 d-none d-md-block">
                        <div class="banner-img">
                            <img src="{{ url('/') }}/uploads/24/05/1716727714-677.png"
                                alt="banner-img" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- envato-f-section -->
    <section class="envato-section">
        <div class="container envato-wrp">
            <div class="row justify-content-around">
                                    <div class="col-sm-6 col-xl-3 mt-3 mt-xl-0">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                                                    <img src="{{ url('/') }}/uploads/24/01/1706160530_65b1f192d4607.png"
                                        alt="1100+" />
                                                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4>1100+</h4>
                                <p>Happy Customers</p>
                            </div>
                        </div>
                    </div>
                                    <div class="col-sm-6 col-xl-3 mt-3 mt-xl-0">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                                                    <img src="{{ url('/') }}/uploads/24/01/1706160530_65b1f192d8f41.png"
                                        alt="24x7 Support" />
                                                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4>24x7 Support</h4>
                                <p>Customer can get help</p>
                            </div>
                        </div>
                    </div>
                                    <div class="col-sm-6 col-xl-3 mt-3 mt-xl-0">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                                                    <img src="{{ url('/') }}/uploads/24/01/1706160530_65b1f192d9a4a.png"
                                        alt="Reliable Delivery" />
                                                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4>Reliable Delivery</h4>
                                <p>Confidently deliver your SMS</p>
                            </div>
                        </div>
                    </div>
                                    <div class="col-sm-6 col-xl-3 mt-3 mt-xl-0">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                                                    <img src="{{ url('/') }}/uploads/24/01/1706160530_65b1f192d9ff6.png"
                                        alt="API Access" />
                                                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4>API Access</h4>
                                <p>We are giving free API</p>
                            </div>
                        </div>
                    </div>
                            </div>
        </div>
    </section>

    <!-- our-feature-contact-section -->
    <section class="our-feature-section mt-xl-3" id="about">
        <div class="container">
            <div class="section-title text-center">
                <h2> যোগাযোগ করুন</h2>
                <p>
                    যেকোনো সহায়তা, সার্ভিস বা ব্যবসায়িক তথ্যের জন্য আমাদের সঙ্গে যোগাযোগ করুন। আমরা সর্বদা আপনার পাশে আছি। <br />
                </p>
            </div>
            <div class="row">
                                    <div class="col-xl-4 col-md-6">
                        <div class="feature-items">
                            <div class="flex-shrink-0">
                                                                    <img src="{{ url('/') }}/uploads/24/05/1716729000_665334a8196c1.png"
                                        alt="API Access" />
                                                            </div>
                            <h4>তাৎক্ষণিক বার্তা পাঠান</h4>
                            <p>ক্লায়েন্ট ও টিম মেম্বারদের কাছে মুহূর্তেই বার্তা পাঠান—সহজ, দ্রুত এবং নির্ভরযোগ্য।</p>
                        </div>
                    </div>
                                    <div class="col-xl-4 col-md-6">
                        <div class="feature-items">
                            <div class="flex-shrink-0">
                                                                    <img src="{{ url('/') }}/uploads/24/05/1716729000_665334a819810.png"
                                        alt="API Access" />
                                                            </div>
                            <h4>তাৎক্ষণিক আপডেট ও যোগাযোগ</h4>
                            <p>আপনার ক্লায়েন্ট বা টিমের সাথে সাথে গুরুত্বপূর্ণ তথ্য শেয়ার করুন এবং দ্রুত যোগাযোগ বজায় রাখুন।</p>
                        </div>
                    </div>
                                    <div class="col-xl-4 col-md-6">
                        <div class="feature-items">
                            <div class="flex-shrink-0">
                                                                    <img src="{{ url('/') }}/uploads/24/05/1716729000_665334a819924.png"
                                        alt="API Access" />
                                                            </div>
                            <h4>প্রতিদিনের যোগাযোগকে সহজ করুন</h4>
                            <p>আপনার দৈনন্দিন যোগাযোগ ব্যক্তিগতকরণ করুন এবং মূল্যবান সময় সাশ্রয় করুন।</p>
                        </div>
                    </div>
                            </div>
        </div>
    </section>

    <!-- service-access-provider-section -->
    <section class="service-provide-section">
        <div class="container">
            <div class="row justify-content-around">
                <div class="col-md-6 service-banner-img">
                    <img src="{{ url('/') }}/uploads/24/05/1716728247-991.png"
                        alt="banner-img" />
                </div>
                <div class="col-md-6 align-self-center">
                    <h2 class="mt-5 mt-sm-0">রিয়েল-টাইম ডেলিভারি এক্সেস</h2>

                    <p class="short-description my-3">আমাদের দ্রুত ও নির্ভরযোগ্য রিয়েল-টাইম ডেলিভারি সিস্টেমের মাধ্যমে আপনার সব বার্তা মুহূর্তেই গ্রাহকের কাছে পৌঁছে যায়।</p>
                    <p>আমাদের প্ল্যাটফর্ম রিয়েল-টাইম ডেলিভারি ট্র্যাকিং সমর্থন করে, যেখানে আপনি প্রতিটি এসএমএসের অবস্থা লাইভ দেখতে পারবেন। দ্রুত ডেলিভারি, নির্ভরযোগ্য সংযোগ এবং উচ্চ আপটাইম—সবকিছু একসাথে পেয়ে আপনার ব্যবসার যোগাযোগ আরও সহজ ও শক্তিশালী হবে। তাৎক্ষণিক আপডেট, OTP, নোটিফিকেশন বা প্রমোশনাল বার্তা—সব ধরনের এসএমএসের গ্যারান্টিযুক্ত ডেলিভারি নিশ্চিত করি আমরা।</p>

                    <div class="mt-4 text-center text-md-start">
                        <a href="#pricing"
                            class="btn theme-btn ">Let’s Give a Try<i
                                class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- premium-section -->
    <section class="premium-product-section" id="services">
        <div class="container">

            <div class="section-title text-center">
                <h2 class="mb-0">Services We Provide</h2>
            </div>

            <div class="slider-container">
                <div class="swiper-btn next1"><i class="far fa-arrow-right"></i></div>
                <div class="swiper-btn prev1"><i class="far fa-arrow-left"></i></div>
                <div class="premium-product-slide swiper-container pb-5">
                    <div class="swiper-wrapper">
                                                    <div class="swiper-slide">
                                <div class="card product-card">
                                    <div class="flex-shrink-0">
                                        <img src="{{ url('/') }}/uploads/24/05/1716728162-403.png"
                                            alt="Voice Broadcast" />
                                    </div>
                                    <div class="card-body">
                                        <h5 class="mb-2">Voice Broadcast</h5>
                                        <p class="mb-1">যেকোনো সাধারণ মোবাইল নম্বরে প্রি-রেকর্ডেড ভয়েস বা অডিও বার্তা সহজে পাঠানোর আধুনিক মাধ্যম। সব অপারেটরে দ্রুত ডেলিভারি ও হাই কনকারেন্সি কল নিশ্চিত করে...</p>
                                        <div class="mt-4 text-center text-md-start">
                                            <a href="{{ $registerUrl }}"
                                                class="read-more">Get Started <i
                                                    class="fas fa-arrow-right ms-2"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                                    <div class="swiper-slide">
                                <div class="card product-card">
                                    <div class="flex-shrink-0">
                                        <img src="{{ url('/') }}/uploads/24/05/1716728176-643.png"
                                            alt="Voice OTP Service" />
                                    </div>
                                    <div class="card-body">
                                        <h5 class="mb-2">Voice OTP Service</h5>
                                        <p class="mb-1">গ্রাহকের কাছে তাৎক্ষণিক স্বয়ংক্রিয় ভয়েস কলের মাধ্যমে ওটিপি (OTP) ও সিকিউরিটি ভেরিফিকেশন পৌঁছে দেওয়ার নির্ভরযোগ্য মাধ্যম। SMS ফেইলার ছাড়াই শতভাগ ডেলিভারি...</p>
                                        <div class="mt-4 text-center text-md-start">
                                            <a href="{{ $registerUrl }}"
                                                class="read-more">Get Started <i
                                                    class="fas fa-arrow-right ms-2"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                                    <div class="swiper-slide">
                                <div class="card product-card">
                                    <div class="flex-shrink-0">
                                        <img src="{{ url('/') }}/uploads/24/05/1716728189-937.png"
                                            alt="Api Service" />
                                    </div>
                                    <div class="card-body">
                                        <h5 class="mb-2">Api Service</h5>
                                        <p class="mb-1">আপনার সফটওয়্যার, অ্যাপ বা ওয়েবসাইটের সাথে SMS পাঠানোর সুবিধা ইন্টিগ্রেট করতে আমাদের সহজ ও নিরাপদ API ব্যবহার করতে পারেন। OTP, অ্যালার্ট, নোটিফিকেশন...</p>
                                        <div class="mt-4 text-center text-md-start">
                                            <a href="{{ url('/') }}/services/3"
                                                class="read-more">Read More <i
                                                    class="fas fa-arrow-right ms-2"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                            </div>
                    <div class="swiper-scrollbar"></div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="faqs-section" id="faqs">
        <div class="container">
            <div class="section-title text-center">
                <h2 class="mb-0">প্রায়শই জিজ্ঞাসিত প্রশ্নাবলী (FAQ)</h2>
            </div>
            <div class="row justify-content-between">
                <div class="col-lg-6">
                    <div class="accordion" id="accordionExample">
                                                    <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne-5" aria-expanded="false"
                                        aria-controls="collapseOne-5">
                                        আমি কতগুলো SMS পাঠাতে বা পেতে পারবো?
                                    </button>
                                </h2>
                                <div id="collapseOne-5" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>আপনার কেনা প্যাকেজ অনুযায়ী নির্দিষ্ট পরিমাণ SMS পাঠানো যাবে। বেশি প্রয়োজন হলে আপনি অতিরিক্ত ক্রেডিট যোগ করতে পারবেন।</p>
                                    </div>
                                </div>
                            </div>
                                                    <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne-4" aria-expanded="false"
                                        aria-controls="collapseOne-4">
                                        SMS Gateway কি নিরাপদ?
                                    </button>
                                </h2>
                                <div id="collapseOne-4" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>হ্যাঁ—আমাদের SMS Gateway উন্নত এনক্রিপশন, ফায়ারওয়াল এবং আধুনিক নিরাপত্তা প্রযুক্তি দ্বারা সুরক্ষিত। আপনার ডেটা সর্বদা নিরাপদ থাকে।</p>
                                    </div>
                                </div>
                            </div>
                                                    <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne-3" aria-expanded="false"
                                        aria-controls="collapseOne-3">
                                        ৩. SMS পাঠানোর কোনো সীমা আছে কি?
                                    </button>
                                </h2>
                                <div id="collapseOne-3" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>হ্যাঁ, প্রতিটি প্যাকেজের বার্তা পাঠানোর আলাদা সীমা রয়েছে। আপনার প্রয়োজন অনুযায়ী আমরা বড় প্যাকেজও প্রদান করি।</p>
                                    </div>
                                </div>
                            </div>
                                                    <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne-2" aria-expanded="false"
                                        aria-controls="collapseOne-2">
                                        আমি কি যেকোনো মোবাইল নম্বরে SMS পাঠাতে পারবো?
                                    </button>
                                </h2>
                                <div id="collapseOne-2" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>হ্যাঁ, আপনি দেশের সমস্ত সক্রিয় মোবাইল নম্বরে SMS পাঠাতে পারবেন। তবে অপারেটর নীতি লঙ্ঘনকারী বা ব্ল্যাকলিস্ট নম্বরে পাঠানো যাবে না।</p>
                                    </div>
                                </div>
                            </div>
                                                    <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne-1" aria-expanded="false"
                                        aria-controls="collapseOne-1">
                                        SMS API বা SMS Gateway API কী?
                                    </button>
                                </h2>
                                <div id="collapseOne-1" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>SMS API হলো এমন একটি সিস্টেম যা আপনার সফটওয়্যার, অ্যাপ বা ওয়েবসাইট থেকে স্বয়ংক্রিয়ভাবে SMS পাঠাতে সাহায্য করে। SMS Gateway API বার্তাকে দ্রুত ও নিরাপদভাবে গ্রাহকের ফোনে পৌঁছে দেয়।</p>
                                    </div>
                                </div>
                            </div>
                                            </div>
                </div>
                <div class="faq-right-img col-lg-5 align-self-center">
                    <div class="mx-auto">
                        <img src="{{ url('/') }}/uploads/24/05/1716728058-697.png"
                            alt="" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    

    <!-- pricing-section -->
    <style>
.pricing-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease !important;
    background: #ffffff;
}
.pricing-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 36px rgba(72, 118, 255, 0.18) !important;
}
.popular-card {
    transform: scale(1.02);
}
.popular-card:hover {
    transform: scale(1.02) translateY(-8px);
}
@media (max-width: 1199px) {
    .popular-card {
        transform: none;
    }
    .popular-card:hover {
        transform: translateY(-6px);
    }
}
.pricing-plan-btn-primary {
    background: linear-gradient(135deg, #4876FF, #2563eb) !important;
    color: #ffffff !important;
    border: none !important;
    transition: all 0.3s ease;
}
.pricing-plan-btn-primary:hover {
    background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;
    box-shadow: 0 4px 15px rgba(72, 118, 255, 0.4) !important;
    color: #ffffff !important;
}
.pricing-plan-btn-outline {
    background: transparent !important;
    color: #4876FF !important;
    border: 2px solid #4876FF !important;
    transition: all 0.3s ease;
}
.pricing-plan-btn-outline:hover {
    background: #4876FF !important;
    color: #ffffff !important;
    box-shadow: 0 4px 15px rgba(72, 118, 255, 0.3) !important;
}
</style>

<section class="pricing-plan-section plans-list " id="pricing">
    <div class="container py-4">
        <div class="section-title text-center mb-5">
            <h2 class="fw-bold">Our Pricing Plan</h2>
            <p class="text-muted mt-2" style="font-size: 16px;">Transparent SMS rates with maximum delivery speed and reliable gateway routing</p>
        </div>
        <div class="row g-4 justify-content-center">
                                    <div class="col-xl-3 col-lg-6 col-md-6 col-12 d-flex">
                <div class="card pricing-card w-100 border-0 rounded-4 overflow-hidden d-flex flex-column " style="box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07); position: relative; border: 1px solid #eef2f7 !important;">
                    
                    
                    <div class="card-header py-4 px-4 border-0 text-center" style="background: #fafbfe;">
                        <h4 class="fw-bold mb-2 text-dark" style="font-size: 1.25rem;">Starter Package</h4>
                        
                        <div class="pricing-price my-2">
                            <span class="fs-2 fw-bolder text-primary">{{ $settings['plan_starter_price'] ?? '500.00' }}৳</span>
                            <span class="text-muted small d-block">/ 6 monthly</span>
                        </div>
                    </div>

                    <div class="card-body px-4 py-3 d-flex flex-column flex-grow-1">
                        <!-- Tariff Rate Box -->
                        <div class="tariff-box p-3 rounded-3 mb-3" style="background: #f8faff; border: 1px dashed #cbd5e1;">
                            <div class="text-uppercase text-muted fw-bold mb-2 text-center" style="font-size: 11px; letter-spacing: 0.8px;">
                                <i class="fas fa-phone-volume me-1 text-primary"></i> Voice Call Tariff
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom border-light">
                                <span class="small fw-semibold text-secondary">
                                    <i class="fas fa-bolt text-warning me-1"></i> Pulse Rate:
                                </span>
                                <span class="fw-bold text-dark font-monospace">৳{{ $settings['plan_starter_rate'] ?? $settings['plan_starter_non_masking'] ?? '0.35' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-1">
                                <span class="small fw-semibold text-secondary">
                                    <i class="fas fa-stopwatch text-primary me-1"></i> Pulse Duration:
                                </span>
                                <span class="fw-bold text-dark font-monospace">{{ $settings['plan_starter_pulse'] ?? '15 Sec' }}</span>
                            </div>
                        </div>

                        <!-- Features List -->
                        <div class="features-list mb-3 flex-grow-1">
                            <ul class="list-unstyled mb-0" style="font-size: 13.5px; line-height: 1.6;">
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>MNP Charge</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Sender ID</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Inbox Facility</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>HTTP API Access</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Auto Backup Gateway Routing</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Can Send OTP SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Fast Delivery Speed</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Delivery Report</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Validity :1y to 5Years</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>File to SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Dynamic SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Group SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Online Payment (Bkash Auto)</span>
                                </li>
                                                            </ul>
                        </div>

                        <!-- CTA Button -->
                        <div class="mt-auto pt-2">
                            <a href="{{ $registerUrl }}" class="btn pricing-plan-btn-outline w-100 py-2 fw-bold rounded-pill text-uppercase" style="letter-spacing: 0.5px; font-size: 14px;">
                                <i class="fas fa-shopping-cart me-1"></i> Buy Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
                                    <div class="col-xl-3 col-lg-6 col-md-6 col-12 d-flex">
                <div class="card pricing-card w-100 border-0 rounded-4 overflow-hidden d-flex flex-column " style="box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07); position: relative; border: 1px solid #eef2f7 !important;">
                    
                    
                    <div class="card-header py-4 px-4 border-0 text-center" style="background: #fafbfe;">
                        <h4 class="fw-bold mb-2 text-dark" style="font-size: 1.25rem;">Basic Package</h4>
                        
                        <div class="pricing-price my-2">
                            <span class="fs-2 fw-bolder text-primary">{{ $settings['plan_basic_price'] ?? '1,250.00' }}৳</span>
                            <span class="text-muted small d-block">/ yearly</span>
                        </div>
                    </div>

                    <div class="card-body px-4 py-3 d-flex flex-column flex-grow-1">
                        <!-- Tariff Rate Box -->
                        <div class="tariff-box p-3 rounded-3 mb-3" style="background: #f8faff; border: 1px dashed #cbd5e1;">
                            <div class="text-uppercase text-muted fw-bold mb-2 text-center" style="font-size: 11px; letter-spacing: 0.8px;">
                                <i class="fas fa-phone-volume me-1 text-primary"></i> Voice Call Tariff
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom border-light">
                                <span class="small fw-semibold text-secondary">
                                    <i class="fas fa-bolt text-warning me-1"></i> Pulse Rate:
                                </span>
                                <span class="fw-bold text-dark font-monospace">৳{{ $settings['plan_basic_rate'] ?? $settings['plan_basic_non_masking'] ?? '0.32' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-1">
                                <span class="small fw-semibold text-secondary">
                                    <i class="fas fa-stopwatch text-primary me-1"></i> Pulse Duration:
                                </span>
                                <span class="fw-bold text-dark font-monospace">{{ $settings['plan_basic_pulse'] ?? '15 Sec' }}</span>
                            </div>
                        </div>

                        <!-- Features List -->
                        <div class="features-list mb-3 flex-grow-1">
                            <ul class="list-unstyled mb-0" style="font-size: 13.5px; line-height: 1.6;">
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>MNP Charge</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Sender ID</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Inbox Facility</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>HTTP API Access</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Auto Backup Gateway Routing</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Can Send OTP SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Fast Delivery Speed</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Delivery Report</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Validity :1y to 5Years</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>File to SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Dynamic SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Group SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Online Payment (Bkash Auto)</span>
                                </li>
                                                            </ul>
                        </div>

                        <!-- CTA Button -->
                        <div class="mt-auto pt-2">
                            <a href="{{ $registerUrl }}" class="btn pricing-plan-btn-outline w-100 py-2 fw-bold rounded-pill text-uppercase" style="letter-spacing: 0.5px; font-size: 14px;">
                                <i class="fas fa-shopping-cart me-1"></i> Buy Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
                                    <div class="col-xl-3 col-lg-6 col-md-6 col-12 d-flex">
                <div class="card pricing-card w-100 border-0 rounded-4 overflow-hidden d-flex flex-column popular-card" style="box-shadow: 0 12px 35px rgba(72, 118, 255, 0.22); position: relative; border: 2px solid #4876FF !important;">
                    
                                        <div class="popular-ribbon position-absolute top-0 end-0 text-white fw-bold px-3 py-1 text-uppercase" style="background: linear-gradient(135deg, #4876FF, #00d2ff); font-size: 11px; letter-spacing: 0.5px; border-bottom-left-radius: 12px; z-index: 2;">
                        <i class="fas fa-fire me-1"></i> Most Popular
                    </div>
                    
                    <div class="card-header py-4 px-4 border-0 text-center" style="background: linear-gradient(180deg, #f0f4ff 0%, #ffffff 100%);">
                        <h4 class="fw-bold mb-2 text-dark" style="font-size: 1.25rem;">Standard Package</h4>
                        
                        <div class="pricing-price my-2">
                            <span class="fs-2 fw-bolder text-primary">{{ $settings['plan_standard_price'] ?? '2,500.00' }}৳</span>
                            <span class="text-muted small d-block">/ yearly</span>
                        </div>
                    </div>

                    <div class="card-body px-4 py-3 d-flex flex-column flex-grow-1">
                        <!-- Tariff Rate Box -->
                        <div class="tariff-box p-3 rounded-3 mb-3" style="background: #f8faff; border: 1px dashed #4876FF;">
                            <div class="text-uppercase text-muted fw-bold mb-2 text-center" style="font-size: 11px; letter-spacing: 0.8px;">
                                <i class="fas fa-phone-volume me-1 text-primary"></i> Voice Call Tariff
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom border-light">
                                <span class="small fw-semibold text-secondary">
                                    <i class="fas fa-bolt text-warning me-1"></i> Pulse Rate:
                                </span>
                                <span class="fw-bold text-dark font-monospace">৳{{ $settings['plan_standard_rate'] ?? $settings['plan_standard_non_masking'] ?? '0.30' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-1">
                                <span class="small fw-semibold text-secondary">
                                    <i class="fas fa-stopwatch text-primary me-1"></i> Pulse Duration:
                                </span>
                                <span class="fw-bold text-dark font-monospace">{{ $settings['plan_standard_pulse'] ?? '15 Sec' }}</span>
                            </div>
                        </div>

                        <!-- Features List -->
                        <div class="features-list mb-3 flex-grow-1">
                            <ul class="list-unstyled mb-0" style="font-size: 13.5px; line-height: 1.6;">
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>MNP Charge</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Sender ID</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Inbox Facility</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>HTTP API Access</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Auto Backup Gateway Routing</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Can Send OTP SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Fast Delivery Speed</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Delivery Report</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Validity :1y to 5Years</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>File to SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Dynamic SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Group SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Online Payment (Bkash Auto)</span>
                                </li>
                                                            </ul>
                        </div>

                        <!-- CTA Button -->
                        <div class="mt-auto pt-2">
                            <a href="{{ $registerUrl }}" class="btn pricing-plan-btn-primary w-100 py-2 fw-bold rounded-pill text-uppercase" style="letter-spacing: 0.5px; font-size: 14px;">
                                <i class="fas fa-shopping-cart me-1"></i> Buy Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
                                    <div class="col-xl-3 col-lg-6 col-md-6 col-12 d-flex">
                <div class="card pricing-card w-100 border-0 rounded-4 overflow-hidden d-flex flex-column " style="box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07); position: relative; border: 1px solid #eef2f7 !important;">
                    
                    
                    <div class="card-header py-4 px-4 border-0 text-center" style="background: #fafbfe;">
                        <h4 class="fw-bold mb-2 text-dark" style="font-size: 1.25rem;">Business Package</h4>
                        
                        <div class="pricing-price my-2">
                            <span class="fs-2 fw-bolder text-primary">{{ $settings['plan_business_price'] ?? '5,000.00' }}৳</span>
                            <span class="text-muted small d-block">/ yearly</span>
                        </div>
                    </div>

                    <div class="card-body px-4 py-3 d-flex flex-column flex-grow-1">
                        <!-- Tariff Rate Box -->
                        <div class="tariff-box p-3 rounded-3 mb-3" style="background: #f8faff; border: 1px dashed #cbd5e1;">
                            <div class="text-uppercase text-muted fw-bold mb-2 text-center" style="font-size: 11px; letter-spacing: 0.8px;">
                                <i class="fas fa-phone-volume me-1 text-primary"></i> Voice Call Tariff
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom border-light">
                                <span class="small fw-semibold text-secondary">
                                    <i class="fas fa-bolt text-warning me-1"></i> Pulse Rate:
                                </span>
                                <span class="fw-bold text-dark font-monospace">৳{{ $settings['plan_business_rate'] ?? $settings['plan_business_non_masking'] ?? '0.25' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-1">
                                <span class="small fw-semibold text-secondary">
                                    <i class="fas fa-stopwatch text-primary me-1"></i> Pulse Duration:
                                </span>
                                <span class="fw-bold text-dark font-monospace">{{ $settings['plan_business_pulse'] ?? '15 Sec' }}</span>
                            </div>
                        </div>

                        <!-- Features List -->
                        <div class="features-list mb-3 flex-grow-1">
                            <ul class="list-unstyled mb-0" style="font-size: 13.5px; line-height: 1.6;">
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>MNP Charge</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Sender ID</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Inbox Facility</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>HTTP API Access</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Auto Backup Gateway Routing</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Can Send OTP SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Fast Delivery Speed</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Delivery Report</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Validity :1y to 5Years</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>File to SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Dynamic SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Group SMS</span>
                                </li>
                                                                                                <li class="d-flex align-items-center py-1 text-dark">
                                    <i class="fas fa-check-circle text-success me-2 flex-shrink-0" style="font-size: 14px;"></i>
                                    <span>Online Payment (Bkash Auto)</span>
                                </li>
                                                            </ul>
                        </div>

                        <!-- CTA Button -->
                        <div class="mt-auto pt-2">
                            <a href="{{ $registerUrl }}" class="btn pricing-plan-btn-outline w-100 py-2 fw-bold rounded-pill text-uppercase" style="letter-spacing: 0.5px; font-size: 14px;">
                                <i class="fas fa-shopping-cart me-1"></i> Buy Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
                    </div>
    </div>
</section>

<div class="modal fade" id="register-modal">
    <div class="modal-dialog modal-dialog-centered modal-lg" >
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-bold">Register</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="personal-info">
                    <form action="{{ $registerUrl }}" method="post" enctype="multipart/form-data"
                        class="add-brand-form pt-0 ajaxform_instant_reload">
                        @csrf
                        <div class="row">
                          <div class="mt-3 col-lg-6">
                                <label class="custom-top-label">Name</label>
                                <input type="text" name="name" placeholder="Enter your Name"
                                    class="form-control" />
                            </div>
                            <div class="mt-3 col-lg-6">
                                <label class="custom-top-label">Email</label>
                                <input type="email" name="email" placeholder="Enter your email"
                                    class="form-control" />
                            </div>
                            <div class="mt-3 col-lg-6">
                                <label class="custom-top-label">Phone</label>
                                <input type="text" name="phone" placeholder="Enter your phone"
                                    class="form-control" />
                            </div>

                            <div class="mt-3 col-lg-6">
                                <label class="custom-top-label">Password</label>
                                <input type="password" name="password" placeholder="Enter your password"
                                    class="form-control" />
                            </div>
                            <div class="mt-3 col-lg-6">
                                <label class="custom-top-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" placeholder="Enter your password"
                                    class="form-control" />
                            </div>
                            <input type="hidden" name="country" value="Bangladesh" />
                            <input type="hidden" name="terms" value="1" />
                        </div>

                        <div class="offcanvas-footer mt-3 d-flex justify-content-center">
                            <button type="button" data-bs-dismiss="modal" class="cancel-btn btn btn-outline-danger" data-bs-dismiss="offcanvas"
                                aria-label="Close">Close
                            </button>
                            <button class="submit-btn btn btn-primary text-white ms-2" type="submit">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- testimonial-section -->
    <section class="testimonial-section">
        <div class="container">
            <div class="section-title text-center">
                <h2>আমাদের গ্রাহকদের মতামত</h2>
                <p>
                    Atradius Collections-এর সর্বশেষ কাস্টমার স্যাটিসফ্যাকশন সার্ভের ফলাফল এবং আমাদের গ্রাহকদের লিখিত রিভিউ ও অভিজ্ঞতা এখান থেকে দেখতে পারবেন। তাদের সন্তুষ্টি আমাদের সেবার মানের প্রতিফলন।
                </p>
            </div>
        </div>
        <div class="slider-container">
            <div class="swiper-btn prev2"><i class="far fa-arrow-left"></i></div>
            <div class="swiper-btn next2"><i class="far fa-arrow-right"></i></div>
            <div class="testimonial-slider swiper-container pb-5">
                <div class="swiper-wrapper">
                                            <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="top-area">
                                    <ul>
                                                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                                            </ul>
                                    <p><span>for</span> এসএমএস সার্ভিস</p>
                                </div>
                                <p class="testimonial">
                                    Good Seervice
                                </p>
                                <div class="media">
                                    <img src="{{ url('/') }}/uploads/25/11/1763438167-925.png"
                                        alt="" />
                                    <div class="media-body">
                                        <strong>Khurshiduzzaman ahamed</strong>
                                        <small>25 Jan, 2024</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                                            <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="top-area">
                                    <ul>
                                                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                                            </ul>
                                    <p><span>for</span> Customer Support</p>
                                </div>
                                <p class="testimonial">
                                    আমাদের কোচিং সেন্টারের জন্য এসএমএস নিয়েছি খুবই ভালো আলহামদুলিল্লাহ
                                </p>
                                <div class="media">
                                    <img src="{{ url('/') }}/uploads/25/11/1763438262-821.png"
                                        alt="" />
                                    <div class="media-body">
                                        <strong>Mahamudur Rahaman</strong>
                                        <small>24 Jan, 2024</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                                    </div>
                <div class="swiper-scrollbar scrollbar3"></div>
            </div>
        </div>
    </section>

    <!-- footer-section -->
<footer class="footer-section" id="contact" data-background="{{ asset('web/img/footer/footer-bg.png') }}" style="background-color: #0b0b13; background-image: url('{{ asset('web/img/footer/footer-bg.png') }}'); background-repeat: no-repeat; background-size: cover;">
    <div class="container">
        <div class="row align-items-center pb-4">
            <div class="col-12 col-md-6">
                <a href="{{ $homeUrl }}" class="footer-logo">
                    @if(!empty($brandLogo))
                        <img src="{{ $brandLogo }}" alt="{{ $brandName }}" style="max-height: 48px; width: auto; object-fit: contain;" />
                    @else
                        <span class="fs-4 fw-bold text-white">{{ $brandName }}</span>
                    @endif
                </a>
            </div>
            <div class="col-12 col-md-6 social-icon-section">
                <ul class="social-link">
                    @if(!empty($facebookUrl))
                    <li>
                        <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ url('/') }}/uploads/24/03/1709993409_65ec6dc1201ae.png" alt="Facebook">
                        </a>
                    </li>
                    @endif
                    @if(!empty($twitterUrl))
                    <li>
                        <a href="{{ $twitterUrl }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ url('/') }}/uploads/24/06/1717500376_665ef9d8918ad.svg" alt="X (Twitter)">
                        </a>
                    </li>
                    @endif
                    @if(!empty($youtubeUrl))
                    <li>
                        <a href="{{ $youtubeUrl }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ url('/') }}/uploads/24/06/1717500376_665ef9d89b3c2.svg" alt="YouTube">
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
        <hr />
        <div class="row">
            <div class="col-xl-3 mt-4">
                <div class="footer-items">
                    <h4 class="footer-title">About Us</h4>
                    <p>
                        {{ $aboutUs }}
                    </p>
                 </div>
             </div>
             <div class="col-xl-3 mt-4">
                 <div class="footer-items">
                     <h4 class="footer-title">Our Company</h4>
                     <div class="row">
                         <div class="col-md-6">
                             <ul class="footer-link">
                                 <li>
                                     <a href="{{ url('/#about') }}">About Us</a>
                                </li>
                                <li>
                                    <a href="{{ url('/') }}/privacy">Privacy Policy</a>
                                </li>
                                <li>
                                    <a href="{{ url('/') }}/refund">Refund Policy</a>
                                </li>
                                 <li>
                                     <a href="{{ url('/') }}/term/services">Terms of Service</a>
                                 </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 mt-4">
                <div class="footer-items">
                    <h4 class="footer-title">Our Services</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="footer-link">
                                <li>
                                    <a href="#services">Voice Broadcast</a>
                                </li>
                                <li>
                                    <a href="#services">Voice OTP Service</a>
                                </li>
                                <li>
                                    <a href="#services">Voice API Services</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 mt-4">
                <div class="footer-items">
                    <h4 class="footer-title">Newsletter</h4>
                    <p>Subscribe to our newsletter and get update from us!</p>
                    <form action="{{ url('/') }}/newsletter" method="post" class="ajaxform_reset_form">
                        @csrf
                        <div class="newsletter-form">
                            <input type="email" name="email" required class="form-control" placeholder="yourname@gmail.com" />
                            <button class="btn theme-btn submit-button" type="submit"><i class="fas fa-paper-plane"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>
                {{ $copyrightText }}
            </p>
        </div>
    </div>
</footer>

    <script src="{{ url('/') }}/web/js/jquery.min.js"></script>
<script src="{{ url('/') }}/web/js/bootstrap.bundle.min.js"></script>
<script src="{{ url('/') }}/web/js/swiper-bundle.min.js"></script>
<script src="{{ url('/') }}/web/js/lity.min.js"></script>
<script src="{{ url('/') }}/web/js/theme.js"></script>
<script src="{{ url('/') }}/web/js/custom.js"></script>
<script src="{{ url('/') }}/assets/plugins/custom/notification.js"></script>
<script src="{{ url('/') }}/assets/plugins/validation-setup/validation-setup.js"></script>
<script src="{{ url('/') }}/assets/js/toastr.min.js"></script>
<script src="{{ url('/') }}/assets/plugins/jquery-confirm/jquery-confirm.min.js"></script>
<script src="{{ url('/') }}/assets/plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="{{ url('/') }}/assets/plugins/custom/form.js"></script>
<script src="{{ url('/') }}/assets/js/custom-ajax.js"></script>
<script src="{{ url('/') }}/assets/js/type.js"></script>






</body>

</html>
