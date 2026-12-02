<!DOCTYPE html>

<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="rtl"
  data-theme="theme-default"
  data-assets-path="../../../template/assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Dashboard</title>
    <link rel="shortcut icon" href="../../taafe/assets/images/favicon.png" type="image/x-icon">

    <meta name="content" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../../template/assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="../../../template/assets/vendor/fonts/boxicons.css" />

    <!-- RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.rtl.min.css" integrity="sha384-gXt9imSW0VcJVHezoNQsP+TNrjYXoGcrqBZJpry9zJt8PCQjobwmhMGaDHTASo9N" crossorigin="anonymous">

    <!-- Core CSS -->
    <link rel="stylesheet" href="../../../template/assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../../../template/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../../../template/assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../../../template/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <link rel="stylesheet" href="../../../template/assets/vendor/libs/apex-charts/apex-charts.css" />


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
              <img src="../../../taafe/assets/images/Taafelogo.svg" alt="logo" width="200px" height="50px" >
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>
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
            <li class="menu-item">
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
            <li class="menu-item ">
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
            <li class="menu-item ">
              <a href="{{ route('admin.posts.create') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Basic">تسجيل منشور</div>
              </a>
            <li class="menu-item active">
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
              <div class="avatar"><img src="../../../../template/assets/img/avatars/admin.jpg" alt class="w-px-40 h-auto rounded-circle" />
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
              <h4 class="fw-bold py-3 mb-4" style="margin-right: 10px"><span class="text-muted fw-light"> سجل المنشورات / </span> تعديل بيانات المنشور </h4>

              <div class="row">
                <!-- Basic -->
                <div class="col-md-12 mb-4">
                  <div class="card mb-4">

                    <div class="card-body">
                      <form id="formAccountSettings" method="POST" action="{{ route('admin.posts.update', $post->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                          <div class="mb-3 col-md-6">
                            <label class="form-label" for="category">تصنيف المنشور</label>
                            <select id="category" name="category" class="select2 form-select">
                              <option value="قصص ملهمة" @if ($post->category == 'قصص ملهمة') selected @endif>قصص ملهمة</option>
                              <option value="أخبار" @if ($post->category == 'أخبار') selected @endif>أخبار</option>
                              <option value="نشاطات" @if ($post->category == 'نشاطات') selected @endif>نشاطات</option>
                            </select>
                            @error('category')
                                <p style="color: red">{{ $message }}</p>
                            @enderror
                        </div>

                          <div class="mb-3 col-md-6">
                            <label for="title" class="form-label">عنوان المنشور</label>
                            <input class="form-control" type="text" id="title" name="title" value="{{ $post->title }}"/>
                          </div>
                          @error('title')
                          <p style="color: red">{{ $message }}</p>
                          @enderror

                          <div class="mb-3 col-md-12">
                            <label for="content" class="form-label">محتوى المنشور</label>
                            <textarea class="form-control" type="text" id="content" name="content" >{{ $post->content }}</textarea>
                          </div>
                          @error('content')
                          <p style="color: red">{{ $message }}</p>
                          @enderror

                          <div class="mb-3 col-md-6">
                            <label for="image" class="form-label">صورة</label>
                            <input type="file" class="form-control" id="image" name="image" value="{{ $post->image }}"/>
                        </div>
                        @error('image')
                          <p style="color: red">{{ $message }}</p>
                          @enderror

                          
                          <div class="mb-3 col-md-6">
                            <label class="form-label" for="status">حالة المنشور</label>
                            <select id="status" name="status" class="select2 form-select">
                              <option value="pending" @if ($post->status == 'pending') selected @endif>pending</option>
                              <option value="published" @if ($post->status == 'published') selected @endif>published</option>
                            </select>
                            @error('status')
                                <p style="color: red">{{ $message }}</p>
                            @enderror
                        </div>

                        

                        <div class="mt-2">
                          <button type="submit" class="btn btn-primary me-2">حفظ</button>
                          <button type="reset" class="btn btn-outline-secondary">الغاء</button>
                        </div>

                        </div>
                      </div>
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
    <script src="../../../template/assets/js/pages-account-settings-account.js"></script>

    <!-- Page JS -->

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
