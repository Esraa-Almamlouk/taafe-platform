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
        input::placeholder{
            color: #79799d;
            font-weight: bold;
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
        <!-- Banner area start here -->
        <section class="banner-two-area">
            <div class="swiper banner-two__slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="slide-bg" data-background="../../taafe/assets/images/banner/23.jpg"></div>
                        <div class="container">
                            
                            <div class="banner-two__content">
                                <h4 data-delay=".3s">منصة تعافٍ لدعم مرضى السرطان</h4>
                                <h1 data-delay=".5s">كن لهم تعافٍ بعطائك الكريم وساهم في إنقاذ حياة شخص ما</h1>
                                <div class="btn-one mt-50"  data-delay="1s">
                                    <span class="btn-circle">
                                    </span>
                                    <a href="cause-single.html" class="btn-inner">
                                        <span class="btn-text">
                                            تبرع بثقة
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            
            <ul class="banner-two__social">
                <li>
                    <a href="#0"><i class="fa-brands fa-facebook-f"></i></a>
                </li>
                <li>
                    <a href="#0" class="active"><i class="fa-brands fa-twitter"></i></a>
                </li>
                <li>
                    <a href="#0"><i class="fa-brands fa-linkedin-in"></i></a>
                </li>
            </ul>
            <div class="banner-two__shape wow slideInLeft" data-wow-delay="600ms" data-wow-duration="1500ms">
                <img  src="../../taafe/assets/images/shape/banner-line.png" alt="shape">
            </div>
        </section>
        <!-- Banner area end here -->

        <!-- Cause area start here -->
        <section class="cause-area pt-60 pb-100">
            <div class="container">
                <div class="section-header-header mb-60 text-center">
                    <h2>كن عوناً لهم بعطائك</h2>
                </div>

                <div class="row g-4">

                    @foreach ($fundraisers as $fundraiser)
                    @if ($fundraiser->id == "1" || $fundraiser->id == "2" || $fundraiser->id == "3")
                    <div class="col-xl-4 col-md-6">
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
                    @endif
                @endforeach
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-3"> 
                                <div class="btn-three mt-30">
                                    <span class="btn-circle" style="width: 3px;"></span>
                                    <a href="{{ route('fundraisers.index') }}" class="btn-inner">
                                        <span class="btn-text">مزيد من الحالات</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        
        <!-- Cause area end here -->

        <!-- Donate area start here -->
        <section class=" donate-area secondary-bg overflow-hidden" style="background-image: url('../../taafe/assets/images/donate.jpg'); background-size: cover; background-position: center; height: 600px">
    <div class="container">
        <div class="row align-items-right mt-5">
            <div >
                <div class="donate__item col-l-12">
                    <div class="section-header mb-40">
                        
                        <h2 class="text-white">
                            اظهر حُبك بطريقة خاصة.. تبرع لمن تحب ..</h2>
                    </div>
                    
                    <div class="donate__amount justify-content-between mt-60" style="width: 60%">
                        <button class="amount-btn" style="font-size: 16px; border-radius: 10px;background-color: rgba(255, 255, 255, 0.3);" ><h6 style="color: #79799d"> 10 د.ل</h6></button>
                        <button class="amount-btn" style="font-size: 16PX; border-radius: 10px;background-color: rgba(255, 255, 255, 0.3);" ><h6 style="color: #79799d"> 20 د.ل</h6></button>
                        <button class="amount-btn"style="font-size: 16px; border-radius: 10px;background-color: rgba(255, 255, 255, 0.3);" ><h6 style="color: #79799d"> 50 د.ل</h6></button>
                    </div>
                    <div class=" mt-30" style="width: 60%">
                        <input type="text" class="addAmount-value p-2" style="width: 100%; font-size: 16px; border-radius: 10px;font-weight: bold; color: #79799d; background-color: rgba(255, 255, 255, 0.3);" placeholder="مبلغ التبرع ">
                    </div>  
                    <div class=" mb-20 mt-50">
                        <h4 class="text-white">
                            اختر طريقة الدفع</h4>
                    </div>                             
                    
                    <div style="display: flex;" class="payment">
                        <div>
                            <p class="demo-inline-spacing">
                                <div class="StepCardForm-hyperPayForm__tab">
                                    <span class="payment-logo-wrapper">
                                        <a href="#modalCenter1" data-bs-toggle="modal" data-bs-target="#modalCenter1" style="background: url('../../taafe/assets/images/icon/image 66.png'); background-size: cover; border-radius: 8px; border-width: 1px; width: 50px; height: 50px; display: block; margin-inline-end: 20px;"></a>
                                    </span>
                                </div>
                            </p>
                        </div>
                        <div>
                            <p class="demo-inline-spacing">
                                <div class="StepCardForm-hyperPayForm__tab">
                                    <span class="payment-logo-wrapper">
                                        <a href="#modalCenter2" data-bs-toggle="modal" data-bs-target="#modalCenter2" style="background: url('../../taafe/assets/images/icon/image 67.png'); background-size: cover; border-radius: 8px; border-width: 1px; width: 50px; height: 50px; display: block;margin-inline-end: 20px;"></a>
                                    </span>
                                </div>
                            </p>
                        </div>
                        <div>
                            <p class="demo-inline-spacing">
                                <div class="StepCardForm-hyperPayForm__tab">
                                    <span class="payment-logo-wrapper">
                                        <a href="#modalCenter3" data-bs-toggle="modal" data-bs-target="#modalCenter3" style="background: url('../../taafe/assets/images/icon/image 68.png'); background-size: cover; border-radius: 8px; border-width: 1px; width: 60px; height: 60px; display: block;margin-inline-end: 20px;"></a>
                                    </span>
                                </div>
                            </p>
                        </div>
                        <div>
                            <p class="demo-inline-spacing">
                                <div class="StepCardForm-hyperPayForm__tab">
                                    <span class="payment-logo-wrapper">
                                        <a href="#modalCenter4" data-bs-toggle="modal" data-bs-target="#modalCenter4" style="background: url('../../taafe/assets/images/icon/image 69.png'); background-size: cover;  border-radius: 8px; border-width: 1px; width: 50px; height: 50px; display: block;margin-inline-end: 20px;"></a>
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
                                    <img src="../../taafe/assets/images/icon/image 66.png" alt="" height="50" />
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

                </div>
            </div>
            <div class="col-xl-6">
                <div class="image donate__image wow fadeInLeft pr-60" data-wow-delay="200ms" data-wow-duration="1500ms">
                </div>
            </div>
        </div>
    </div>
</section>

        <!-- Donate area end here -->
        <!-- Counter area start here -->
        <section class="counter-area pt-150 pb-150">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <img src="../../taafe/assets/images/bg/Group 18.jpg" alt="icon" style="width: 100%;">
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Mission area start here -->
                <main class="d-flex justify-content-center align-items-center">
                    <section id="project" class="project-area pt-10 pb-120">
                        <div class="container">
                            <div class="section-header mb-60 text-center">
                                <h2 data-wow-delay="200ms" data-wow-duration="1500ms">مجالات التبرع في المنصة</h2>
                            </div>
                            <div class="row">
                                <!-- الصف 1 -->
                                <div class="col-md-8 mb-4" data-wow-delay="00ms" data-wow-duration="1500ms">
                                    <div style="height: 150px; border-radius: 30px; overflow: hidden; border: 1px solid #ddd;">
                                        <div class="image" style="height: 100%;">
                                            <img src="../../taafe/assets/images/project/Frame 8.jpg" alt="image" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <div class="project__content">
                                            <div class="con">
                                                <h4 class="text-white" style="font-size: 20px;">Volunteer</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                
                                <!-- الصف 1 -->
                                <div class="col-md-4 mb-4" data-wow-delay="200ms" data-wow-duration="1500ms">
                                    <div style="height: 150px; border-radius: 30px; overflow: hidden; border: 1px solid #ddd;">
                                        <div class="image" style="height: 100%;">
                                            <img src="../../taafe/assets/images/project/Frame 9.jpg" alt="image" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <div class="project__content">
                                            <div class="con">
                                                <h4><a href="project-single.html" class="text-white">Leslie Alexander</a></h4>
                                                <span class="text-white">Volunteer</span>
                                            </div>
                                            <a href="project-single.html" class="next-btn"><i class="fa-regular fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                
                                <!-- الصف 1 -->
                                <div class="col-md-4 mb-4" data-wow-delay="400ms" data-wow-duration="1500ms">
                                    <div style="height: 150px; border-radius: 30px; overflow: hidden; border: 1px solid #ddd;">
                                        <div class="image" style="height: 100%;">
                                            <img src="../../taafe/assets/images/project/Frame 10.jpg" alt="image" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <div class="project__content">
                                            <div class="con">
                                                <h4><a href="project-single.html" class="text-white">Leslie Alexander</a></h4>
                                                <span class="text-white">Volunteer</span>
                                            </div>
                                            <a href="project-single.html" class="next-btn"><i class="fa-regular fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                
                                <!-- الصف 2 -->
                                <div class="col-md-8 mb-4" data-wow-delay="600ms" data-wow-duration="1500ms">
                                    <div style="height: 150px; border-radius: 30px; overflow: hidden; border: 1px solid #ddd;">
                                        <div class="image" style="height: 100%;">
                                            <img src="../../taafe/assets/images/project/Frame 11.jpg" alt="image" style="width: 100%; height: 100%; object-fit: cover;">
        
        </div>
                                        <div class="project__content">
                                            <div class="con">
                                                <h4><a href="project-single.html" class="text-white">Leslie Alexander</a></h4>
                                                <span class="text-white">Volunteer</span>
                                            </div>
                                            <a href="project-single.html" class="next-btn"><i class="fa-regular fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                
                                <!-- الصف 2 -->
                                <div class="col-md-8 mb-4" data-wow-delay="800ms" data-wow-duration="1500ms">
                                    <div style="height: 150px; border-radius: 30px; overflow: hidden; border: 1px solid #ddd;">
                                        <div class="image" style="height: 100%;">
                                            <img src="../../taafe/assets/images/project/Frame 14.jpg" alt="image" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <div class="project__content">
                                            <div class="con">
                                                <h4><a href="project-single.html" class="text-white">Leslie Alexander</a></h4>
                                                <span class="text-white">Volunteer</span>
                                            </div>
                                            <a href="project-single.html" class="next-btn"><i class="fa-regular fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                
                                <!-- الصف 2 -->
                                <div class="col-md-4 mb-4" data-wow-delay="1000ms" data-wow-duration="1500ms">
                                    <div style="height: 150px; border-radius: 30px; overflow: hidden; border: 1px solid #ddd;">
                                        <div class="image" style="height: 100%;">
                                            <img src="../../taafe/assets/images/project/Frame 15.jpg" alt="image" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <div class="project__content">
                                            <div class="con">
                                                <h4><a href="project-single.html" class="text-white">Leslie Alexander</a></h4>
                                                <span class="text-white">Volunteer</span>
                                            </div>
                                            <a href="project-single.html" class="next-btn"><i class="fa-regular fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </main>
                
                <!-- Mission area end here -->



    </main>


    <section style="margin-bottom: 50px;">
        <div class="mt-5 text-center">
            <h4 class="footer-title mb-5 fs-1" style="color: #55569B;">بالتعاون مع </h4>
            <div class="row align-items-center justify-content-center">
                <div class="col-12 col-md-auto">
                    <div class="footer-image-container">
                        <img src="../../taafe/assets/images/hayatlogo.png" alt="image" style="max-width: 194px; max-height: 185px;">
                    </div>
                </div>
            </div>
        </div>
    </section>
    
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

    @if(session('success'))
    <script>
        $(document).ready(function() {
            // Show alert after a delay (e.g., 3 seconds)
            setTimeout(function(){
                alert("شكراً لك! نسأل الله أن يشفيكم ويمنحكم القوة والصبر خلال هذه التجربة الصعبة، وأن يعافيكم ويعيد لكم الصحة والعافية..");
            }, 3000); // Adjust the delay in milliseconds
        });
    </script>
@endif

</body>

</html>