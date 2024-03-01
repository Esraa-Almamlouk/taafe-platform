<!DOCTYPE html>

<html 
lang="en" 
class="light-style layout-menu-fixed" 
dir="rtl" 
data-theme="theme-default" 
data-assets-path="../../../template/assets/" 
data-template="vertical-menu-template-free">

    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"/>

        <title>Dashboard</title>
        <link rel="shortcut icon" href="../../taafe/assets/images/favicon.png" type="image/x-icon">
        <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../../template/assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" />
    
    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="../../../template/assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../../../template/assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../../../template/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../../../template/assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../../../template/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../../../template/assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../../../template/assets/js/config.js"></script>
    </head>

    <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo"style="margin-top: 20px; margin-bottom:20px">
            <a href="{{ route('dashboard') }}" class="app-brand-link" >
              <img src="../../../taafe/assets/images/taafelogo.svg" alt="logo" width="200px" height="50px" >
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>
            <div class="menu-inner-shadow"></div>
            <ul class="menu-inner py-1">
                <!-- Dashboard -->
                <li class="menu-item">
                  <a href="{{ route('dashboard') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-home-circle"></i>
                    <div data-i18n="Analytics">الرئيسية</div>
                  </a>
                </li>
    
    
                <li class="menu-header small text-uppercase">
                  <span class="menu-header-text">المرضى</span>
                </li>
                <li class="menu-item">
                  <a href="{{ route('patients.create') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-user"></i>
                    <div data-i18n="Basic">تسجيل مريض</div>
                  </a>
                </li>
                <li class="menu-item active">
                  <a href="{{ route('patients.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-collection"></i>
                    <div data-i18n="Basic">سجل المرضى</div>
                  </a>
                </li>
    
                <li class="menu-item">
                  <a href="{{ route('admin.requests.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-user"></i>
                    <div data-i18n="Basic">سجل الطلبات</div>
                  </a>
                </li>
    
                <li class="menu-header small text-uppercase">
                  <span class="menu-header-text">الحالات</span>
                </li>
                <li class="menu-item">
                  <a href="{{ route('admin.fundraisers.create') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-user"></i>
                    <div data-i18n="Basic">تسجيل حالة</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('admin.fundraisers.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-collection"></i>
                    <div data-i18n="Basic">سجل الحالات</div>
                  </a>
                </li>
    
                <li class="menu-header small text-uppercase">
                  <span class="menu-header-text">المتبرعين</span>
                </li>
                <li class="menu-item">
                  <a href="{{ route('admin.users.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-user"></i>
                    <div data-i18n="Basic">سجل المتبرعين</div>
                  </a>
                </li>
                
            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">المدونة</span>
            </li>
            <li class="menu-item">
              <a href="{{ route('admin.posts.create') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Basic">تسجيل منشور</div>
              </a>
            <li class="menu-item">
              <a href="{{ route('admin.posts.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Basic">سجل المنشورات</div>
              </a>
            </li>
          
              </ul>
            </aside>
            <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
            
          <!-- Navbar -->

          <nav
          class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
          id="layout-navbar"
        >
          <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
              <i class="bx bx-menu bx-sm"></i>
            </a>
          </div>

          <div class="navbar-nav-right d-flex align-items-right" id="navbar-collapse">
            <!-- notifications -->
            <div class="nav-item navbar-nav-right">
              <div class="avatar d-flex align-items-center justify-content-center">
                  </div>
            </div>
            <!-- /notifications -->

            <ul class="navbar-nav flex-row align-items-center mr-auto">
              <!-- Place this tag where you want the button to render. -->
              <li class="nav-item lh-1 me-3">
                <a style="margin-left: 15px">Admin</a
                >
              </li>

              <!-- User -->
              <div class="avatar"><img src="../../../template/assets/img/avatars/admin.jpg" alt class="w-px-40 h-auto rounded-circle" />
                  </div>
              <!--/ User -->
            </ul>
          </div>
        </nav>

        <!-- / Navbar -->

            <!-- Content wrapper -->
            <div class="content-wrapper">
                <!-- Content -->
    
                <div class="container-xxl flex-grow-1 container-p-y">
                    <h4 class="fw-bold py-3 mb-4" style="margin-right: 10px"><span class="text-muted fw-light"> الرئيسية / </span> تسجيل مريض </h4>
    
                    <div class="row">
                    <!-- Basic -->
                        <div class="col-md-12 mb-4">
                            <div class="card mb-4">
                                <h5 class="card-header">معلومات شخصية</h5>
                    
                        <div class="card-body">
                            <form id="formAccountSettings" method="POST" action="{{ route('patients.update', $patient->id) }}" enctype="multipart/form-data">
                            @method('PUT')
                            @csrf
                            <div class="row">

                                <div class="mb-3 col-md-6">
                                <label for="first_name" class="form-label"> الاسم الاول</label>
                                <input class="form-control" type="text" id="first_name" name="first_name" value="{{ $patient->first_name }}"/>
                                @error('first_name')
                                  <p style="color: red">{{ $message }}</p>
                                @enderror
                                </div>
    
                                <div class="mb-3 col-md-6">
                                <label class="form-label" for="last_name">الاسم الاخير</label>
                                <div class="input-group input-group-merge">
                                <input type="text" id="last_name" name="last_name" class="form-control" value="{{ $patient->last_name }}"/>
                                </div>
                                @error('last_name')
                                  <p style="color: red">{{ $message }}</p>
                                  @enderror
                                </div>
    
                                <div class="mb-3 col-md-12">
                                    <label for="id_number" class="form-label">الرقم الوطني</label>
                                    <input class="form-control" type="text" id="id_number" name="id_number" value="{{ $patient->id_number }}"/>
                                    @error('id_number')
                                      <p style="color: red">{{ $message }}</p>
                                    @enderror
                                    </div>
    
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="birthdate">تاريح الميلاد</label>
                                <div class="input-group input-group-merge">
                                    <input style="text-align: right;" class="form-control" type="date" name="birthdate" id="birthdate" value="{{ $patient->birthdate }}"/>
                                </div>
                                @error('birthdate')
                                  <p style="color: red">{{ $message }}</p>
                                @enderror
                            </div>
    
                            <div class="col-md-6">
                                <small class="fw-semibold d-block">الجنس</small>
                                <div class="form-check form-check-inline mt-3">
                                    <label class="form-check-label" for="male">ذكر</label>
                                    <input class="form-check-input" type="radio" name="gender" id="male" value="ذكر" {{ old('gender', $patient->gender) == 'ذكر' ? 'checked' : '' }}/>
                                </div>
                                <div class="form-check form-check-inline mt-3">
                                    <label class="form-check-label" for="female">أنثى</label>
                                    <input class="form-check-input" type="radio" name="gender" id="female" value="أنثى" {{ old('gender', $patient->gender) == 'أنثى' ? 'checked' : '' }}>
                                </div>
                                @error('gender')
                                  <p style="color: red">{{ $message }}</p>
                                @enderror
                            </div>
    
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="marital_status">الحالة الاجتماعية</label>
                                <select id="marital_status" name="marital_status" class="select2 form-select">
                                  <option value="أعزب / عزباء" @if ( $patient->marital_status == 'أعزب / عزباء') selected @endif>أعزب / عزباء</option>
                                  <option value="متزوجـ/ـة" @if ( $patient->marital_status == 'متزوجـ/ـة') selected @endif>متزوجـ/ـة</option>
                                  <option value="مطلقـ/ـة" @if ( $patient->marital_status == 'مطلقـ/ـة') selected @endif>مطلقـ/ـة</option>
                                  <option value="أرملـ/ـة" @if ( $patient->marital_status == 'أرملـ/ـة') selected @endif>أرملـ/ـة</option>
                                </select>
                                @error('marital_status')
                                  <p style="color: red">{{ $message }}</p>
                                @enderror
                            </div>
    
                            <div class="col-md">
                                <small class="fw-semibold d-block">الحالة الوظيفية</small>
                                <div class="form-check form-check-inline mt-3">
                                    <label class="form-check-label" for="employed">موظفـ/ـة</label>
                                    <input class="form-check-input" type="radio" name="employment_status" id="employed" value="موظف" {{ old('gender', $patient->employment_status) == 'موظف' ? 'checked' : '' }}>
                                </div> 
                                <div class="form-check form-check-inline mt-3">
                                    <label class="form-check-label" for="unemployed">غير موظفـ/ـة</label>
                                    <input class="form-check-input" type="radio" name="employment_status" id="unemployed" value="غير موظف" {{ old('gender', $patient->employment_status) == 'غير موظف' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <br>
    
                            <h5 class="card-header">معلومات التواصل</h5>
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="primary_phone"> رقم الهاتف الاساسي</label>
                                <div class="input-group input-group-merge">
                                    <input style="text-align: left; padding-left: 15px" type="text" id="primary_phone" name="primary_phone" class="form-control" value="{{ $patient->primary_phone }}"/>
                                    <span style="background-color: #e7e7ff" class="input-group-text">LY (+218)</span>
                                </div>
                            </div>
    
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="secondary_phone"> رقم الهاتف الاحتياطي</label>
                                <div class="input-group input-group-merge">
                                    <input style="text-align: left; padding-left: 15px" type="text" id="secondary_phone" name="secondary_phone" class="form-control" value="{{ $patient->secondary_phone }}"/>
                                    <span style="background-color: #e7e7ff" class="input-group-text">LY (+218)</span>
                                </div>
                            </div>
    
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="city">المدينة</label>
                                <select id="city" name="city" class="select2 form-select">
                                <option value="طرابلس" @if ( $patient->city == 'طرابلس') selected @endif>طرابلس</option>
                                <option value="الخمس" @if ( $patient->city == 'الخمس') selected @endif>الخمس</option>
                                <option value="مصراتة" @if ( $patient->city == 'مصراتة') selected @endif>مصراتة</option>
                                <option value="بنغازي" @if ( $patient->city == 'بنغازي') selected @endif>بنغازي</option>
                                <option value="طبرق" @if ( $patient->city == 'طبرق') selected @endif>طبرق</option>
                                <option value="سبها" @if ( $patient->city == 'سبها') selected @endif>سبها</option>
                                </select>
                            </div>
    
                            <h5 class="card-header">التاريخ الطبي</h5>
    
                            <div class="mb-3 col-md-6">
                                <label for="cancer_type" class="form-label">نوع السرطان</label>
                                <input type="text" class="form-control" na id="cancer_type" name="cancer_type" value="{{ $patient->cancer_type }}" required/>
                            </div>
    
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="cancer_stage">مرحلة السرطان</label>
                                <select id="cancer_stage" name="cancer_stage" class="select2 form-select">
                                    <option value="المرحلة الاولى" @if ( $patient->cancer_stage == 'المرحلة الاولى') selected @endif>المرحلة الاولى</option>
                                    <option value="المرحلة الثانية" @if ( $patient->cancer_stage == 'المرحلة الثانية') selected @endif>المرحلة الثانية</option>
                                    <option value="المرحلة الثالثة" @if ( $patient->cancer_stage == 'المرحلة الثالثة') selected @endif>المرحلة الثالثة</option>
                                    <option value="المرحلة الرابعة" @if ( $patient->cancer_stage == 'المرحلة الرابعة') selected @endif>المرحلة الرابعة</option>
                                </select>
                            </div>
    
    
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="diagnosis_date">تاريح التشخيص</label>
                                <div class="input-group input-group-merge">
                                    <input style="text-align: right;" class="form-control" type="date" name="diagnosis_date" id="diagnosis_date" value="{{ $patient->diagnosis_date }}" required />
                                </div>
                            </div>
    
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="treatment_plan">العلاج الحالي</label>
                                <select id="treatment_plan" name="treatment_plan" class="select2 form-select">
                                    <option value="العلاج الكيماوي" @if ( $patient->treatment_plan == 'العلاج الكيماوي') selected @endif>العلاج الكيماوي</option>
                                    <option value="العلاج الاشعاعي" @if ( $patient->treatment_plan == 'العلاج الاشعاعي') selected @endif>العلاج الاشعاعي</option>
                                    <option value="عملية جراحية" @if ( $patient->treatment_plan == 'عملية جراحية') selected @endif>عملية جراحية</option>
                                    <option value="أخرى" @if ( $patient->treatment_plan == 'أخرى') selected @endif>اخرى</option>
                                </select>
                            </div>
    
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="request_type">نوع المساعدة</label>
                                <select id="request_type" name="request_type" class="select2 form-select">
                                    <option value="مساعدة مالية" @if ( $patient->request_type == 'مساعدة مالية') selected @endif>مساعدة مالية</option>
                                    <option value="أدوية" @if ( $patient->request_type == 'أدوية') selected @endif>ادوية</option>
                                    <option value="أدوات طبية" @if ( $patient->request_type == 'أدوات طبية') selected @endif>ادوات طبية</option>
                                    <option value="أخرى" @if ( $patient->request_type == 'أخرى') selected @endif>اخرى</option>
                                </select>
                            </div>
    
                            <div class="mb-3 col-md-6">
                                <label for="medical_reports" class="form-label">تقاير طبية</label>
                                <input type="file" class="form-control" id="medical_reports" name="medical_reports" value="{{ $patient->medical_reports }}"/>
                            </div>
    
                            <div class="mt-2">
                              <input type="submit" class="btn btn-primary me-2" value="حفظ">
                                <button type="reset" class="btn btn-outline-secondary">الغاء</button>
                            </div>
                        </form>
                    </div>
                </div>
    
                    <!-- /Basic -->

                <!-- Text Alignment -->
                
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
        </div>
            <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="../../../template/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../../../template/assets/vendor/libs/popper/popper.js"></script>
    <script src="../../../template/assets/vendor/js/bootstrap.js"></script>
    <script src="../../../template/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../../../template/assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="../../../template/assets/js/main.js"></script>

    <!-- Page JS -->

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    </body>
</html>
