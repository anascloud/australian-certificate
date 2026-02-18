@extends('frontend.layouts.app')
@section('content')

    <!-- banner -->
    <section class="banner-section">
      {{-- <img class="img-fluid d-none d-lg-flex banner-bg1" src="https://greenyellow-chamois-248095.hostingersite.com/public/frontend/img/bg/bg-15.png" alt="img') }}"> --}}
      <img class="img-fluid d-none d-lg-flex banner-bg2" src="https://greenyellow-chamois-248095.hostingersite.com/public/frontend/img/bg/bg-16.png" alt="img') }}">
      <img class="img-fluid d-none d-lg-flex banner-bg3" src="https://greenyellow-chamois-248095.hostingersite.com/public/frontend/img/bg/bg-17.png" alt="img') }}">
      <img class="img-fluid d-none d-lg-flex banner-bg4" src="https://greenyellow-chamois-248095.hostingersite.com/public/frontend/img/bg/bg-18.png" alt="img') }}">
      <div class="container">
        <div class="row align-items-center justify-content-between">
          <div class="col-xl-7 col-lg-7">
            <div class="banner-content pe-xxl-5">
              <span class="hero-title">Registered Training Organisation</span>
              <h1 class="mb-4" style="color: #fc9c01;">RTO ID <span>45342</span> Providing Quality Training in <span>Aged Care & Disability Support</span></h1>
              <p class="fs-lg text-center text-md-start pb-2 pb-md-3 mb-4">Our College (trading name of Australian Newtown College) provides job-oriented and practical training in aged care and disability industries with experienced trainers and assessors.</p>

              <div class="d-flex align-items-center gap-4 justify-content-lg-between justify-content-center flex-wrap">
                <div class="counter-item">
                  <div class="counter-icon flex-shrink-0">
                    <img src="{{ asset('frontend/img/icons/icon-32.svg')}}" alt="img">
                  </div>
                  <div class="count-content">
                    <h5 class="text-secondary">Nationally</h5>
                    <p>Recognised Training</p>
                  </div>
                </div>
                <div class="counter-item">
                  <div class="counter-icon flex-shrink-0">
                    <img src="{{ asset('frontend/img/icons/icon-33.svg')}}" alt="img">
                  </div>
                  <div class="count-content">
                    <h5 class="text-skyblue">561+</h5>
                    <p>Positive Reviews</p>
                  </div>
                </div>
                <div class="counter-item">
                  <div class="counter-icon flex-shrink-0">
                    <img src="{{ asset('frontend/img/icons/icon-34.svg')}}" alt="img">
                  </div>
                  <div class="count-content">
                    <h5 class="text-success">3x</h5>
                    <p>Award Winning College</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-5">
            <div class="banner-image">
              <div class="swiper swiper-slider-banner">
                <div class="swiper-wrapper">
                  @foreach($courses as $course)
                  <div class="swiper-slide">
                    <div class="course-item-two course-item mb-0">
                      <div class="course-img">
                        <img src="{{ asset('uploads/courses/' . $course->banner) }}" alt="Aged Care Courses" class="img-fluid" />
                        <div class="position-absolute start-0 top-0 d-flex align-items-start w-100 z-index-2 p-2">
                          <a href="{{ url('course',$course->id) }}" class="brand-icon ms-auto">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="Our College" class="img-fluid" style="width: 120px;">
                          </a>
                        </div>
                      </div>
                      <div class="course-content">
                        <h6 class="mb-2"><a href="{{ url('course',$course->id) }}">{{ $course->title }}</a>
                        </h6>
                        <div class="d-flex align-items-center justify-content-between">
                          <h6 class="text-secondary fs-16 fw-semi-bold mb-0">{{ $categoryById[$course->category_id] ?? '' }}</h6>
                          <a href="{{ url('course',$course->id) }}" class="btn btn-dark btn-sm d-inline-flex align-items-center">View Course<i
                              class="isax isax-arrow-right-3 ms-1"></i></a>
                        </div>
                      </div>
                    </div>
                  </div>
                  @endforeach
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- banner -->
    <!-- benefits -->
    <section class="benefit-section">
      <div class="container">
        <div class="section-header text-center">
          <span class="fw-medium text-secondary text-decoration-underline mb-2 d-inline-block">Our Benefits</span>
          <h2>Why Choose Our College?</h2>
          <p>We provide job-oriented and practical training with experienced healthcare professionals as trainers.</p>
        </div>
        <div class="row">
          <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm">
              <div class="card-body p-4">
                <div class="position-absolute top-0 end-0 mt-n3 me-n4">
                  <img src="{{ asset('frontend/img/shapes/bg-1.png') }}" alt="img">
                </div>
                <div class="p-4 rounded-pill bg-primary-transparent d-inline-flex">
                  <i class="isax isax-book-1 fs-24"></i>
                </div>
                <h5 class="mt-3 mb-1">Nationally Recognised Qualifications</h5>
                <p>RTO ID 45342 delivering nationally recognised qualifications in aged care and disability care that meet Australian standards.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm">
              <div class="card-body p-4">
                <div class="position-absolute top-0 end-0 mt-n3 me-n4">
                  <img src="{{ asset('frontend/img/shapes/bg-2.png') }}" alt="img">
                </div>
                <div class="p-4 rounded-pill bg-secondary-transparent d-inline-flex">
                  <i class="isax isax-bookmark5 fs-24"></i>
                </div>
                <h5 class="mt-3 mb-1">Experienced Healthcare Trainers</h5>
                <p>Our team comprises highly experienced trainers and assessors with backgrounds in health and community services professions.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm">
              <div class="card-body p-4">
                <div class="position-absolute top-0 end-0 mt-n3 me-n4">
                  <img src="{{ asset('frontend/img/shapes/bg-3.png') }}" alt="img">
                </div>
                <div class="p-4 rounded-pill bg-skyblue-transparent d-inline-flex">
                  <i class="isax isax-chart-26 fs-24"></i>
                </div>
                <h5 class="mt-3 mb-1">Practical Hands-on Training</h5>
                <p>Job-oriented training with practical components that prepare you for real-world healthcare and support work environments.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- benefits -->
    <!-- who we are -->
    <section class="community-to-learn">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="section-header">
              <span class="fw-medium text-secondary text-decoration-underline mb-2 d-inline-block">About Us</span>
              <h2>Who We Are</h2>
              <p>Australian Newtown College is a Registered Training Organisation (RTO ID 45342) that trades under the name Our College.</p>
            </div>
            <div class="community-item d-flex align-items-center">
              <span class="community-icon-1">
                <i class="isax isax-book-saved5"></i>
              </span>
              <div>
                <h5 class="mb-2">RTO 45342</h5>
                <p class="mb-0">Nationally recognised training organisation approved to deliver qualifications in aged care and disability care.</p>
              </div>
            </div>
            <div class="community-item d-flex align-items-center">
              <span class="community-icon-2">
                <i class="isax isax-bookmark5"></i>
              </span>
              <div>
                <h5 class="mb-2">Healthcare Professionals</h5>
                <p class="mb-0">Our trainers have backgrounds in health and community services professions including Registered Nursing.</p>
              </div>
            </div>
            <div class="community-item d-flex align-items-center">
              <span class="community-icon-3">
                <i class="isax isax-chart-26"></i>
              </span>
              <div>
                <h5 class="mb-2">Practical Job-Oriented Training</h5>
                <p class="mb-0">We pride ourselves on providing practical training that prepares students for employment in healthcare sectors.</p>
              </div>
            </div>
            <div class="d-flex align-items-center gap-2">
              <a href="{{ url('enrolment') }}" class="btn btn-secondary btn-md" target="_blank">Apply Now</a>
              <a href="{{ url('about') }}" class="btn btn-dark btn-md">Learn More</a>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="community-img d-none d-lg-flex">
              <img src="{{ asset('frontend/img/shapes/shape-5.png') }}" alt="img" class="img-fluid community-img-01">
              <img src="{{ asset('frontend/img/shapes/shape-6.png') }}" alt="img" class="img-fluid community-img-02">
              <img src="{{ asset('frontend/img/banner/slide2.jpg') }}" alt="Our College Training" class="img-fluid community-img-03">
              <img src="{{ asset('frontend/img/banner/slide6.jpg') }}" alt="Our College Students" class="img-fluid community-img-04">
              <img src="{{ asset('frontend/img/shapes/shape-7.svg')}}" alt="img" class="img-fluid community-img-05">
              <div class="community-count p-2">
                <div class="enrolled-list">
                  <div class="avatar-list-stacked mb-2">
                    <span class="avatar avatar-rounded">
                      <img class="border border-white" src="{{ asset('assets/img/avatar.png') }}" alt="img">
                    </span>
                    <span class="avatar avatar-rounded">
                      <img class="border border-white" src="{{ asset('assets/img/avatar.png') }}" alt="img">
                    </span>
                    <span class="avatar avatar-rounded">
                      <img class="border border-white" src="{{ asset('assets/img/avatar.png') }}" alt="img">
                    </span>
                    <span class="avatar avatar-rounded">
                      <img class="border border-white" src="{{ asset('assets/img/avatar.png') }}" alt="img">
                    </span>
                    <span class="avatar avatar-rounded">
                      <img src="{{ asset('assets/img/avatar.png') }}" alt="img">
                    </span>
                  </div>
                  <p class="mb-0"><span class="text-secondary">500+</span> Students Trained</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /who we are -->
    <!-- top courses -->
    <section class="top-courses-sec">
      <img class="top-courses-bg" src="{{ asset('frontend/img/bg/bg-20.png') }}" alt="img">
      <div class="container">
        <div class="section-header text-center">
          <span class="fw-medium text-secondary text-decoration-underline mb-2 d-inline-block">Our Courses</span>
          <h2>Nationally Recognised Courses</h2>
          <p>Choose from our range of aged care and disability support qualifications</p>
        </div>
        <div class="top-courses-slider lazy">
          @foreach($categories as $category)
            <a href="{{ url('category',$category->id) }}">
              <div>
                <div class="categories-item categories-item-three mb-0">
                  <div class="mx-auto"></div>
                  <h6 class="title">{{ $category->name }}</h6>
                </div>
              </div>
            </a>
          @endforeach
        </div>
        <a href="{{ url('/course-list') }}" class="btn btn-primary btn-md">View All Courses</a>
      </div>
    </section>
    <!-- /top courses -->
    <!-- trust -->
    <section class="trust-sec">
      <div class="container">
        <div class="video-showcase">
          <img src="{{ asset('frontend/img/banner/slide5.jpg') }}" class="img-fluid w-100 rounded-2" alt="Our College Training">
          <div class="video-play">
            <a href="https://www.youtube.com/embed/1trvO6dqQUI" data-fancybox=""><i class="isax isax-play5"></i></a>
          </div>
        </div>
        <div class="trust-content">
          <div class="w-100 trust-bg"></div>
          <div class="row justify-content-between">
            <div class="col-md-4">
              <h4>Trusted by students and healthcare employers since establishment</h4>
              <div class="d-flex align-items-center flex-wrap mt-5 gap-2">
                <a href="{{ url('enrolment') }}" class="btn btn-secondary" target="_blank">Apply Now</a>
                <a href="tel:0404922641" class="btn btn-dark">Call: 0404 922 641</a>
              </div>
            </div>
            <div class="col-md-7">
              <div class="row">
                <div class="col-md-6">
                  <h4 class="mb-2">RTO 45342</h4>
                  <h5 class="mb-2">Registered Training Organisation</h5>
                  <p class="text-white mb-5">Nationally recognised qualifications meeting Australian quality standards.</p>
                </div>
                <div class="col-md-6">
                  <h4 class="mb-2">561+</h4>
                  <h5 class="mb-2">Positive Student Reviews</h5>
                  <p class="text-white mb-5">Rated excellent by our students on Facebook and review platforms.</p>
                </div>
              </div>
              <div class="d-flex align-items-center bg-white user-goal p-2">
                <div class="avatar avatar-lg flex-shrink-0">
                  <img class="rounded-pill" src="{{ asset('assets/img/avatar.png') }}" alt="img">
                </div>
                <p class="text-gray-9 mb-0">"Our College provided excellent training that helped me start my career in aged care. The practical experience was invaluable."</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /trust -->
    <!-- featured course -->
    <section class="featured-courses-section">
      <div class="container">
        <div class="section-header text-center">
          <span class="fw-medium text-secondary text-decoration-underline mb-2 d-inline-block">Featured Courses</span>
          <h2>Popular Healthcare Qualifications</h2>
          <p>Start your career in the growing healthcare and support sectors with our nationally recognised courses</p>
        </div>
        <div class="feature-course-slider-2">
          @foreach($courses as $course)
            <div>
              <div class="course-item">
                <div class="course-img">
                  <a href="{{ url('course',$course->id) }}">
                    <img src="{{ asset('uploads/courses/' . $course->banner) }}" alt="Certificate III in Individual Support (Ageing)" class="img-fluid">
                  </a>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                  <span class="badge badge-md badge-soft-info rounded-pill">{{ $categoryById[$course->category_id] ?? '' }}</span>
                  <a href="{{ url('course',$course->id) }}" class="fav-icon"><i class="isax isax-heart"></i></a>
                </div>
                <div class="pb-3 border-bottom mb-3">
                  <h5><a href="{{ url('course',$course->id) }}">{{ $course->title }}</a></h5>
                </div>
                <a href="{{ url('course',$course->id) }}" class="btn buy-course-btn">View Course Details</a>
              </div>
            </div>
          @endforeach
        </div>
        <div class="d-flex align-items-center justify-content-center">
          <a href="{{ url('/course-list') }}" class="btn btn-primary btn-md">View All Courses</a>
        </div>
      </div>
    </section>
    <!-- /featured course -->
    <!-- institutions -->
    <section class="client-section">
      <div class="container">
        <h6 class="fw-medium text-center mb-4">Accredited & Recognised by</h6>
        <div class="institutions-slider lazy slider">
          <div class="institutions-items p-1">
            <img class="img-fluid" src="{{ asset('frontend/img/auth/nrt-logo.jpg') }}" alt="Nationally Recognised Training" loading="lazy">
          </div>
          <div class="institutions-items p-1">
            <img class="img-fluid" src="{{ asset('frontend/img/auth/aqf-logo-new.jpg') }}" alt="Australian Qualifications Framework" loading="lazy">
          </div>
        </div>
      </div>
    </section>
    <!-- institutions -->
    <!-- how it works -->
    <div class="how-it-works-sec-two">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="me-5" data-aos="fade-up">
              <img src="{{ asset('frontend/img/banner/slide2.jpg') }}" class="img-fluid rounded-5" alt="Our College Student" loading="lazy">
            </div>
          </div>
          <div class="col-lg-6">
            <div class="how-it-works-content aos" data-aos="fade-up">
              <div class="section-header">
                <span class="fw-medium text-secondary text-decoration-underline mb-2 d-inline-block">How it Works</span>
                <h2 class="mb-1">Start Your Healthcare Career Today!</h2>
                <p>Follow these simple steps to begin your journey in aged care or disability support</p>
              </div>
              <div class="d-flex align-items-center works-items">
                <span class="count">01</span>
                <div>
                  <h5 class="mb-1">Explore Our Courses</h5>
                  <p>Browse our nationally recognised qualifications in aged care, disability support, and healthcare training.</p>
                </div>
              </div>
              <div class="d-flex align-items-center works-items">
                <span class="count">02</span>
                <div>
                  <h5 class="mb-1">Make an Enquiry</h5>
                  <p>Contact us to discuss your career goals and find the right course for you. We're here to help!</p>
                </div>
              </div>
              <div class="d-flex align-items-center works-items">
                <span class="count">03</span>
                <div>
                  <h5 class="mb-1">Apply Online</h5>
                  <p>Complete our easy online enrolment form to secure your place in our next course intake.</p>
                </div>
              </div>
              <div class="d-flex align-items-center works-items mb-0 pb-0 border-0">
                <span class="count">04</span>
                <div>
                  <h5 class="mb-1">Begin Your Training</h5>
                  <p>Start your practical, job-oriented training with experienced healthcare professionals as your mentors.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- how it works -->
    @include('frontend.common.reviews')
    <!-- faq -->
    <div class="faq-section faq-banner-bg">
      {{-- <img src="{{ asset('frontend/img/bg/bg-21.svg')}}" alt="img" class="d-lg-flex d-none faq-bg2"> --}}
      {{-- <img src="{{ asset('frontend/img/bg/bg-22.svg')}}" alt="img" class="d-lg-flex d-none faq-bg3"> --}}
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="faq-img" data-aos="fade-up">
              <img class="img-fluid rounded-5" src="{{ asset('frontend/img/banner/slide5.jpg') }}" alt="Our College FAQ" loading="lazy">
              <span><i class="isax isax-message-question5"></i></span>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="faq-content">
              <div class="section-header" data-aos="fade-up">
                <span class="fw-medium text-secondary text-decoration-underline mb-2 d-inline-block">Your Questions are Answered</span>
                <h2 class="mb-1">Frequently Asked Questions</h2>
                <p>Explore answers to common questions about our courses and training</p>
              </div>
              <div class="accordion accordion-customicon1 accordions-items-seperate" id="accordioncustomicon1Example">
                <div class="accordion-item" data-aos="fade-up">
                  <h2 class="accordion-header" id="headingcustomicon1One">
                    <a href="#" class="accordion-button" data-bs-toggle="collapse"
                      data-bs-target="#collapsecustomicon1One" aria-expanded="true"
                      aria-controls="collapsecustomicon1One">
                      What is Our College's RTO number? <i class="isax isax-add fs-20 fw-semibold ms-1"></i>
                    </a>
                  </h2>
                  <div id="collapsecustomicon1One" class="accordion-collapse collapse show"
                    aria-labelledby="headingcustomicon1One" data-bs-parent="#accordioncustomicon1Example">
                    <div class="accordion-body pt-0">
                      <p>Our College is the trading name of Australian Newtown College, which is a Registered Training Organisation with RTO ID 45342.</p>
                    </div>
                  </div>
                </div>
                <div class="accordion-item" data-aos="fade-up" data-aos-delay="250">
                  <h2 class="accordion-header" id="headingcustomicon1Two">
                    <a href="#" class="accordion-button collapsed" data-bs-toggle="collapse"
                      data-bs-target="#collapsecustomicon1Two" aria-expanded="false"
                      aria-controls="collapsecustomicon1One">
                      Do you enrol international students? <i class="isax isax-add fs-20 fw-semibold ms-1"></i>
                    </a>
                  </h2>
                  <div id="collapsecustomicon1Two" class="accordion-collapse collapse"
                    aria-labelledby="headingcustomicon1Two" data-bs-parent="#accordioncustomicon1Example">
                    <div class="accordion-body pt-0">
                      <p>As a domestic RTO, we do not enrol international students holding a primary student visa.</p>
                    </div>
                  </div>
                </div>
                <div class="accordion-item" data-aos="fade-up" data-aos-delay="250">
                  <h2 class="accordion-header" id="headingcustomicon1Three">
                    <a href="#" class="accordion-button collapsed" data-bs-toggle="collapse"
                      data-bs-target="#collapsecustomicon1Three" aria-expanded="false"
                      aria-controls="collapsecustomicon1One">
                      What qualifications do your trainers have? <i class="isax isax-add fs-20 fw-semibold ms-1"></i>
                    </a>
                  </h2>
                  <div id="collapsecustomicon1Three" class="accordion-collapse collapse"
                    aria-labelledby="headingcustomicon1Three" data-bs-parent="#accordioncustomicon1Example">
                    <div class="accordion-body pt-0">
                      <p>Our team comprises highly experienced trainers and assessors with backgrounds in health and community services professions, including Registered Nursing.</p>
                    </div>
                  </div>
                </div>
                <div class="accordion-item" data-aos="fade-up" data-aos-delay="250">
                  <h2 class="accordion-header" id="headingcustomicon1Four">
                    <a href="#" class="accordion-button collapsed" data-bs-toggle="collapse"
                      data-bs-target="#collapsecustomicon1Four" aria-expanded="false"
                      aria-controls="collapsecustomicon1One">
                      Are your courses nationally recognised? <i
                        class="isax isax-add fs-20 fw-semibold ms-1"></i>
                    </a>
                  </h2>
                  <div id="collapsecustomicon1Four" class="accordion-collapse collapse"
                    aria-labelledby="headingcustomicon1Four" data-bs-parent="#accordioncustomicon1Example">
                    <div class="accordion-body pt-0">
                      <p>Yes, all our courses are nationally recognised qualifications under the Australian Qualifications Framework (AQF).</p>
                    </div>
                  </div>
                </div>
                <div class="accordion-item" data-aos="fade-up" data-aos-delay="250">
                  <h2 class="accordion-header" id="headingcustomicon1Five">
                    <a href="#" class="accordion-button collapsed" data-bs-toggle="collapse"
                      data-bs-target="#collapsecustomicon1Five" aria-expanded="false"
                      aria-controls="collapsecustomicon1One">
                      Where is Our College located? <i class="isax isax-add fs-20 fw-semibold ms-1"></i>
                    </a>
                  </h2>
                  <div id="collapsecustomicon1Five" class="accordion-collapse collapse"
                    aria-labelledby="headingcustomicon1Five" data-bs-parent="#accordioncustomicon1Example">
                    <div class="accordion-body pt-0">
                      <p>We are located at Suite 302, Level 3, 4 Railway Parade, Burwood, NSW 2134, Australia.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection