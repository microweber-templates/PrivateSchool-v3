<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! meta_tags_head() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/privateschool.css') }}?v=ps1">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="PrivateSchool">

    <header class="ps-header" id="top">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <module type="logo" id="header-logo" class="ps-brand"/>
                </div>
                <div class="col-auto d-flex align-items-center">
                    <button class="ps-nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="ps-nav">&#9776;</button>
                    <nav class="ps-nav" id="ps-nav" aria-label="Primary">
                        <module type="menu" name="header_menu" id="header_menu" template="navbar"/>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="edit main-content" data-layout-container rel="content" field="content">

            {{-- Hero (legacy header/skin-1) --}}
            <section class="ps-hero" style="background-image:url('{{ template_asset('img/layouts/gallery-1-2.jpg') }}')">
                <div class="ps-hero-inner">
                    <h1>Curious minds. Confident futures.</h1>
                    <p>A caring, academically rigorous school for grades K-12, where small classes and dedicated teachers help every student thrive.</p>
                    <module type="btn" button_style="btn-primary" button_size="btn-lg px-5" text="Book a tour"/>
                </div>
            </section>

            {{-- Statement title (legacy titles/skin-3) --}}
            <section class="ps-section">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-lg-8 mx-auto">
                            <h3>Every child is known, challenged and encouraged to become their best</h3>
                            <p class="ps-lead">For more than forty years our families have trusted us to pair high academic standards with character, curiosity and kindness.</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Split content, image left (legacy content/skin-41) --}}
            <section class="ps-section-sm">
                <div class="container-fluid px-0">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-12 col-lg-6">
                            <div class="ps-media" style="background-image:url('{{ template_asset('img/layouts/gallery-1-15.jpg') }}')"></div>
                        </div>
                        <div class="col-12 col-lg-6 d-flex align-items-center">
                            <div class="col-md-10 mx-auto text-center py-5 px-4">
                                <h5 class="mb-4">Lower and Middle School</h5>
                                <h3 class="mb-4">A Joyful Start to Lifelong Learning</h3>
                                <p>With small classes and hands-on projects, our youngest students build strong reading, math and friendships in a warm and structured setting.</p>
                                <br>
                                <module type="btn" button_style="btn-primary" text="Learn More"/>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Split content, image right (legacy content/skin-41, second instance) --}}
            <section class="ps-section-sm">
                <div class="container-fluid px-0">
                    <div class="row g-0 align-items-stretch flex-lg-row-reverse">
                        <div class="col-12 col-lg-6">
                            <div class="ps-media" style="background-image:url('{{ template_asset('img/sections/home.jpg') }}')"></div>
                        </div>
                        <div class="col-12 col-lg-6 d-flex align-items-center">
                            <div class="col-md-10 mx-auto text-center py-5 px-4">
                                <h5 class="mb-4">Upper School</h5>
                                <h3 class="mb-4">Preparing for College and Beyond</h3>
                                <p>Honors and Advanced Placement courses, personal college counseling and real leadership roles prepare graduates for the best universities.</p>
                                <br>
                                <module type="btn" button_style="btn-primary" text="Learn More"/>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Page title with breadcrumb (legacy titles/skin-1) --}}
            <section class="ps-section-sm">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-lg-10 mx-auto">
                            <module type="breadcrumb"/>
                            <h1 class="mb-3">Our Educational Philosophy</h1>
                            <p>We believe great teaching starts with relationships. Our approach balances rigorous academics with the arts, athletics and service to the community.</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Features (legacy features/skin-11) --}}
            <section class="ps-section">
                <div class="container">
                    <div class="row g-4 justify-content-between">
                        <div class="col-sm-10 col-md-8 col-lg-6">
                            <div class="ps-feature text-start">
                                <div class="ps-feature-icon"><i class="mw-micon-Alarm"></i></div>
                                <div>
                                    <h4>Small Classes, Personal Attention</h4>
                                    <p>With an average class size of twelve and a student to teacher ratio of eight to one, every child is seen, heard and supported by teachers who know them well.</p>
                                    <module type="btn" text="Learn More" button_style="btn-primary"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-8 col-lg-6">
                            <div class="ps-feature text-start">
                                <div class="ps-feature-icon"><i class="mw-micon-Apple"></i></div>
                                <div>
                                    <h4>Character and Community</h4>
                                    <p>Beyond the classroom, students grow through service projects, music, theater and competitive sports that build confidence, resilience and a lasting sense of belonging.</p>
                                    <module type="btn" text="Learn More" button_style="btn-primary"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Statement with icon (legacy content/skin-33) --}}
            <section class="ps-section">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-12 col-lg-8 mx-auto ps-statement">
                            <div class="ps-statement-icon"><i class="mw-micon-Batman-Mask"></i></div>
                            <p class="ps-lead">Choosing a school is one of the most important decisions a family makes. Visit our campus, meet our teachers, sit in on a class and see for yourself how our students learn, laugh and grow every day.</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Two image cards (legacy content/skin-27) --}}
            <section class="ps-section">
                <div class="container">
                    <div class="row g-4 justify-content-center">
                        <div class="col-sm-10 col-md-6">
                            <div class="ps-card">
                                <div class="ps-card-img" style="background-image:url('{{ template_asset('img/layouts/gallery-1-8.jpg') }}')"></div>
                                <div class="ps-card-body">
                                    <h3 class="mb-2">Admissions Open</h3>
                                    <p>Applications are now being accepted for the coming school year. Our admissions team will guide you through every step, from first visit to first day.</p>
                                    <br>
                                    <module type="btn" text="Apply now" button_style="btn-primary"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-6">
                            <div class="ps-card">
                                <div class="ps-card-img" style="background-image:url('{{ template_asset('img/layouts/gallery-1-9.jpg') }}')"></div>
                                <div class="ps-card-body">
                                    <h3 class="mb-2">Scholarships and Aid</h3>
                                    <p>We are committed to welcoming talented students from every background through need-based financial aid and merit scholarships.</p>
                                    <br>
                                    <module type="btn" text="Learn more" button_style="btn-primary"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Parallax band (legacy header/skin-25) --}}
            <section class="ps-parallax" style="background-image:url('{{ template_asset('img/sections/main-home.jpg') }}')">
                <div class="container">
                    <div class="ps-parallax-inner col-12 col-lg-8">
                        <h2>Welcome to our <strong>Campus</strong></h2>
                        <p class="ps-lead">Where learning feels like home</p>
                    </div>
                </div>
            </section>

            {{-- Team (legacy team/skin-10) --}}
            <section class="ps-section">
                <div class="container">
                    <div class="row mb-5">
                        <div class="col-12 text-center">
                            <h3>Meet our Team</h3>
                            <p class="ps-lead">Dedicated teachers who know every student by name and help them reach their full potential.</p>
                        </div>
                    </div>
                    <module type="teamcard" template="skin-10"/>
                </div>
            </section>

            {{-- Accordion statement (legacy misc/skin-3) --}}
            <section class="ps-section">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h5 class="fw-bold">Admissions FAQ</h5>
                            <h1>Everything you need to know about applying, tuition and starting at our school.</h1>
                            <div class="col-md-8 mx-auto mt-5 text-start">
                                <module type="accordion" template="skin-2"/>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Contact (legacy contacts/skin-15) --}}
            <section class="ps-section-sm ps-contact">
                <div class="container-fluid px-0">
                    <div class="row g-0 text-center text-lg-start">
                        <div class="col-12 col-md-6 d-flex align-items-center">
                            <div class="px-4 px-xl-5 py-5 mx-auto">
                                <h2 class="my-4">Contact us:</h2>
                                <h6>+12 345 6789</h6>
                                <h6><a href="mailto:email@yourwebsite.com">email@yourwebsite.com</a></h6>
                                <h6>www.yourwebsite.com</h6>
                                <br>
                                <h6>Address: Sofia, Bulgaria Tzar Asen 2, floor 2, office 3</h6>
                                <h6>We love to place promotions on our social networks.</h6>
                                <h6>To follow them and know about them follow us.</h6>
                                <module type="social_links" template="skin-1"/>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 px-0 overflow-hidden">
                            <module type="google_maps" class="w-100"/>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <footer class="ps-footer">
        <div class="container">
            <div class="row text-center text-md-start">
                <div class="col-lg-5">
                    <div class="edit" rel="global" field="ps-footer-about">
                        <p class="ps-footer-brand">Private<span>School</span></p>
                        <small>An independent K-12 school nurturing curious minds and kind hearts since 1982.</small>
                    </div>
                    <module type="menu" class="footer-menu mt-3" template="simple" name="footer_menu"/>
                </div>
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="edit" rel="global" field="ps-footer-contact">
                        <small>Phone</small>
                        <p class="mt-1">123-456-7890</p>
                        <small>Email</small>
                        <p class="mt-1"><a href="mailto:mail@yourcompany.com">mail@yourcompany.com</a></p>
                        <p class="mt-3">Social</p>
                    </div>
                    <module type="social_links" template="skin-4"/>
                </div>
                <div class="col-lg-3 mt-4 mt-lg-0">
                    <div class="edit" rel="global" field="ps-footer-address">
                        <small>California</small>
                        <p class="mt-1">21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
                        <small>New York</small>
                        <p class="mt-1">74 Howell Islands Suite 834 Rochester, NY</p>
                    </div>
                </div>
            </div>
            <div class="ps-footer-bottom text-center">
                <small>&copy; All Rights Reserved.</small>
            </div>
        </div>
    </footer>

    <button id="ps-to-top" class="ps-to-top" type="button" aria-label="Back to top"><i class="mdi mdi-arrow-up"></i></button>

    <script>
        (function () {
            var toggle = document.querySelector('.ps-nav-toggle');
            var nav = document.getElementById('ps-nav');
            if (toggle && nav) {
                toggle.addEventListener('click', function () {
                    var open = nav.classList.toggle('is-open');
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            }
            var toTop = document.getElementById('ps-to-top');
            if (toTop) {
                window.addEventListener('scroll', function () {
                    toTop.classList.toggle('is-visible', window.scrollY > 400);
                });
                toTop.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }
        })();
    </script>

</body>
</html>
