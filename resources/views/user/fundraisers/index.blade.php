<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taafe</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap">
    <!-- Favicon img -->
    <link rel="shortcut icon" href="../taafe/assets/images/favicon.png">
    <!-- Bootstarp min css -->
    <link rel="stylesheet" href="../taafe/assets/css/bootstrap.min.css">
    <!-- Mean menu css -->
    <link rel="stylesheet" href="../taafe/assets/css/meanmenu.css">
    <!-- All min css -->
    <link rel="stylesheet" href="../taafe/assets/css/all.min.css">
    <!-- Swiper bundle min css -->
    <link rel="stylesheet" href="../taafe/assets/css/swiper-bundle.min.css">
    <!-- Magnigic popup css -->
    <link rel="stylesheet" href="../taafe/assets/css/magnific-popup.css">
    <!-- Animate css -->
    <link rel="stylesheet" href="../taafe/assets/css/animate.css">
    <!-- Nice select css -->
    <link rel="stylesheet" href="../taafe/assets/css/nice-select.css">
    <!-- Style css -->
    <link rel="stylesheet" href="../taafe/assets/css/style.css">
    <style>
        main {
            background: transparent url("../../taafe/assets/images/pattern.svg") left top 0px no-repeat;
            height: 100%;
            width: 100%;;
        }
    </style>
</head>

<body>

    <!-- Preloader area start -->
    <div id="loading">
        <div id="loading-center">
            <div id="loading-center-absolute">
                <div class="loading-icon text-center d-flex flex-column align-items-center justify-content-center">
                    <img class="loading-logo" src="../taafe/assets/images/loading.gif" alt="icon">
                </div>
            </div>
        </div>
    </div>
    <!-- Preloader area end -->

        <!-- Header area start here -->
        <header class="header-area">
            <div class="container">
                <div class="header__main">
                    <a href="{{ route('home') }}" class="logo">
                        <img src="../../taafe/assets/images/logo.svg" alt="logo">
                    </a>
                    <div class="main-menu">
                        <nav>
                            <ul>
                                <li class="has-megamenu">
                                    <a href="{{ route('home') }}">الرئيسية</a>
                                </li>
    
                                <li> 
                                    <a href="{{ route('fundraisers.index') }}">الحالات</a>
                                </li>
                                
                                <li>
                                    <a href="{{ route('posts.index') }}">المدونة</a> 
                                </li>
    
                                <li>
                                    <a href="{{ route('about') }}">عن تعافٍ</a></li>                          
                                </li>
                            
                            </ul>
                        </nav>
                    </div>
                    <div class="btn-two d-none d-lg-inline-block">
                        <a href="{{ route('registeration') }}" class="btn-inner">
                            <span class="btn-text">
                                التسجيل في المنصة
                            </span>
                        </a>
                    </div>
                    <div class="bars d-lock d-lg-none">
                        <i id="openButton" class="fa-solid fa-bars"></i>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header area end here -->

    <!-- Sidebar area start here --><div id="targetElement" class="sidebar-area sidebar__hide" style="background-color: #ffffff;">
        <div class="sidebar__overlay"></div>
        <div class="bt-20 pb-30">
        <a href="{{ route('home') }}" class="logo mb-40" style="display: block; margin: 0 auto; text-align: center;">
            <img src="../../taafe/assets/images/taafewhite.svg" alt="logo">
        </a>
    </div>

<div>
        <ul class="info pt-20 pb-20" style="border-bottom: 1px solid rgba(255, 255, 255, 0.25)">
            <li class="has-megamenu">
                
                        <a href="{{ route('home') }}">الرئيسية</a>
                    </li>

                    <li class="pt-1" > 
                        <a href="{{ route('fundraisers.index') }}">الحالات</a>
                    </li>
                    
                    <li class="pt-1" >
                        <a href="{{ route('posts.index') }}">المدونة</a> 
                    </li>

                    <li class="pt-1" >
                        <a href="{{ route('about') }}">عن تعافٍ</a></li>                          
                    </li>
                </ul>
            </div>

        
        <div class="mobile-menu overflow-hidden"></div>
        <button id="closeButton" class="text-white"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <!-- Sidebar area end here -->


    <main>

