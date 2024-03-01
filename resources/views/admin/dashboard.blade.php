<!DOCTYPE html>

<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="rtl"
  data-theme="theme-default"
  data-assets-path="../template/assets/"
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

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" />



    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="../template/assets/vendor/fonts/boxicons.css" />

    <!-- RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.rtl.min.css" integrity="sha384-gXt9imSW0VcJVHezoNQsP+TNrjYXoGcrqBZJpry9zJt8PCQjobwmhMGaDHTASo9N" crossorigin="anonymous">

    <!-- Core CSS -->
    <link rel="stylesheet" href="../template/assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../template/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../template/assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../template/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <link rel="stylesheet" href="../template/assets/vendor/libs/apex-charts/apex-charts.css" />
    <style>
      .legend-list {
    list-style-type: none;
    padding: 0;
    margin-top: 10px;
}

.legend-list li {
    display: flex;
    align-items: center;
    margin-bottom: 5px;
    margin-left: 15px;
    margin-right: 15px;

}

.legend-box {
    display: inline-block;
    width: 15px;
    height: 15px;
    margin-left: 10px;
    border: 1px solid #ccc;
    border-radius: 3px;
}

/* Add more styling as needed */

    </style>


    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../template/assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../template/assets/js/config.js"></script>
    
    <!-- MDBootstrap Charts JS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/mdbootstrap/js/modules/chart.min.js"></script>
    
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
          <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <li class="menu-item active">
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
                  <a>Admin</a
                  >
                </li>

                <!-- User -->
                <div class="avatar"><img src="../template/assets/img/avatars/admin.jpg" alt class="w-px-40 h-auto rounded-circle" />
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
              <div class="row">

                <div class="col-lg-12 col-md-8 order-1">
                  <div class="row">

                    <div class="col-lg-3 col-md-4 col-6 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="d-flex align-items-center">
                            
                            <div style="position: absolute;  top: 30px;">
                              <img style="width: 50px; height: 50px;" src=".../../taafe/assets/images/icon/3 1.png" alt="chart success" class="rounded"/>
                            </div>
                            <div style="margin-right: 65px">
                              <div class="fw-semibold mb-1">اجمالي الايرادات</div>
                              <h3 class="card-title mb-2">2500</h3>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-6 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="d-flex align-items-center">
                            <div>
                            <div style="position: absolute; top: 30px;">
                              <img style="width: 50px; height: 50px;" src="../../taafe/assets/images/icon/4 1.png" alt="chart success"/>
                            </div>
                            <div style="margin-right: 65px">
                              <div class="fw-semibold mb-1" >اجمالي المساهمات</div>
                              <h3 class="card-title mb-2">10000</h3>
                            </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="d-flex align-items-center">
                            <div style="position: absolute;  top: 25px;">
                              <img style="width: 50px; height: 50px;" src="../../taafe/assets/images/icon/1 7.png" alt="chart success" class="rounded"/>
                            </div>
                            <div style="margin-right: 65px">
                              <div class="fw-semibold mb-1">الفرص المكتملة</div>
                              <h3 class="card-title mb-2">300</h3>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="d-flex align-items-center">
                            <div style="margin-right: 65px">
                              <div class="fw-semibold mb-1">عدد المستفيدين</div>
                              <h3 class="card-title mb-2">200</h3>
                            </div>
                            <div style="position: absolute;  top: 25px;">
                              <img style="width: 50px; height: 50px;" src="../../taafe/assets/images/icon/2 1.png" alt="chart success" class="rounded"/>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                  </div>
                </div> 

                
                <!-- latest requests -->
                
                <div class=" col-lg-9 order-1 order-md-3 order-lg-2 mb-4">
                  <div class="card h-100">
                      <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0 me-2">اخر الطلبات</h5>
                      
                      </div>
                      <div class="card-body">
                      <table class="table table-striped table-hover" style="text-align: center">
                        <thead>
                          <tr>
                            <th>رقم الطلب</th>
                            <th>نوع المساعدة</th>
                            <th>الحالة</th>
                          </tr>
                        </thead>
                        <tbody >
                          <tr style="height: 50px">
                            <td style="width: 35%" ><p class="mb-0 text-muted"><a href="#" class="link">100-10</a></p></td>
                            <td style="width: 35%" ><p class="mb-0 text-muted">مساعدة مالية</p></td>
                            <td style="width: 35%" ><span class="badge bg-label-warning me-1">Pending</span></td>
                            <td>
                              <tr style="height: 50px">
                                <td style="width: 35%" ><p class="mb-0 text-muted"><a href="#" class="link">100-9</a></p></td>
                                <td style="width: 35%" ><p class="mb-0 text-muted">أدوية</p></td>
                                <td style="width: 35%" ><span class="badge bg-label-warning me-1">Pending</span></td>
                                
                                <td>
                                  <tr style="height: 50px">
                                    <td style="width: 35%" ><p class="mb-0 text-muted"><a href="#" class="link">100-8</a></p></td>
                                    <td style="width: 35%" ><p class="mb-0 text-muted">مساعدة مالية</p></td>
                                    <td style="width: 35%" ><span class="badge bg-label-warning me-1">Pending</span></td>
                                    
                                    <td>
                                      <tr style="height: 50px">
                                        <td style="width: 35%" ><p class="mb-0 text-muted"><a href="#" class="link">100-7</a></td>
                                        <td style="width: 35%" ><p class="mb-0 text-muted">أدوات طبية</p></td>
                                        <td style="width: 35%" ><span class="badge bg-label-warning me-1">Pending</span></td>
                                        
                                        <td>

                              <tr style="height: 50px">
                                <td style="width: 35%" ><p class="mb-0 text-muted"><a href="#" class="link">100-6</a></p></td>
                                <td style="width: 35%" ><p class="mb-0 text-muted">مساعدة مالية</p></td>
                                <td style="width: 35%" ><span class="badge bg-label-success me-1">Approved</span></td>
                                <td>
                        </tbody>
                      </table>
                      </div>
                    </div>
                  </div> 
                <!--/ Total Revenue --> 

                <!-- Order Statistics -->
                <div class="col-md-6 col-lg-3 order-2 mb-4">
                  <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between pb-0">
                      <div class="card-title mb-0">
                        <h5 class="m-0 me-2">تقرير الحالات</h5>
                      </div>
                    </div>
                    <div class="card-body">
                      <canvas  id="doughnutChart" style="width: 150px; height: 150px; margin-top: 50px"></canvas>
                      <ul class="legend-list">
                        <div class="d-flex align-items-center justify-content-between pb-0">
                        <li style="font-size: 12px"><span class="legend-box" style="background-color: #696cff;"></span>سرطان القولون</li>
                        <li style="font-size: 12px"><span class="legend-box" style="background-color: #71dd37;"></span> سرطان الدم</li>
                        </div>
                        <div class="d-flex align-items-center justify-content-between pb-0">
                        <li style="font-size: 12px"><span class="legend-box" style="background-color: #8592a3;"></span>سرطان الثدي</li>
                        <li style="font-size: 12px; padding-right:20px;"><span class="legend-box" style="background-color: #03c3ec;"></span>سرطان العظام</li>
                        </div>
                    </ul>
                    </div>
                  </div>
                </div>
                <!--/ Order Statistics -->

                <!-- Transactions -->
                <div class="col-lg-6 col-md-6 order-3 mb-4">
                  <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                      <h5 class="card-title m-0 me-2">التحويلات</h5>
                    </div>
                    <div class="card-body ">
                      <table class="table table-striped">
                        <tbody >
                          <tr style="height: 75px">
                            <td class="d-flex align-items-center">
                              <div class="flex-shrink-0 ">
                                <img style="height: 40px; width: 40px;" src="../template/assets/img/icons/unicons/sadad.png" alt="User" class="rounded" />
                              </div>
                                <p class="mt-3" style="width:350px; margin-right: 25px">سداد</p>
                                <p class="mt-3 align-items-left">775
                              <span class="text-muted">د.ل</span></p>
                            </td>
                          </tr>

                          <tr style="height: 75px">
                            <td class="d-flex align-items-center">
                              <div class="flex-shrink-0 ">
                                <img style="height: 40px; width: 40px;" src="../template/assets/img/icons/unicons/Edfa3ly.jpg" alt="User" class="rounded" />
                              </div>
                                <p class="mt-3" style="width:350px; margin-right: 25px">ادفعلي</p>
                                <p class="mt-3 align-items-left">700
                              <span class="text-muted">د.ل</span></p>
                            </td>
                          </tr>

                          <tr style="height: 75px">
                            <td class="d-flex align-items-center">
                              <div class="flex-shrink-0 ">
                                <img style="height: 40px; width: 40px;" src="../template/assets/img/icons/unicons/R.png" alt="User" class="rounded" />
                              </div>
                                <p class="mt-3" style="width:350px; margin-right: 25px">تداول</p>
                                <p class="mt-3 align-items-left">255
                              <span class="text-muted">د.ل</span></p>
                            </td>
                          </tr>

                          <tr style="height: 75px">
                            <td class="d-flex align-items-center">
                              <div class="flex-shrink-0 ">
                                <img style="height: 40px; width: 40px;" src="../template/assets/img/icons/unicons/moby.png" alt="User" class="rounded" />
                              </div>
                                <p class="mt-3" style="width:350px; margin-right: 25px">موبي كاش</p>
                                <p class="mt-3 align-items-left">135
                              <span class="text-muted">د.ل</span></p>
                            </td>
                          </tr>

                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
                <!--/ Transactions -->
                
                <!-- Expense Overview -->
                <div class="col-lg-6 col-md-6 order-4 mb-4">
                  <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                      <h5 class="card-title m-0 me-2">التقرير السنوي</h5>
                    </div>
                    <div class="card-body" style="margin-top: 35px; margin-left: 15px">
                      <div id="incomeChart"></div>
                    </div>
                  </div>
                </div>
                <!--/ Expense Overview -->

                  </div>
                </div>
              </div>
              </div>
            </div>
            <!-- / Content -->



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
    <!-- buiد.ل:js assets/vendor/js/core.js -->
    <script src="../template/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../template/assets/vendor/libs/popper/popper.js"></script>
    <script src="../template/assets/vendor/js/bootstrap.js"></script>
    <script src="../template/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../template/assets/vendor/js/menu.js"></script>
    <!-- endbuiد.ل -->

    <!-- Vendors JS -->
    <script src="../template/assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="../template/assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../template/assets/js/dashboards-analytics.js"></script>


    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script>
      // Example data (replace with your actual data)
      var data = {
        datasets: [{
          data: [30, 15, 45, 10], // Example percentages
          backgroundColor: [config.colors.primary, config.colors.secondary, config.colors.info, config.colors.success], // Example colors
        }],
        labels: ['Label 1', 'Label 2','Label 3', 'Label 4'], // Example labels
      };
    
      // Get the Doughnut Chart container
      var doughnutChartContainer = document.getElementById('doughnutChart');
    
      // Initialize the Doughnut Chart
      var doughnutChart = new Chart(doughnutChartContainer, {
        type: 'doughnut',
        data: data,
        options: {
          cutoutPercentage: 70,
          layout: {
            
        },
          legend: {
              display: false,
              position: 'bottom',
              align: 'center',
        },
      },
      });
    </script>
    
  </body>
</html>
