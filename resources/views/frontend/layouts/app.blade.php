{{-- // resources\views\frontend\layouts\app.blade.php --}}
@php
  $headerClass = 'header-two';
  $logoAsset = optional($setting)->logo ? 'uploads/settings/' . $setting->logo : 'assets/img/logo.png';
  $logoWhite = optional($setting)->logo_white ? 'uploads/settings/' . $setting->logo_white : 'assets/img/logo-white.webp';
  if(request()->is('/')) {
    $headerClass = 'header-one';
    $logoAsset = $logoWhite;
  }
@endphp
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="{{ optional($setting)->description }}">
  <meta name="keywords" content="{{ optional($setting)->keywords }}">
  <meta name="author" content="{{ optional($setting)->title }}">
  <meta name="robots" content="index, follow">
  <title>{{ optional($setting)->title }}</title>
  <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
  <link rel="apple-touch-icon" href="{{ asset('frontend/img/apple-icon.png') }}">
  <script src="{{ asset('frontend/js/theme-script.js')}}" type="text/javascript"></script>
  <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css')}}">
  <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css')}}">
  <link rel="stylesheet" href=""{{ asset('frontend/plugins/tabler-icons/tabler-icons.css')}}">
  <link rel="stylesheet" href="{{ asset('frontend/css/iconsax.css')}}">
  <link rel="stylesheet" href="{{ asset('frontend/plugins/feather/feather.css')}}">
  <link rel="stylesheet" href="{{ asset('frontend/plugins/swiper/css/swiper-bundle.min.css')}}">
  <link rel="stylesheet" href="{{ asset('frontend/plugins/fancybox/jquery.fancybox.min.css')}}">
  <link rel="stylesheet" href="{{ asset('frontend/plugins/slick/slick.css')}}">
  <link rel="stylesheet" href="{{ asset('frontend/plugins/slick/slick-theme.css')}}">
  <link rel="stylesheet" href="{{ asset('frontend/plugins/aos/aos.css')}}">
  <link rel="stylesheet" href="{{ asset('frontend/plugins/select2/css/select2.min.css')}}">
  <link rel="stylesheet" href="{{ asset('frontend/css/style.css')}}">
  <link rel="stylesheet" href="{{ asset('frontend/css/custom.css')}}">
  <link rel="stylesheet" href="{{ asset('frontend/plugins/ion-rangeslider/css/ion.rangeSlider.min.css')}}">
</head>
<body>
  <!-- Main Wrapper -->
  <div class="main-wrapper">
    <!-- Header -->
    <header class="{{ $headerClass }}">
      <div class="container">
        <div class="header-nav">
          <div class="navbar-header">
            <a id="mobile_btn" href="javascript:void(0);">
              <span class="bar-icon">
                <i class="isax isax-menu"></i>
              </span>
            </a>
            <div class="navbar-logo">
              <a class="logo-white header-logo" href="{{ url('/') }}">
                <img src="{{ asset($logoAsset) }}" style="height:60px;width:auto" class="logo" alt="Logo">
              </a>
            </div>
          </div>
          <div class="main-menu-wrapper">
            <div class="menu-header">
              <a href="{{ url('/') }}" class="menu-logo">
                <img src="{{ asset('assets/img/logo.png') }}" class="img-fluid" alt="{{ optional($setting)->title }} Logo">
              </a>
              <a id="menu_close" class="menu-close" href="javascript:void(0);">
                <i class="fas fa-times"></i>
              </a>
            </div>
            <ul class="main-nav">
              <li>
                <a href="{{ url('/') }}">Home</a>
              </li>
              <li class="has-submenu">
                <a href="{{ url('about') }}">About Us</a>
              </li>
              <li class="has-submenu">
                <a href="{{ url('/course-list') }}">Courses <i class="fas fa-chevron-down"></i></a>
                <ul class="submenu">
                  <li class="has-submenu">
                    <a href="{{ url('/category/2') }}">Aged Care Courses</a>
                    <ul class="submenu">
                      <li><a href="{{ url('/course/2') }}">CHC33021 Certificate III in Individual Support (Ageing)</a></li>
                      <li><a href="{{ url('/course/3') }}">CHC43015 Certificate IV in Ageing Support</a></li>
                    </ul>
                  </li>
                  <li class="has-submenu">
                    <a href="{{ url('/category/4') }}">Disability Courses</a>
                    <ul class="submenu">
                      <li><a href="{{ url('/course/4') }}">CHC33021 Certificate III in Individual Support (Disability)</a></li>
                      <li><a href="{{ url('/course/5') }}">CHC43121 Certificate IV in Disability Support</a></li>
                    </ul>
                  </li>
                  <li class="has-submenu">
                    <a href="{{ url('/category/5') }}">Ageing and Disability Courses</a>
                    <ul class="submenu">
                      <li><a href="{{ url('/course/6') }}">CHC33021 Certificate III in Individual Support (Ageing and Disability)</a></li>
                    </ul>
                  </li>
                  <li class="has-submenu">
                    <a href="{{ url('/category/6') }}">First Aid Courses</a>
                    <ul class="submenu">
                      <li><a href="{{ url('/course/7') }}">HLTAID009 - Provide Cardiopulmonary Resuscitation</a></li>
                      <li><a href="{{ url('/course/8') }}">HLTAID010 - Provide basic emergency life support</a></li>
                      <li><a href="{{ url('/course/9') }}">HLTAID011 - Provide First Aid</a></li>
                    </ul>
                  </li>
                  <li><a href="{{ route('faq') }}">Frequently asked Questions</a></li>
                </ul>
              </li>
              <li class="has-submenu">
                <a href="{{ url('/category/7') }}">Non-Accredited courses <i class="fas fa-chevron-down"></i></a>
                <ul class="submenu">
                  <li><a href="{{ url('/course/10') }}">Assistant in Nursing (AIN)</a></li>
                  <li><a href="{{ url('/course/11') }}">Manual Handling for Healthcare Workers</a></li>
                </ul>
              </li>
              <li class="has-submenu">
                <a href="#">Useful Links <i class="fas fa-chevron-down"></i></a>
                <ul class="submenu">
                  <li><a target="_blank" href="//www.usi.gov.au/">Create USI</a></li>
                  <li><a target="_blank" href="https://www.checked.com.au/">Create Police Report</a></li>
                  <li><a target="_blank" href="//www.service.nsw.gov.au/transaction/apply-working-children-check">Working with Children Check (WWCC)</a></li>
                  <li><a href="https://www.service.nsw.gov.au/services/ndiswc">NDIS Check</a></li>
                </ul>
              </li>
              <li class="has-submenu">
                <a href="#">Policies & Procedures <i class="fas fa-chevron-down"></i></a>
                <ul class="submenu">
                  <li><a target="_blank" href="#">Student Handbook</a></li>
                  <li><a href="{{ url('policy-and-procedure') }}">Course Payment Policy</a></li>
                  <li><a href="{{ url('complaints-and-appeals-policy') }}">Complaints and Appeals Policy</a></li>
                  <li><a href="{{ url('learning-resources-policy') }}">Learning Resources Policy</a></li>
                  <li><a href="{{ url('reassessment-policy') }}">Reassessment Policy</a></li>
                  <li><a href="{{ url('schedule-of-administrative-fees') }}">Schedule of Administrative Fees</a></li>
                  <li><a href="{{ url('refund-cancellation-policy') }}">Refund / Cancellation Policy</a></li>
                </ul>
              </li>
              <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>

            <div class="menu-login">
              <a href="{{ url('enrolment') }}" class="btn btn-primary w-100 mb-2" target="_blank"><i class="isax isax-user me-2"></i>Apply Now</a>
              <a href="tel:{{ optional($setting)->phone }}" class="btn btn-secondary w-100"><i class="isax isax-call me-2"></i>Call Us: 0404 922 641</a>
            </div>
          </div>
          <div class="header-btn d-flex align-items-center">
            <div class="icon-btn">
              <a href="tel:{{ optional($setting)->phone }}" class="d-inline-flex align-items-center">
                <i class="isax isax-call fs-20"></i>
              </a>
            </div>
            <a href="{{ url('enrolment') }}" class="btn btn-primary d-inline-flex align-items-center me-2" target="_blank">
              Apply Now
            </a>
            <a href="{{ url('login') }}" class="btn btn-primary d-inline-flex align-items-center me-2" target="_blank">
              Login
            </a>
          </div>
        </div>
      </div>
    </header>
    <!-- /Header -->
    @yield('content')
    <!-- Footer -->
    <footer class="footer footer-one">
      <div class="footer-top">
        <div class="container">
          <div class="row row-gap-4">
            <div class="col-lg-4">
              <div class="footer-about">
                <div class="footer-logo">
                  <img src="{{ asset($logoWhite) }}" alt="{{ optional($setting)->title }}" loading="lazy">
                </div>
                <p>{{ optional($setting)->description }}</p>
              </div>
            </div>
            <div class="col-lg-5">
              <div class="row row-gap-4">
                <div class="col-lg-4 col-md-4">
                  <div class="footer-widget footer-menu">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul>
                      <li><a href="{{ url('course-list') }}">Courses</a></li>
                      <li><a href="{{ url('enrolment') }}">Apply Now</a></li>
                    </ul>
                  </div>
                </div>
                <div class="col-lg-4 col-md-4">
                  <div class="footer-widget footer-menu">
                    <h5 class="footer-title">Useful Links</h5>
                    <ul>
                      <li><a target="_blank" href="//www.usi.gov.au/">Create USI</a></li>
                      <li><a target="_blank" href="https://www.checked.com.au/">Create Police Report</a></li>
                      <li><a target="_blank" href="//www.service.nsw.gov.au/transaction/apply-working-children-check">WWCC</a></li>
                      <li><a href="https://www.service.nsw.gov.au/services/ndiswc">NDIS Check</a></li>
                    </ul>
                  </div>
                </div>
                <div class="col-lg-4 col-md-4">
                  <div class="footer-widget footer-menu">
                    <h5 class="footer-title">Policies</h5>
                    <ul>
                      <li><a href="{{ url('policy-and-procedure') }}">Payment Policy</a></li>
                      <li><a href="{{ url('refund-cancellation-policy') }}">Refund Policy</a></li>
                      <li><a href="{{ url('reassessment-policy') }}">Privacy Policy</a></li>
                      <li><a href="{{ url('complaints-and-appeals-policy') }}">Complaints</a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="footer-widget footer-contact">
                <h5 class="footer-title">Contact Us</h5>
                <div class="footer-newsletter">
                  <p>{{ optional($setting)->title }}</p>
                  <p>{{ optional($setting)->address }}</p>
                  <p>Phone: <a href="tel:{{ optional($setting)->phone }}">{{ optional($setting)->phone }}</a></p>
                  <p>Email: <a href="mailto:{{ optional($setting)->email }}">{{ optional($setting)->email }}</a></p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <div class="container">
          <div class="row">
            <div class="col-lg-12 text-center">
              <div class="text-center text-lg-start">
                <p class="text-center">Copyright 2025 © <span class="text-secondary">{{ optional($setting)->title }}</span>. All rights reserved.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </footer>
    <!-- /Footer -->
  </div>
  <script src="{{ asset('frontend/js/jquery-3.7.1.min.js') }}" type="text/javascript"></script>
  <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}" type="text/javascript"></script>
  <script src="{{ asset('frontend/plugins/swiper/js/swiper-bundle.min.js') }}" type="text/javascript"></script>
  <script src="{{ asset('frontend/plugins/fancybox/jquery.fancybox.min.js') }}" type="text/javascript"></script>
  <script src="{{ asset('frontend/plugins/select2/js/select2.min.js') }}" type="text/javascript"></script>
  <script src="{{ asset('frontend/plugins/slick/slick.js') }}" type="text/javascript"></script>
  <script src="{{ asset('frontend/plugins/aos/aos.js') }}" type="text/javascript"></script>
  <script src="{{ asset('frontend/js/counter.js') }}" type="text/javascript"></script>
  <script src="{{ asset('frontend/plugins/theia-sticky-sidebar/ResizeSensor.js') }}" type="text/javascript"></script>
  <script src="{{ asset('frontend/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js') }}" type="text/javascript"></script>
  @stack('scripts')
  <script src="{{ asset('frontend/js/script.js') }}" type="text/javascript"></script>
</body>
</html>