</div>
{{-- 
        <p class="tajawal-bold" style="display: flex; justify-content: center; color:#68699d ; font-size: 20px;"> ﴿وَمَنْ أَحْيَاهَا فَكَأَنَّمَا أَحْيَا النَّاسَ جَمِيعاً﴾</p>
 --}}

        <!-- Cause area start here -->
        <section class="cause-area pt-60 pb-120">
            <div class="container">
                <div class="row g-4">

                    @foreach ($fundraisers as $fundraiser)
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                        
                        <div class="cause__item">
                            <div class="cause__image image">
                                @if ($fundraiser->id == "1")
                                <img src="../../taafe/assets/images/fundraiser/patient3.jpg" alt="fundraiser image">
                                @elseif ($fundraiser->id == "2")
                                <img src="../../taafe/assets/images/fundraiser/patient2.jpg" alt="fundraiser image">
                                @elseif ($fundraiser->id == "3")
                                <img src="../../taafe/assets/images/fundraiser/patient1.jpg" alt="fundraiser image">
                                @elseif ($fundraiser->id == "4")
                                <img src="../../taafe/assets/images/fundraiser/patient2.jpg" alt="fundraiser image">
                                @elseif ($fundraiser->id == "5")
                                <img src="../../taafe/assets/images/fundraiser/patient3.jpg" alt="fundraiser image">
                                @endif
                                <span class="cause-tag">{{ $fundraiser->category }}</span>
                            </div>
                            <div class="cause__content">
                                <h5 class="mb-4 mt-20">
                                    <a href="cause-single.html" class="primary-hover">{{ $fundraiser->title }}</a>
                                </h5>
                                <div class="progress-area">
                                    @if ($fundraiser->id == "1")
                                    <div class="progress__item">
                                    <div class="progress__content" role="progressbar"
                                        style="width: 28.5%" aria-valuenow="28.5%" aria-valuemin="0"
                                        aria-valuemax="100"> 28.5% </div>
                                    </div>
                                    @elseif ($fundraiser->id == "2")
                                    <div class="progress__item">
                                        <div class="progress__content" role="progressbar"
                                            style="width: 43%" aria-valuenow="43%" aria-valuemin="0"
                                            aria-valuemax="100"> 43% </div>
                                        </div>
                                    @elseif ($fundraiser->id == "3")
                                    <div class="progress__item">
                                        <div class="progress__content" role="progressbar"
                                            style="width: 40%" aria-valuenow="40%" aria-valuemin="0"
                                            aria-valuemax="100"> 40% </div>
                                        </div>
                                    @elseif ($fundraiser->id == "4")
                                    <div class="progress__item">
                                        <div class="progress__content" role="progressbar"
                                            style="width: 33%" aria-valuenow="33%" aria-valuemin="0"
                                            aria-valuemax="100"> 33% </div>
                                        </div>
                                    @elseif ($fundraiser->id == "5")
                                    <div class="progress__item">
                                        <div class="progress__content" role="progressbar"
                                            style="width: 62.5%" aria-valuenow="62.5%" aria-valuemin="0"
                                            aria-valuemax="100"> 62.5% </div>
                                        </div>
                                    @endif
                                    <div class="progress__goal mt-15">
                                        <h6>المبلغ المطلوب : <span>{{ $fundraiser->target_amount }}</span></h6>
                                        <h6>تم جمع  : <span>{{ $fundraiser->raised_amount }}</span></h6>
                                    </div>
                                
                                    <div class="d-flex justify-content-between mt-30 ">
                                        <div class="btn-three"  style="width: 80%">
                                            <span class="btn-circle">
                                            </span>
                                            <a href="{{ route('fundraisers.show', $fundraiser->id) }}" class="btn-inner">
                                                <span class="btn-text">
                                                    تبرع الآن
                                                </span>
                                            </a>
                                        </div>
                                        <div class="p-2" style="border: 1px solid #68699d; border-radius: 18px">
                                        <img src="../../taafe/assets/images/icon/share.svg" alt="logo" style="height: 40px; width: 40px">
                                        </div>
                                        </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        <!-- Cause area end here -->
    </main>

    <!-- Footer area start here -->
    <footer class="footer-area secondary-bg overflow-hidden">
        <div class="footer__main-wrp">
                <div class="container col-lg-12">
                    <div class="row g-2 justify-content-justify">
                        <div class="col-lg-3 col-sm-6 ">
                            <div class="footer__item pt-30 pb-30">
                                <div class="pt-20 pb-20">
                                    <img src="../taafe/assets/images/taafewhite.svg" alt="logo" style="height: 75px; width: 75px">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 ">
                        </div>
                        <div class="col-lg-3 col-sm-6 ">
                            <div class="footer__item pt-30 pb-30">
                                <div class="pt-20 pb-20" >
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">

                            <div class="footer__item pt-30 pb-30" style="margin-right: 20px;" >
                                <div class="pt-20 pb-20">
                                <div class="social-icon">
                                    <a href="#0"><i class="fa-brands fa-facebook-f"></i></a>
                                    <a href="#0"><i class="fa-brands fa-instagram"></i></a>
                                    <a href="#0"><i class="fa-brands fa-linkedin-in"></i></a>
                                    <a href="#0"><i class="fa-brands fa-pinterest-p"></i></a>
                                </div>
                                <p style="color: white; padding-top: 10px; text-align:center">Taafe@gmail.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </footer>
        <footer >
            <div class="footer__copytext">
                <p style="font-size: 18px;">جميع حقوق النشر محفوظة لمنصة تعافٍ - 2024 &copy; </a></p>
            </div>
        </footer>
    <!-- Footer area end here -->


    <!-- Back to top area start here -->
    <div class="scroll-up">
        <svg class="scroll-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>
    <!-- Back to top area end here -->

    <!-- Jquery 3. 7. 1 Min Js -->
    <script src="../taafe/assets/js/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap min Js -->
    <script src="../taafe/assets/js/bootstrap.min.js"></script>
    <!-- Mean menu Js -->
    <script src="../taafe/assets/js/meanmenu.js"></script>
    <!-- Swiper bundle min Js -->
    <script src="../taafe/assets/js/swiper-bundle.min.js"></script>
    <!-- Counterup min Js -->
    <script src="../taafe/assets/js/jquery.counterup.min.js"></script>
    <!-- Wow min Js -->
    <script src="../taafe/assets/js/wow.min.js"></script>
    <!-- Magnific popup min Js -->
    <script src="../taafe/assets/js/magnific-popup.min.js"></script>
    <!-- Nice select min Js -->
    <script src="../taafe/assets/js/nice-select.min.js"></script>
    <!-- Isotope pkgd min Js -->
    <script src="../taafe/assets/js/isotope.pkgd.min.js"></script>
    <!-- Waypoints Js -->
    <script src="../taafe/assets/js/jquery.waypoints.js"></script>
    <!-- Script Js -->
    <script src="../taafe/assets/js/script.js"></script>
</body>

</html>