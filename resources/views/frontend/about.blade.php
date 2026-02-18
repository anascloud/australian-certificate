@extends('frontend.layouts.app')
@section('title', 'About Us')
@section('content')
    <!-- Breadcrumb -->
    <div class="breadcrumb-bar text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">About Us</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">About Us</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->
    <!-- about -->
    <section class="about-section-two pb-0">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="p-3 p-sm-4 position-relative">
                        <div class="position-absolute top-0 start-0 z-n1">
                            <img src="{{ asset('frontend/img/shapes/shape-1.svg')}}" alt="img">
                        </div>
                        <div class="position-absolute bottom-0 end-0 z-n1">
                            <img src="{{ asset('frontend/img/shapes/shape-2.svg')}}" alt="img">
                        </div>
                        <div class="position-absolute bottom-0 start-0 mb-md-5 ms-md-n5">
                            <img src="{{ asset('frontend/img/icons/icon-1.svg')}}" alt="img">
                        </div>
                        <img class="img-fluid img-radius" src="{{ asset('frontend/img/about/about-2.svg')}}" alt="img">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="ps-0 ps-lg-2 pt-4 pt-lg-0 ps-xl-5">
                        <div class="section-header">
                            <h3 class="mb-4">Empowering Learning, Inspiring Growth</h3>
                            <p>Australian Newtown College is a Registered Training Organisation (RTO ID 45342) that trades
                                under the name Our College. We at Our College pride ourselves on providing
                                job-oriented and practical training in the aged care, disability industries. Our team
                                comprises of highly experienced trainers and assessors with backgrounds in health and
                                community services professions and Registered Nursing. We are approved to deliver nationally
                                recognised qualifications in aged care, and disability. Being a domestic RTO, we do not
                                enrol international students holding a primary student visa.

                                We are committed to providing high-quality education for assistants in nursing, and care
                                staff workers in various settings such as residential aged care facilities, home and
                                community care organisations, disability care organisations.

                                We comprise of the team of health professionals with Registered Nurses, advanced degree in
                                the concerned course and highly experienced trainers and assessors. We focus on delivering
                                the industry-updated practical skills that enables students to embark the career into the
                                industry and show a better job performance.

                                For the details about our scope and registration, please visit
                                https://training.gov.au/Organisation/Details/45342

                                While Our College primarily offers accredited training courses, we also provide a couple
                                of non-accredited training options. These non-accredited courses are clearly marked with an
                                asterisk (*) and are not nationally recognised.

                                To further know about the distinction between accredited and non-accredited courses, please
                                visit this link</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="benefit-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="fw-medium text-secondary text-decoration-underline mb-2 d-inline-block">Our Benefits</span>
                <h2>Master the Skills to Drive your Career</h2>
                <p>The right course, guided by an expert mentor, can provide invaluable insights, practical skills.</p>
            </div>
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <div class="position-absolute top-0 end-0 mt-n3 me-n4">
                                <img src="{{ asset('frontend/img/shapes/bg-1.png')}}" alt="img">
                            </div>
                            <div class="p-4 rounded-pill bg-primary-transparent d-inline-flex">
                                <i class="isax isax-book-1 fs-24"></i>
                            </div>
                            <h5 class="mt-3 mb-1">Our Mission</h5>
                            <p>Educate, train and professionalize our students in the aged care, disability sector in an
                                innovative and dynamic way such that they lead in their career path through providing
                                high-quality service with high morale and values.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <div class="position-absolute top-0 end-0 mt-n3 me-n4">
                                <img src="{{ asset('frontend/img/shapes/bg-2.png')}}" alt="img">
                            </div>
                            <div class="p-4 rounded-pill bg-secondary-transparent d-inline-flex">
                                <i class="isax isax-bookmark5 fs-24"></i>
                            </div>
                            <h5 class="mt-3 mb-1">Our Values</h5>
                            <p>Our College is committed to adhere the values and guiding principles in all areas of its
                                services. The core values we are committed to implement are: excellence in health education,
                                integrity in services, care and compassion to the clients and teamwork.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('frontend.common.reviews')
@endsection