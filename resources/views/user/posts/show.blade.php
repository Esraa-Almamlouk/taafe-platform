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
    <link rel="shortcut icon" href="../../taafe/assets/images/favicon.png">
    <!-- Bootstarp min css -->
    <link rel="stylesheet" href="../../taafe/assets/css/bootstrap.min.css">
    <!-- Mean menu css -->
    <link rel="stylesheet" href="../../taafe/assets/css/meanmenu.css">
    <!-- All min css -->
    <link rel="stylesheet" href="../../taafe/assets/css/all.min.css">
    <!-- Swiper bundle min css -->
    <link rel="stylesheet" href="../../taafe/assets/css/swiper-bundle.min.css">
    <!-- Magnigic popup css -->
    <link rel="stylesheet" href="../../taafe/assets/css/magnific-popup.css">
    <!-- Animate css -->
    <link rel="stylesheet" href="../../taafe/assets/css/animate.css">
    <!-- Nice select css -->
    <link rel="stylesheet" href="../../taafe/assets/css/nice-select.css">
    <!-- Style css -->
    <link rel="stylesheet" href="../../taafe/assets/css/style.css">
    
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

        <!-- Blog single area start here -->
        <section class="blog-single-area pt-80 pb-80">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10 order1">
                        <div class="blog__item blog-single__left-item shadow-none">
                            <div class="image">
                                @if ($post->id == "1")
                                <img src="../../taafe/assets/images/blog/taafe1.jpg" alt="post image">
                                @elseif ($post->id == "2")
                                <img src="../../taafe/assets/images/blog/taafe2.jpg" alt="post image">
                                @elseif ($post->id == "3")
                                <img src="../../taafe/assets/images/blog/taafe3.jpg" alt="post image">
                                @elseif ($post->id == "4")
                                <img src="../../taafe/assets/images/blog/taafe4.jpg" alt="post image">
                                @elseif ($post->id == "5")
                                <img src="../../taafe/assets/images/blog/taafe2.jpg" alt="post image">
                                @endif
                                <span class="blog-tag">{{ $post->category }}</span>
                            </div>
                                <h4 class="mt-40 mb-10 fs-30 p-4">{{ $post->title }}</h4>
                                <h6 class="mb-20 p-4" style="font-size: 18px; color: #3C4E63">{{ $post->content }}</h6>
                                <div class="tags-share mt-40">
                                    <div class="tags">
                                        <ul>
                                    <li>
                                        <svg width="25" height="25" viewBox="0 0 22 22" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M6.66667 4.7915C6.325 4.7915 6.04167 4.50817 6.04167 4.1665V1.6665C6.04167 1.32484 6.325 1.0415 6.66667 1.0415C7.00833 1.0415 7.29167 1.32484 7.29167 1.6665V4.1665C7.29167 4.50817 7.00833 4.7915 6.66667 4.7915ZM13.3333 4.7915C12.9917 4.7915 12.7083 4.50817 12.7083 4.1665V1.6665C12.7083 1.32484 12.9917 1.0415 13.3333 1.0415C13.675 1.0415 13.9583 1.32484 13.9583 1.6665V4.1665C13.9583 4.50817 13.675 4.7915 13.3333 4.7915ZM7.08333 12.0832C6.975 12.0832 6.86667 12.0582 6.76667 12.0165C6.65833 11.9748 6.575 11.9165 6.49167 11.8415C6.34167 11.6832 6.25 11.4748 6.25 11.2498C6.25 11.1415 6.275 11.0332 6.31667 10.9332C6.35833 10.8332 6.41667 10.7415 6.49167 10.6582C6.575 10.5832 6.65833 10.5248 6.76667 10.4832C7.06667 10.3582 7.44167 10.4248 7.675 10.6582C7.825 10.8165 7.91667 11.0332 7.91667 11.2498C7.91667 11.2998 7.90833 11.3582 7.9 11.4165C7.89167 11.4665 7.875 11.5165 7.85 11.5665C7.83333 11.6165 7.80833 11.6665 7.775 11.7165C7.75 11.7582 7.70833 11.7998 7.675 11.8415C7.51667 11.9915 7.3 12.0832 7.08333 12.0832ZM10 12.0832C9.89167 12.0832 9.78333 12.0582 9.68333 12.0165C9.575 11.9748 9.49167 11.9165 9.40833 11.8415C9.25833 11.6832 9.16667 11.4748 9.16667 11.2498C9.16667 11.1415 9.19167 11.0332 9.23333 10.9332C9.275 10.8332 9.33333 10.7415 9.40833 10.6582C9.49167 10.5832 9.575 10.5248 9.68333 10.4832C9.98333 10.3498 10.3583 10.4248 10.5917 10.6582C10.7417 10.8165 10.8333 11.0332 10.8333 11.2498C10.8333 11.2998 10.825 11.3582 10.8167 11.4165C10.8083 11.4665 10.7917 11.5165 10.7667 11.5665C10.75 11.6165 10.725 11.6665 10.6917 11.7165C10.6667 11.7582 10.625 11.7998 10.5917 11.8415C10.4333 11.9915 10.2167 12.0832 10 12.0832ZM12.9167 12.0832C12.8083 12.0832 12.7 12.0582 12.6 12.0165C12.4917 11.9748 12.4083 11.9165 12.325 11.8415L12.225 11.7165C12.1934 11.6701 12.1682 11.6196 12.15 11.5665C12.1259 11.5193 12.1091 11.4687 12.1 11.4165C12.0917 11.3582 12.0833 11.2998 12.0833 11.2498C12.0833 11.0332 12.175 10.8165 12.325 10.6582C12.4083 10.5832 12.4917 10.5248 12.6 10.4832C12.9083 10.3498 13.275 10.4248 13.5083 10.6582C13.6583 10.8165 13.75 11.0332 13.75 11.2498C13.75 11.2998 13.7417 11.3582 13.7333 11.4165C13.725 11.4665 13.7083 11.5165 13.6833 11.5665C13.6667 11.6165 13.6417 11.6665 13.6083 11.7165C13.5833 11.7582 13.5417 11.7998 13.5083 11.8415C13.35 11.9915 13.1333 12.0832 12.9167 12.0832ZM7.08333 14.9998C6.975 14.9998 6.86667 14.9748 6.76667 14.9332C6.66667 14.8915 6.575 14.8332 6.49167 14.7582C6.34167 14.5998 6.25 14.3832 6.25 14.1665C6.25 14.0582 6.275 13.9498 6.31667 13.8498C6.35833 13.7415 6.41667 13.6498 6.49167 13.5748C6.8 13.2665 7.36667 13.2665 7.675 13.5748C7.825 13.7332 7.91667 13.9498 7.91667 14.1665C7.91667 14.3832 7.825 14.5998 7.675 14.7582C7.51667 14.9082 7.3 14.9998 7.08333 14.9998ZM10 14.9998C9.78333 14.9998 9.56667 14.9082 9.40833 14.7582C9.25833 14.5998 9.16667 14.3832 9.16667 14.1665C9.16667 14.0582 9.19167 13.9498 9.23333 13.8498C9.275 13.7415 9.33333 13.6498 9.40833 13.5748C9.71667 13.2665 10.2833 13.2665 10.5917 13.5748C10.6667 13.6498 10.725 13.7415 10.7667 13.8498C10.8083 13.9498 10.8333 14.0582 10.8333 14.1665C10.8333 14.3832 10.7417 14.5998 10.5917 14.7582C10.4333 14.9082 10.2167 14.9998 10 14.9998ZM12.9167 14.9998C12.7 14.9998 12.4833 14.9082 12.325 14.7582C12.2479 14.6799 12.1882 14.5862 12.15 14.4832C12.1083 14.3832 12.0833 14.2748 12.0833 14.1665C12.0833 14.0582 12.1083 13.9498 12.15 13.8498C12.1917 13.7415 12.25 13.6498 12.325 13.5748C12.5167 13.3832 12.8083 13.2915 13.075 13.3498C13.1333 13.3582 13.1833 13.3748 13.2333 13.3998C13.2833 13.4165 13.3333 13.4415 13.3833 13.4748C13.425 13.4998 13.4667 13.5415 13.5083 13.5748C13.6583 13.7332 13.75 13.9498 13.75 14.1665C13.75 14.3832 13.6583 14.5998 13.5083 14.7582C13.35 14.9082 13.1333 14.9998 12.9167 14.9998ZM17.0833 8.19984H2.91667C2.575 8.19984 2.29167 7.9165 2.29167 7.57484C2.29167 7.23317 2.575 6.94984 2.91667 6.94984H17.0833C17.425 6.94984 17.7083 7.23317 17.7083 7.57484C17.7083 7.9165 17.425 8.19984 17.0833 8.19984Z"
                                                fill="#4b7bb4" />
                                            <path
                                                d="M13.3333 18.9582H6.66667C3.625 18.9582 1.875 17.2082 1.875 14.1665V7.08317C1.875 4.0415 3.625 2.2915 6.66667 2.2915H13.3333C16.375 2.2915 18.125 4.0415 18.125 7.08317V14.1665C18.125 17.2082 16.375 18.9582 13.3333 18.9582ZM6.66667 3.5415C4.28333 3.5415 3.125 4.69984 3.125 7.08317V14.1665C3.125 16.5498 4.28333 17.7082 6.66667 17.7082H13.3333C15.7167 17.7082 16.875 16.5498 16.875 14.1665V7.08317C16.875 4.69984 15.7167 3.5415 13.3333 3.5415H6.66667Z"
                                                fill="#4b7bb4" />
                                        </svg>
                                        <span style="margin-right: 10px">{{ $post->created_at }}</span>
                                    </li>
                                </ul>
                                    </div>
                                <div class="share">
                                    <svg width="40" height="40" viewBox="0 0 512 512" 
                                     xmlns="http://www.w3.org/2000/svg">
                                     <path 
                                     d="m352.43 298.86a53.42 53.42 0 0 0 -39.79 17.7l-100.5-50.25a53.65 53.65 0 0 0 0-20.62l100.5-50.25a53.55 53.55 0 1 0 -12.78-25.56l-100.5 50.25a53.57 53.57 0 1 0 0 71.74l100.5 50.25a53.57 53.57 0 1 0 52.57-43.26z" 
                                     fill="#797979"/>
                                    </svg>
                                </div>
                                </div>
                            </div>
                            
                            <div class="contact__form mt-60">
                                <h3 class="fw-700 mb-40">أترك تعليقاً</h3>
                                <form action="#">
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="name">الاسم</label>
                                            <input id="name" class="bg-transparent bor" style="border-color: 68699d; border-radius: 8px" type="text"
                                                placeholder="أكتب اسمك هنا">
                                        </div>
                                        <div class="col-6">
                                            <label for="email">البريد الالكتروني</label>
                                            <input class="bg-transparent bor" style="border-color: 68699d; border-radius: 8px" id="email" type="email"
                                                placeholder="أكتب بريدك الالكتروني هنا">
                                        </div>
                                    </div>
                                    <div class="text-area">
                                        <label for="massage">التعليق</label>
                                        <input type="text" class="bg-transparent bor" style="border-color: 68699d; border-radius: 8px" id="massage"
                                            placeholder="أكتب تعليقك هنا">
                                    </div>
                                    <div class="btn-two">
                                        <span class="btn-circle">
                                        </span>
                                        <a href="#" class="btn-inner">
                                            <span class="btn-text">
                                                ارسال
                                            </span>
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Blog single area end here -->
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
    <script src="../../taafe/assets/js/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap min Js -->
    <script src="../../taafe/assets/js/bootstrap.min.js"></script>
    <!-- Mean menu Js -->
    <script src="../../taafe/assets/js/meanmenu.js"></script>
    <!-- Swiper bundle min Js -->
    <script src="../../taafe/assets/js/swiper-bundle.min.js"></script>
    <!-- Counterup min Js -->
    <script src="../../taafe/assets/js/jquery.counterup.min.js"></script>
    <!-- Wow min Js -->
    <script src="../../taafe/assets/js/wow.min.js"></script>
    <!-- Magnific popup min Js -->
    <script src="../../taafe/assets/js/magnific-popup.min.js"></script>
    <!-- Nice select min Js -->
    <script src="../../taafe/assets/js/nice-select.min.js"></script>
    <!-- Isotope pkgd min Js -->
    <script src="../../taafe/assets/js/isotope.pkgd.min.js"></script>
    <!-- Waypoints Js -->
    <script src="../../taafe/assets/js/jquery.waypoints.js"></script>
    <!-- Script Js -->
    <script src="../../taafe/assets/js/script.js"></script>
</body>

</html>