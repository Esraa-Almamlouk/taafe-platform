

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
    
    <style>
        main {
            background: transparent url("../../taafe/assets/images/pattern.svg") left top 0px no-repeat;
            height: 100%;
            width: 100%;
            padding-block-start: 50px;
        }
        h6{
            color: #797979;
            font-size: 16px
        }
        input{
            font-size: 14px; 
            padding: 8px;
        }
    </style>

</head>

<body>

    <!-- Preloader area start -->
    <div id="loading">
        <div id="loading-center">
            <div id="loading-center-absolute">
                <div class="loading-icon text-center d-flex flex-column align-items-center justify-content-center">
                    <img class="loading-logo" src="../../taafe/assets/images/loading.gif" alt="icon">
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
                    <div class="btn-two d-lg-inline-block">
                        <a href="{{ route('registeration') }}" class="btn-inner">
                            <span class="btn-text">
                                التسجيل في المنصة
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header area end here -->

    <!-- Sidebar area start here -->
    <div id="targetElement" class="sidebar-area sidebar__hide">
        <div class="sidebar__overlay"></div>
        <a href="{{ route('home') }}" class="logo mb-40">
            <img src="../../taafe/assets/images/logo/logo.svg" alt="logo">
        </a>

        <ul class="info pt-40">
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

                    <li>
                        <a href="{{ route('registeration') }}">التسجيل في المنصة</a></li>                          
                    </li>
                </ul>

        
        <div class="mobile-menu overflow-hidden"></div>
        <ul class="info pt-40">
            <li><i class="fa-solid primary-color fa-location-dot"></i> <a href="#0">example@example.com</a>
            </li>
            <li class="py-2"><i class="fa-solid primary-color fa-phone-volume"></i> <a
                    href="tel:+208-6666-0112">+208-6666-0112</a>
            </li>
            <li><i class="fa-solid primary-color fa-paper-plane"></i> <a href="#0">info@example.com</a></li>
        </ul>
        <div class="social-icon mt-20">
            <a href="#0"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#0"><i class="fa-brands fa-twitter"></i></a>
            <a href="#0"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#0"><i class="fa-brands fa-pinterest-p"></i></a>
        </div>
        <button id="closeButton" class="text-white"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <!-- Sidebar area end here -->
    <main>
            <!-- login area start here -->
            <div style="display: flex; justify-content: center;" class="container mb-60">
                      
              <div style="display: flex; justify-content: center;" class="col-sm-12 col-md-8 col-lg-6 col-xl-5 col-12">
                  <div class="card shadow p-sm-5 p-xl-1">
                            <div class="card-body">
                                                
                                <!-- Session Status -->
                                <x-auth-session-status class="mb-4" :status="session('status')" />
                              <h2 class="mb-4 text-center" style="font-size: 20px;">تسجيل الدخول </h2>
                              
                              <form class="form" method="POST" action="{{ route('login') }}">
                                  @csrf
      
                                  <div class="row">
                                  <div class="mb-3 col-md-12 form-field">
                                      <label class="form-label" for="phone_number"><h6>رقم الهاتف : </h6></label>
                                          <input type="text" id="phone_number" name="phone_number" class="form-control mt-1" pattern="(091|092|094|095)[0-9]{7}" :value="old('phone_number')" required />
                                          <small style="font-size: 12px; color: red;" ></small>
                                  </div>
      
                                  <div class="mb-3 col-md-12 form-field">
                                      <label class="form-label" for="password"><h6>كلمة المرور :</h6></label>
                                          <input type="password" id="password" name="password" class="form-control mt-1" required/>
                                          <small style="font-size: 12px; color: red;" ></small>
                                  </div>
                                  <div class="mb-3 col-md-12 mt-3 d-flex justify-content-center" >
                                  <div class="g-recaptcha" data-callback="recaptchaCallback" data-expired-callback="recaptchaExpirationCallback" data-sitekey="6Ld9EgEaAAAAAKSyYdQPpzezTbvlHeeJbbwG8EGP"><div style="width: 304px; height: 78px;"><div>
                                    <iframe title="reCAPTCHA" width="304" height="78" role="presentation" name="a-ilag77m9jlud" frameborder="0" scrolling="no" sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-top-navigation allow-modals allow-popups-to-escape-sandbox allow-storage-access-by-user-activation" src="https://www.google.com/recaptcha/api2/anchor?ar=1&amp;k=6Ld9EgEaAAAAAKSyYdQPpzezTbvlHeeJbbwG8EGP&amp;co=aHR0cHM6Ly9laHNhbi5zYTo0NDM.&amp;hl=ar&amp;v=yiNW3R9jkyLVP5-EEZLDzUtA&amp;size=normal&amp;cb=y7qcsimzj8aj"></iframe></div>
                                    <textarea id="g-recaptcha-response" name="g-recaptcha-response" class="g-recaptcha-response" style="width: 400px; height: 40px; border: 1px solid rgb(193, 193, 193); margin: 10px 25px; padding: 0px; resize: none; display: none;">
                                </textarea></div>
                                <iframe style="display: none;"></iframe>
                                  </div></div>

                                  <div class="text-center form-field mt-3">
                                      <div class="btn-two d-lg-inline-block ">
                                          <button type="submit" class="btn-inner">
                                              <span class="btn-text">
                                                  تسجيل الدخول 
                                              </span>
                                          </button>
                                      </div>
                                          <div class="text-primary-green pb-2 pt-2 register-link">ليس لديك حساب؟ <a href="{{route('register')}}" class="fw-bold" style="color: #68699d">التسجيل</a></div>
                                  </div>
                              </form>
                          </div>
                      </div>
                  </div>  
              </div>
          </main>
          <!-- /register area end here -->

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