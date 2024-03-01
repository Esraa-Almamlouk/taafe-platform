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
    <main>
        
      <!-- register area start here -->
      <div style="display: flex; justify-content: center;" class="container mb-60">
                
        <div style="display: flex; justify-content: center;" class="col-sm-12 col-md-8 col-lg-6 col-xl-5 col-12">
            <div class="card shadow p-sm-5 p-xl-1">
                      <div class="card-body">
                        <h2 class="mb-4 text-center" style="font-size: 20px;">تسجيل حساب جديد </h2>
                        
                        <form class="form" method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="row">
                                <div class="mb-3 col-md-12 form-field">
                                    <label for="user_name" class="form-label "><h6>اسم المستخدم : </h6></label>
                                    <input type="text" id="user_name" name="user_name" class="form-control mt-1" :value="old('user_name')" autofocus required />
                                    <small style="font-size: 12px; color: red;" ></small>
                                </div>

                                <div class="mb-3 col-md-12 form-field">
                                    <div class="col-md-12">
                                        <label for="email" class="form-label"><h6>البريد الالكتروني : </h6></label>
                                        <input type="email" id="email" name="email" class="form-control mt-1" :value="old('email')" required>
                                        <small style="font-size: 12px; color: red;" ></small>
                                    </div>
                                </div>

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

                            <div class="mb-3 col-md-12 form-field">
                                <label class="form-label" for="password_confirmation"><h6> تأكيد كلمة المرور :</h6></label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control mt-1" required>
                                    <small style="font-size: 12px; color: red;" ></small>
                                </div>
                            </div>
                            <div class="text-center form-field mt-3">
                                <div class="btn-two d-lg-inline-block ">
                                    <button type="submit" class="btn-inner">
                                        <span class="btn-text">
                                            التسجيل 
                                        </span>
                                    </button>
                                </div>
                                    <div class="text-primary-green pb-2 pt-2 register-link">هل لديك حساب؟ <a href="{{route('login')}}" class="fw-bold" style="color: #68699d">تسجيل الدخول</a></div>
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
    <!-- Back to top area end here -->

    <script>

        const usernameEl = document.querySelector('#username');
        const emailEl = document.querySelector('#email');
        const phone_numberEl = document.querySelector('#phone_number');
        const passwordEl = document.querySelector('#password');
        const confirmPasswordEl = document.querySelector('#confirm-password');
        
        const form = document.querySelector('#signup');
        
        
        const checkUsername = () => {
        
            let valid = false;
        
            const min = 3,
                max = 25;
        
            const username = usernameEl.value.trim();
        
            if (!isRequired(username)) {
                showError(usernameEl, 'Username cannot be blank.');
            } else if (!isBetween(username.length, min, max)) {
                showError(usernameEl, `Username must be between ${min} and ${max} characters.`)
            } else {
                showSuccess(usernameEl);
                valid = true;
            }
            return valid;
        };
        
        
        const checkEmail = () => {
            let valid = false;
            const email = emailEl.value.trim();
            if (!isRequired(email)) {
                showError(emailEl, 'Email cannot be blank.');
            } else if (!isEmailValid(email)) {
                showError(emailEl, 'Email is not valid.')
            } else {
                showSuccess(emailEl);
                valid = true;
            }
            return valid;
        };


         
        const checkPhone_number = () => {
            let valid = false;
            const phone_number = phone_numberEl.value.trim();
            if (!isRequired(phone_number)) {
                showError(phone_numberEl, 'Phone_number Number cannot be blank.');
            } else if (!isPhone_numberValid(phone_number)) {
                showError(phone_numberEl, 'Phone_number Number is not valid.')
            } else {
                showSuccess(phone_numberEl);
                valid = true;
            }
            return valid;
        };


        
        const checkPassword = () => {
            let valid = false;
        
        
            const password = passwordEl.value.trim();
        
            if (!isRequired(password)) {
                showError(passwordEl, 'Password cannot be blank.');
            } else if (!isPasswordSecure(password)) {
                showError(passwordEl, 'Password must has at least 8 characters');
            } else {
                showSuccess(passwordEl);
                valid = true;
            }
        
            return valid;
        };
        
        const checkConfirmPassword = () => {
            let valid = false;
            // check confirm password
            const confirmPassword = confirmPasswordEl.value.trim();
            const password = passwordEl.value.trim();
        
            if (!isRequired(confirmPassword)) {
                showError(confirmPasswordEl, 'Please enter the password again');
            } else if (password !== confirmPassword) {
                showError(confirmPasswordEl, 'The password does not match');
            } else {
                showSuccess(confirmPasswordEl);
                valid = true;
            }
        
            return valid;
        };
        
        const isEmailValid = (email) => {
            const re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            return re.test(email);
        };

        const isPhone_numberValid = (phone_number) => {
            const re = /^(|0)?(9[1-6]|\d{2,3})\d{6,7}$/;
            return re.test(phone_number);
        };
        
        const isPasswordSecure = (password) => {
            const re = new RegExp("(?=.{8,})");
            return re.test(password);
        };
        
        const isRequired = value => value === '' ? false : true;
        const isBetween = (length, min, max) => length < min || length > max ? false : true;
        
        
        const showError = (input, message) => {
            // get the form-field element
            const formField = input.parentElement;
            // add the error class
            formField.classList.remove('success');
            formField.classList.add('error');
        
            // show the error message
            const error = formField.querySelector('small');
            error.textContent = message;
        };
        
        const showSuccess = (input) => {
            // get the form-field element
            const formField = input.parentElement;
        
            // remove the error class
            formField.classList.remove('error');
            formField.classList.add('success');
        
            // hide the error message
            const error = formField.querySelector('small');
            error.textContent = '';
        }
        
        
        form.addEventListener('submit', function (e) {
            // prevent the form from submitting
            e.preventDefault();
        
            // validate fields
            let isUsernameValid = checkUsername(),
                isEmailValid = checkEmail(),
                isPasswordValid = checkPassword(),
                isConfirmPasswordValid = checkConfirmPassword(),
                isPhone_numberValid = checkPhone_number();
        
            let isFormValid = isUsernameValid &&
                isEmailValid &&
                isPasswordValid &&
                isPhone_numberValid &&
                isConfirmPasswordValid;
        
            // submit to the server if the form is valid
            if (isFormValid) {
        
            }
        });
        
        
        const debounce = (fn, delay = 500) => {
            let timeoutId;
            return (...args) => {
                // cancel the previous timer
                if (timeoutId) {
                    clearTimeout(timeoutId);
                }
                // setup a new timer
                timeoutId = setTimeout(() => {
                    fn.apply(null, args)
                }, delay);
            };
        };
        
        form.addEventListener('input', debounce(function (e) {
            switch (e.target.id) 
            {
                case 'username':
                    checkUsername();
                    break;
                
                case 'phone_number':
                    checkPhone_number();
                    break;
                case 'password':
                    checkPassword();
                    break;
                case 'confirm-password':
                    checkConfirmPassword();
                    break;
            }
        }));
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