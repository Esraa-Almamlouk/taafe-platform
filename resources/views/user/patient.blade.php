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
    <!-- Include Bootstrap's JavaScript library -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-pzjw8t+ua/c/6p2xez7LwnveDt7Xjmd3j8LW/7Un8uS/rraxbWRQt4D1dQyJq5tg" crossorigin="anonymous"></script>


    <style>
        main {
            background: transparent url("../../taafe/assets/images/pattern.svg") left top 0px no-repeat;
            height: 100%;
            width: 100%;;
        }
        select{
            flex:0 0 auto;
            width:100px;
        }
        .form-label {
        margin-bottom: 0.5rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #566a7f;
        }
        .form-label-lg {
        font-size: 1rem;
        }

        .form-label-sm {
        font-size: 0.75rem;
        }
        .form-control {
        display: block;
        width: 100%;
        padding: 0.4375rem 0.875rem;
        font-size: 0.9375rem;
        font-weight: 400;
        line-height: 1.53;
        color: #697a8d;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #d9dee3;
        -webkit-appearance: none;
            -moz-appearance: none;
                appearance: none;
        border-radius: 0.375rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        @media (prefers-reduced-motion: reduce) {
        .form-control {
            transition: none;
        }
        }
        .form-control[type=file] {
        overflow: hidden;
        }
        .form-control[type=file]:not(:disabled):not([readonly]) {
        cursor: pointer;
        }
        .form-control:focus {
        color: #697a8d;
        background-color: #fff;
        border-color: rgba(249, 249, 255, 0.54);
        outline: 0;
        box-shadow: 0 0 0.25rem 0.05rem rgba(105, 108, 255, 0.1);
        }

        .card-body{
            border-radius: 8px;
        background-color: #fff;
        border-color: rgba(249, 249, 255, 0.54);
        outline: 0;
        box-shadow: 0 0 0.25rem 0.05rem rgba(105, 108, 255, 0.1);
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


    <!-- Sidebar area start here -->
    <div id="targetElement" class="sidebar-area sidebar__hide">
        <div class="sidebar__overlay"></div>
        <a href="index.html" class="logo mb-40">
            <img src="../../taafe/assets/images/logo/logo.svg" alt="logo">
        </a>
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
        
        <div class="col-xl-12">
            <div class="cause__item cause-area pt-50 pb-50">
                    <div class="container">
                        <form method="POST" action="{{ route('requests.store') }}" >
                            @csrf
                        <div class="section-header-header mb-60 mt-30"> 
                            <h6 data-wow-delay="200ms" data-wow-duration="1500ms" style="font-size: 30px; color:#55569B">يرجى تعبئة البيانات التالية:</h6>
                        </div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10"> <!-- عرض الكارد -->
                    <div class="card mb-4">
                        <div class="card-body">
                                <h6 class="mb-4" >معلومات شخصية:</h6>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="first_name"><h6 class="form-label">الاسم الأول :</h6></label>
                                        <input type="text" id="first_name" name="first_name" class="form-control"  required>
                                        @error('first_name')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="last_name" ><h6 class="form-label">الاسم الأخير :</h6></label>
                                        <input type="text" id="last_name" name="last_name" class="form-control"  required>
                                        @error('last_name')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <label for="id_number"><h6 class="form-label">الرقم الوطني :</h6></label>
                                        <input type="text" id="id_number" name="id_number" class="form-control"  required>
                                        @error('id_number')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="birthdate"><h6 class="form-label">تاريخ الميلاد :</h6></label>
                                        <input type="date" id="birthdate" name="birthdate" class="form-control" required>
                                        @error('id_number')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="marital_status"><h6 class="form-label">الحالة الإجتماعية :</h6></label>
                                        <br>
                                        <select name="marital_status" id="marital_status">
                                            <option value="">اختيار</option>
                                            <option value="أعزب / عزباء">أعزب / عزباء</option>
                                            <option value="متزوجـ/ـة">متزوجـ/ـة</option>
                                            <option value="مطلقـ/ـة">مطلقـ/ـة</option>
                                            <option value="أرملـ/ـة">أرملـ/ـة</option>
                                        </select>
                                        @error('marital_status')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                    </div> 
                                </div>
                                <div class="row mb-3">
                                    
                                    <div class="col-md-6">
                                        <label for="gender"><h6 class="form-label">الجنس :</h6></label>
                                        <br>
                                        <select name="gender" id="gender">
                                            <option value="">اختيار</option>
                                            <option value="ذكر">ذكر</option>
                                            <option value="أنثى">أنثى</option>
                                        </select>
                                        @error('gender')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    
                                    <div class="col-md-6">
                                        <label for="employment_status"><h6 class="form-label">الحالة الوظيفية :</h6></label>
                                        <br>
                                        <select name="employment_status" id="employment_status">
                                            <option value="">اختيار</option>
                                            <option value="موظف">موظفـ/ـة</option>
                                            <option value="غير موظف">غير موظفـ/ـة</option>
                                        </select>
                                        @error('employment_status')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="mb-4" >معلومات التواصل:</h6>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="primary_phone"><h6 class="form-label">رقم الهاتف الأساسي :</h6></label>
                                    <input type="tel" id="primary_phone" name="primary_phone" class="form-control" pattern="(091|092|094|095)[0-9]{7}"  required>
                                    @error('primary_phone')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="secondary_phone"><h6 class="form-label">رقم الهاتف الإحتياطي :</h6></label>
                                    <input type="tel" id="secondary_phone" name="secondary_phone" class="form-control" pattern="[(091|092|094|095)[0-9]{7}"  required>
                                    @error('secondary_phone')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="mb-3 col-md-6">
                                    <label for="city"><h6 class="form-label">المدينة :</h6></label>
                                    <br>
                                    <select id="city" name="city">
                                        <option value="">اختيار</option>
                                        <option value="طرابلس">طرابلس</option>
                                        <option value="الخمس">الخمس</option>
                                        <option value="مصراتة">مصراتة</option>
                                        <option value="بنغازي">بنغازي</option>
                                        <option value="طبرق">طبرق</option>
                                        <option value="سبها">سبها</option>
                                    </select>
                                    @error('city')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="mb-4" >التاريخ الطبي:</h6>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="cancer_type"><h6 class="form-label">نوع السرطان :</h6></label>
                                    <input type="text" id="cancer_type" name="cancer_type" class="form-control"  required>
                                    @error('cancer_type')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label for="cancer_stage"><h6 class="form-label">مرحلة السرطان :</h6></label>
                                    <br>
                                    <select id="cancer_stage" name="cancer_stage" required>
                                        <option value="">اختيار</option>
                                        <option value="المرحلة الاولى">المرحلة الاولى</option>
                                        <option value="المرحلة الثانية">المرحلة الثانية</option>
                                        <option value="المرحلة الثالثة">المرحلة الثالثة</option>
                                        <option value="المرحلة الرابعة">المرحلة الرابعة</option>
                                    </select>
                                    @error('cancer_stage')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                </div>

                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="diagnosis_date"><h6 class="form-label">تاريخ التشخيص :</h6></label>
                                    <input type="date" id="diagnosis_date" name="diagnosis_date" class="form-control"  required>
                                    @error('diagnosis_date')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label for="treatment_plan"><h6 class="form-label">العلاج الحالي :</h6></label>
                                    <br>
                                    <select id="treatment_plan" name="treatment_plan" required>
                                        <option value="">اختيار</option>
                                        <option value="العلاج الكيماوي">العلاج الكيماوي</option>
                                        <option value="العلاج الاشعاعي">العلاج الاشعاعي</option>
                                        <option value="عملية جراحية">عملية جراحية</option>
                                        <option value="أخرى">أخرى</option>
                                    </select>
                                    @error('treatment_plan')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="mb-3 col-md-6">
                                    <label for="request_type" ><h6 class="form-label">نوع المساعدة :</h6></label>
                                    <br>
                                    <select id="request_type" name="request_type" required >
                                        <option value="">اختيار</option>
                                        <option value="مساعدة مالية">مساعدة مالية</option>
                                        <option value="أدوية">أدوية</option>
                                        <option value="أدوات طبية">أدوات طبية</option>
                                        <option value="أخرى">أخرى</option>
                                    </select>
                                    @error('request_type')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="mb-4" >تقارير طبية:</h6>
                            <input type="file" id="medical_reports" name="medical_reports" class="form-control"  accept=".pdf,.doc,.docx" multiple>
                            @error('medical_reports')
                                        <p style="color: red">{{ $message }}</p>
                                        @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10" style="text-align: left">

                    <div class="btn-two d-lg-inline-block ">
                        <button type="submit" class="btn-inner">
                            <span class="btn-text">
                                إرسال 
                            </span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
                        </form>
                    </div>
                </div>
            </div>
            @if (session()->has('success'))
            <script>
                $(document).ready(function() {
            // Show alert after a delay (e.g., 3 seconds)
            setTimeout(function(){
                alert("Form submitted successfully!");
            }, 3000); // Adjust the delay in milliseconds
        });
            </script>
                
            @endif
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