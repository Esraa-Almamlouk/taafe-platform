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
            width: 100%;;
        }

    .payment{
    display: flex;;
    align-items: center;
    justify-content: center;
    max-width: 500px;
   
    }
/* Styles for payment logos */
.payment-logo-wrapper {
    display: block;
    width: 50px;
    height: 50px;
}
.StepCardForm-hyperPayForm__tab{
margin: 0 10px 20px;
}

.payment-logo-wrapper a {
    display: block;
    width: 100%;
    height: 100%;
    border: 1px solid #ced4da;
    border-radius: 8px;
    border-width: 1px;
    background-size: cover;
}

/* Styles for modal */
.modal-content {
    background-color: #fff;
    border-radius: 12px;
}

.modal-title {
    margin-top: 30px;
    margin-bottom: -30px;
}

.modal-body {
    padding: 20px;
}

.modal-footer {
    padding: 15px;
    justify-content: center;
}

/* Styles for anchor tags */
a {
    color: inherit;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Additional styles */
.btn-circle {
    /* Add your styles for the circle button */
}

.btn-inner {
    border-radius: 50pxx;
}

/* You can add more styles as needed */
/* Styles for payment logos */
.payment-logo-wrapper {
    display: block;
    width: 50px;
    height: 50px;
}

.payment-logo-wrapper a {
    display: block;
    width: 100%;
    height: 100%;
    border: 1px solid #ced4da;
    border-radius: 8px;
    border-width: 1px;
    background-size: cover;
}

/* Styles for modal */
.modal-content {
    background-color: #fff;
    border-radius: 10px;
}

.modal-title {
    margin-top: 30px;
    margin-bottom: -30px;
}

.modal-body {
    padding: 20px;
}

.modal-footer {
    padding: 15px;
    justify-content: center;
}

    </style>


</head>

<body>

    <!-- Preloader area start -->
    <div id="loading">
        <div id="loading-center">
            <div id="loading-center-absolute">
                <div class="loading-icon text-center d-flex flex-column align-items-center justify-content-center">
                    <img class="loading-logo" src="../../taafe/../../taafe/assets/images/loading.gif" alt="icon">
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
        <section  style="display: flex; justify-content: center;" class="blog-single-area pt-60 pb-120">
            <div style="display: flex; justify-content: center;" class="container">
                <div class="col-lg-10 justify-content-center">
                    <div class="row">
                        <div class="col-lg-7 order-1 mt-10">
                           <div class="blog__item blog-single__left-item shadow" style="border-radius: 10px">
                            <div class="image">
                                @if ($fundraiser->id == "1")
                                <img src="../../taafe/assets/images/fundraiser/patient3.jpg" alt="fundraiser image">
                                @elseif ($fundraiser->id == "2")
                                <img src="../../taafe/assets/images/fundraiser/patient2.jpg" alt="fundraiser image">
                                @elseif ($fundraiser->id == "3")
                                <img src="../../taafe/assets/images/fundraiser/patient1.jpg" alt="fundraiser image">
                                @elseif ($fundraiser->id == "4")
                                <img src="../../taafe/assets/images/fundraiser/patient2.jpg" alt="fundraiser image">
                                @elseif ($fundraiser->id == "5")
                                <img src="../../taafe/assets/images/fundraiser/patient1.jpg" alt="fundraiser image">
                                @endif
                            </div>

                            <div class="progress-area px-4 pb-4 pt-35">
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
                                <div class="progress__goal mt-15 pb-30" style="border-bottom: 1px solid #f1f1f1;">
                                    <h6>المبلغ المطلوب : <span>{{ $fundraiser->target_amount }}</span></h6>
                                    <h6>تم جمع : <span>{{ $fundraiser->raised_amount }}</span></h6>
                                </div>
                            </div>
                            <div class="blog__content p-4">
                                <h4 class=" mb-20 fs-30">{{ $fundraiser->title }}</h4>
                                <h6 class="mb-20 mt-20 " style="color: #3C4E63">{{ $fundraiser->description }}</h6>
                            </div>
                        </div>
                       
                    </div>
                    <div class="col-lg-5 order-2 mt-10" style="background-color: #fff">
                        <div  class="blog-single__right-item">
                            <div class="blog-single__review shadow p-4"style="border-radius: 12px;">

                                <h6 class="mt-10 mb-20">قيمة التبرع</h6>
                                <div class="donation-amount-area">

                                    <div class="amount-group mb-20 d-flex">
                                        <button style="width:30%" class="amount-btn fw-bold">10 د.ل</button>
                                        <button style="width:30%" class=" amount-btn fw-bold">20 د.ل</button>
                                        <button style="width:30%" class="amount-btn fw-bold">50 د.ل</button>
                                        
                                    </div>
                                   
                                   

                                    <div class="mt-2 mb-3 col-12">
                                        <h6 class="mt-10 mb-20">قيمة المبلغ</h6>
                                        <input style="width: 100%; font-size: 16px; border-radius: 6px"
                                          id="largeInput"
                                          class="form-control form-control-lg addAmount-value fw-bold mb-30" type="text" placeholder="10 د.ل"/>
                                    </div>

                                <h6 class="mb-30">اختر طريقة الدفع</h6>
                                <div class="payment">
                                    <div>
                                        <p class="demo-inline-spacing">
                                            <div class="StepCardForm-hyperPayForm__tab">
                                                <span class="payment-logo-wrapper">
                                                    <a href="#modalCenter1" data-bs-toggle="modal" data-bs-target="#modalCenter1" style="background: url('../../taafe/assets/images/icon/image 66.png'); background-size: cover; border: 1px solid #ced4da; border-radius: 8px; border-color: #D8D8D8; border-width: 1px; width: 50px; height: 50px; display: block;"></a>
                                                </span>
                                            </div>
                                        </p>
                                    </div>
                                    <div>
                                        <p class="demo-inline-spacing">
                                            <div class="StepCardForm-hyperPayForm__tab">
                                                <span class="payment-logo-wrapper">
                                                    <a href="#modalCenter2" data-bs-toggle="modal" data-bs-target="#modalCenter2" style="background: url('../../taafe/assets/images/icon/image 67.png'); background-size: cover; border: 1px solid #ced4da; border-radius: 8px; border-color: #D8D8D8; border-width: 1px; width: 50px; height: 50px; display: block;"></a>
                                                </span>
                                            </div>
                                        </p>
                                    </div>
                                    <div>
                                        <p class="demo-inline-spacing">
                                            <div class="StepCardForm-hyperPayForm__tab">
                                                <span class="payment-logo-wrapper">
                                                    <a href="#modalCenter3" data-bs-toggle="modal" data-bs-target="#modalCenter3" style="background: url('../../taafe/assets/images/icon/image 68.png'); background-size: cover; border: 1px solid #ced4da; border-radius: 8px; border-color: #D8D8D8; border-width: 1px; width: 50px; height: 50px; display: block;"></a>
                                                </span>
                                            </div>
                                        </p>
                                    </div>
                                    <div>
                                        <p class="demo-inline-spacing">
                                            <div class="StepCardForm-hyperPayForm__tab">
                                                <span class="payment-logo-wrapper">
                                                    <a href="#modalCenter4" data-bs-toggle="modal" data-bs-target="#modalCenter4" style="background: url('../../taafe/assets/images/icon/image 69.png'); background-size: cover; border: 1px solid #ced4da; border-radius: 8px; border-color: #D8D8D8; border-width: 1px; width: 50px; height: 50px; display: block;"></a>
                                                </span>
                                            </div>
                                        </p>
                                    </div>
                                    <div>
                                        <p class="demo-inline-spacing">
                                            <div class="StepCardForm-hyperPayForm__tab">
                                                <span class="payment-logo-wrapper">
                                                    <a href="#modalCenter5" data-bs-toggle="modal" data-bs-target="#modalCenter5" style="background: url('../../taafe/assets/images/icon/image 70.png'); background-size: cover; border: 1px solid #ced4da; border-radius: 8px; border-color: #D8D8D8; border-width: 1px; width: 50px; height: 50px; display: block;"></a>
                                                </span>
                                            </div>
                                        </p>
                                    </div>
                                </div>


                <!-- فورم متع سداد -->
                <div class="modal fade" id="modalCenter1" tabindex="-1" aria-labelledby="modalCenterTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                                <div style="margin-top: 30px;" class="text-center">
                                    <img src="assets/images/icon/image 66.png" alt="" height="50" />
                                    <h5 class="text-center mt-2" id="modalCenterTitle"> بيانات حسابك في سداد</h5>
                
                                </div>
                
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col mb-3">
                                        <label for="nameWithTitle" class="form-label">رقم الهاتف</label>
                                        <input type="text" id="nameWithTitle" class="form-control" />
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <div class="col mb-3">
                                        <label for="birthdate" class="form-label" style="font-family: 'Tajawal Regular', sans-serif;">تاريخ الميلاد:</label>
                                        <input type="date" id="birthdate" name="birthdate" class="form-control" style="font-family: 'Tajawal Regular', sans-serif; text-align: right;" required>
                                    </div>
                
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">الغاء</button>
                                <button type="button" class="btn btn-primary">ادفع الان</button>
                            </div>
                        </div>
                    </div>
                </div>
                                

                <!-- فورم متع ادفع لي -->
                <div class="modal fade" id="modalCenter2" tabindex="-1" aria-labelledby="modalCenterTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div style="margin-top: 30px;" class="text-center">
                                <img src="../../taafe/assets/images/icon/image 67.png" alt="" height="50" />
                                <h5 class="text-center mt-2" id="modalCenterTitle"> بيانات حسابك في ادفع لي</h5>
            
                            </div>
            
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="nameWithTitle" class="form-label">رقم الهاتف</label>
                                    <input type="text" id="nameWithTitle" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">الغاء</button>
                            <button type="button" class="btn btn-primary">ادفع الان</button>
                        </div>
                    </div>
                    </div>
                </div>

                    <!-- فورم متع الشير-->
                    <div class="modal fade" id="modalCenter3" tabindex="-1" aria-labelledby="modalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                          
                         <div class="modal-content">
                          <div class="modal-head mb-0">
                            <button style="margin-inline-start: 5px;" id="toggle-share-modal" class="btn btn-close" type="button" data-bs-toggle="modal" data-bs-target="#share-modal" aria-label="إغلاق"></button>
                        </div>
                        <div>
                            <div style="margin-top: 30px; margin-bottom: -30px;" class="text-center">
                                <h6 style="margin-top: 20px;" class="modal-title text-center" id="modalCenterTitle">ساهم في العلاج عن طريق مشاركتك الحالة للآخرين</h6>
                            </div>
                            
                        </div>
                        <div style="margin-top: 30px;" class="modal-body">
              
                          <div style="display: flex;
                          justify-content: center;
                          margin-block-end: 310px;" class="social-icons">
                            <a id="whatsappShareLink" class="btn watsapp">
                                <div style="align-items: center;
                                display: flex;
                                justify-content: center;">
                                    <img  loading="lazy" src="../../taafe/assets/images/icon/whatsapp.svg" width="46px" height="46px" alt="مشاركة عبر WhatsApp">
                                </div>
                            </a>
                            <a id="twitterShareLink" class="btn twitter">
                                <div style="align-items: center;
                                display: flex;
                                justify-content: center;">
                                    <img loading="lazy" src="../../taafe/assets/images/icon/twitter.svg" width="46px" height="46px"  alt="مشاركة عبر Twitter">
                                </div>
                            </a>
                            <a id="facebookShareLink" class="btn facebook">
                                <div style=" align-items: center;
                                display: flex;
                                justify-content: center;">
                                    <img style="vertical-align: middle;     overflow-clip-margin: content-box;
                                    overflow: clip;" loading="lazy" src="../../taafe/assets/images/icon/facebook.svg" width="46px" height="46px"  alt="مشاركة عبر Facebook">
                                </div>
                            </a>
                        </div>
                          <div style="margin-top: 10px;align-items: center;
                         border: 2px solid #d9d9d9;
                         border-radius: 30px;
                         display: flex;
                         margin-block-end: 30px;" class="share-link">
                          <input  style="direction:ltr; border: none;
                          color: #8d8d8d;
                          flex: 1;
                          font-size: 16px;
                          height: 28px;
                          margin: 0 5px;
                          outline: none;" id="ghiras_link_text" type="text" readonly="" aria-label="رابط المشاركة">
                          <button style="background: #3d5a96;color: #fff; width: 30%;" 
                           class="btn btn-primary-green rounded-pill">نسخ الرابط</button>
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
    <script>
        const paymentLogos = document.querySelectorAll('.payment-logo-wrapper a');

paymentLogos.forEach(logo => {
  logo.addEventListener('click', () => {
    const targetModal = document.querySelector(logo.getAttribute('data-target'));
    targetModal.show();
  });
});
    </script>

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