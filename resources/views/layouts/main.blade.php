<!doctype html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>ESS | PT Rezeki Utami Sejahtera</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon and Apple Touch Icon -->
    <link href="{{ asset('img/rusera-logo-main-half.png') }}" rel="icon">
    <link href="{{ asset('img/rusera-logo-main-half.png') }}" rel="apple-touch-icon">

    <script src="{{ asset('js/chartjs.js') }}"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('assets/css/normalize.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pe-icon-7-stroke.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/flag-icon.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/cs-skin-elastic.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/lib/chosen/chosen.min.css') }}">
    {{-- Xlsx --}}
    <script src="{{ asset('assets/js/xlsx.full.min.js') }}"></script>
    {{-- HTML to CANVAS --}}
    <script src="{{ asset('assets/js/html2canvas.min.js') }}"></script>

    <!-- Fonts -->
    <link href='{{ asset('assets/css/googlefont.css') }}' rel='stylesheet' type='text/css'>

    <!-- DataTables CSS -->
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

    <!-- jQuery -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>

    <!-- DataTables JS -->
    <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

    <!-- Page Level Custom Scripts -->
    <script src="{{ asset('js/demo/datatables-demo.js') }}"></script>

    <!-- Popper.js -->
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>

    <!-- Bootstrap -->
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>

    <!-- SweetAlert -->
    <script src="{{ asset('assets/js/sweetalert.min.js') }}"></script>

    <!-- Summernote CSS and JS -->
    <link href="{{ asset('assets/css/summernote-lite.min.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/js/summernote-lite.min.js') }}"></script>

    <!-- CanvasJS -->
    <script src="{{ asset('assets/js/canvasjs.min.js') }}"></script>

    <!-- Moment.js -->
    <script src="{{ asset('js/moment.min.js') }}"></script>

    <!-- Date Range Picker CSS and JS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/daterangepicker.css') }}">
    <script src="{{ asset('assets/js/daterangepicker.min.js') }}"></script>

    <!-- Plotly -->
    <script src="{{ asset('assets/js/plotly-2.35.2.min.js') }}"></script>

    <!-- TypeAhead -->
    <script src="{{ asset('assets/js/typeahead.bundle.min.js') }}"></script>

    <!-- Bootstrap DateTimePicker CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap-datetimepicker.min.css') }}" />
    <!-- Bootstrap DateTimePicker -->
    <script type="text/javascript" src="{{ asset('js/bootstrap-datetimepicker.min.js') }}"></script>
    @yield('css-js-if-exist')
</head>

<body>
    <div id="loadingIndicator" style="display: none;">
        <div class="loading-overlay">
            <div class="loading-spinner">
                <i class="fas fa-spinner fa-spin fa-3x"></i>
            </div>
        </div>
    </div>
    <!-- Left Panel -->
    <aside id="left-panel" class="left-panel">
        <div class="sidebar-footer">
            <a href="{{ route('myprofile') }}" class="sidebar-user mr-3 ml-3 mt-2 mb-2">
                <span class="sidebar-user-img mr-2">
                    <picture>
                        <img @if(Auth::user()->users_detail->profile_pic) src="{{ url('/images_storage/'.Auth::user()->users_detail->profile_pic) }}" @else src="{{ asset('img/PC-01A.png') }}" @endif alt="User name">
                    </picture>
                </span>
                <div class="sidebar-user-info" id="sidebar-info">
                    <span class="sidebar-user__title">
                        {{ explode(' ', Auth::user()->name)[0] }}
                    </span>
                    <span class="sidebar-user__subtitle font-weight-bold">{{ Auth::user()->users_detail->position->position_name }}</span>
                </div>
            </a>
        </div>
        <nav class="navbar navbar-expand-sm navbar-default">
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="menu-title">Dashboard</li>
                    <li class="@yield('active-dashboard')">
                        <a href="{{ route('dashboard') }}"><i class="menu-icon fas fa-home"></i>Home </a>
                    </li>

                    <li class="menu-title">Main Menu</li>

                    {{-- <li class="@yield('myprofile')">
                        <a href="{{ route('myprofile') }}"><i class="menu-icon fas fa-user-tie"></i>Profile </a>
                    </li> --}}

                    <li class="menu-item-has-children dropdown @yield('active-timesheet') @yield('show-timesheet')">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="menu-icon fas fa-calendar-week"></i> Time Report</a>
                        <ul class="sub-menu children dropdown-menu font-weight-normal @yield('show-timesheet')">
                            <li><i class="fas fa-calendar-alt"></i><a href="{{ route('timesheet') }}" class="@yield('timesheet-entry')">Timesheet</a></li>
                            @usr_acc(103)
                            <li><i class="far fa-clock"></i><a href="{{ route('summary') }}" class="@yield('timesheet-summary')">Monitor</a></li>
                            @endusr_acc
                            @usr_acc(104)
                            <li><i class="fa fa-tasks"></i><a href="{{ route('review.finance') }}" class="@yield('timesheet-review')">Review</a></li>
                            @endusr_acc
                        </ul>
                    </li>

                    <li class="menu-item-has-children dropdown @yield('active-leave') @yield('show-leave')">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="menu-icon fas fa-plane-departure"></i> Leave</a>
                        <ul class="sub-menu children dropdown-menu font-weight-normal @yield('show-leave')">
                            <li><i class="fas fa-calendar-alt"></i><a href="{{ route('leave.history') }}" class="@yield('leave-entry')">History</a></li>
                            @usr_acc(302)
                            <li><i class="fas fa-sliders-h"></i><a href="{{ route('leave.manage') }}" class="@yield('leave-quota')">Manage Quota</a></li>
                            @endusr_acc
                            @usr_acc(303)
                            <li><i class="fas fa-cogs"></i><a href="{{ route('leave.manage.requests') }}" class="@yield('leave-request')">Emp. Leave Requests</a></li>
                            @endusr_acc
                        </ul>
                    </li>

                    <li class="menu-item-has-children dropdown @yield('active-reimbursement') @yield('show-reimbursement')">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="menu-icon fas fa-money-bill-wave"></i> Reimbursements</a>
                        <ul class="sub-menu children dropdown-menu font-weight-normal @yield('show-reimbursement')">
                            <li><i class="fas fa-calendar-alt"></i><a href="{{ route('reimburse.history') }}" class="@yield('reimbursement-entry')">History</a></li>
                            @usr_acc(502)
                            <li><i class="fas fa-sliders-h"></i><a href="{{ route('reimburse.manage') }}" class="@yield('reimbursement-request')">Manage Request</a></li>
                            @endusr_acc
                            @usr_acc(503)
                            <li><i class="fas fa-hand-holding-usd"></i><a href="{{ route('reimburse.payment') }}" class="@yield('disbursement')">Disbursements</a></li>
                            @endusr_acc
                        </ul>
                    </li>

                    <li class="menu-item-has-children dropdown @yield('active-project') @yield('show-project')">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="menu-icon fas fa-project-diagram"></i> Project Assignment</a>
                        <ul class="sub-menu children dropdown-menu font-weight-normal @yield('show-project')">
                            <li><i class="fas fa-id-badge"></i><a href="{{ route('myproject') }}" class="@yield('myproject')">MyProjects</a></li>
                            @usr_acc(402)
                            <li><i class="fas fa-code-branch"></i><a href="{{ route('project.assigning') }}" class="@yield('assignments')">Assignments</a></li>
                            @endusr_acc
                            @usr_acc(403)
                            <li><i class="fas fa-network-wired"></i><a href="{{ route('project.list') }}" class="@yield('project-list')">Projects List</a></li>
                            @endusr_acc
                            @usr_acc(404)
                            <li><i class="fas fa-exchange-alt"></i><a href="{{ route('assignment.requested') }}" class="@yield('requested-assignment')">Requested Assignment</a></li>
                            @endusr_acc
                        </ul>
                    </li>

                    <li class="menu-item-has-children dropdown @yield('active-kpi') @yield('show-kpi')">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="menu-icon fas fa-chart-line"></i> KPI</a>
                        <ul class="sub-menu children dropdown-menu font-weight-normal @yield('show-kpi')">
                            <li><i class="far fa-edit"></i><a href="{{ route('kpi') }}" class="@yield('kpi')">Entry & Submission</a></li>
                            <li><i class="fa fa-cog"></i><a href="{{ route('manage-kpi') }}" class="@yield('manage-kpi')">Manage KPI</a></li>
                            <li><i class="fa fa-file"></i><a href="{{ route('monitor-kpi') }}" class="@yield('monitor-kpi')">Laporan</a></li>
                        </ul>
                    </li>

                    <li class="menu-title">Approval</li>

                    <li class="@yield('active-approval')">
                        <a href="{{ route('approval.main') }}"><i class="menu-icon fas fa-user-check"></i>Approval </a>
                    </li>

                    <li class="menu-title">User Administration</li>
                    @usr_acc(908)
                    <li class="menu-item-has-children dropdown @yield('active-user') @yield('show-user')">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="menu-icon fa fa-users"></i> Users</a>
                        <ul class="sub-menu children dropdown-menu font-weight-normal @yield('show-user')">
                            <li><i class="fas fa-users"></i><a href="{{ route('manage.users') }}" class="@yield('manage-users')">Manage Users</a></li>
                            <li><i class="fas fa-users"></i><a href="{{ route('position.manage') }}" class="@yield('manage-dept')">Dept. & Position</a></li>
                            <li><i class="fa fa-lock"></i><a href="{{ route('manage.roles') }}" class="@yield('manage-roles')">Manage Roles</a></li>
                        </ul>
                    </li>
                    @endusr_acc

                    <li class="menu-item-has-children dropdown @yield('active-administration') @yield('show-administration')">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="menu-icon fas fa-user-cog"></i> Administration</a>
                        <ul class="sub-menu children dropdown-menu font-weight-normal @yield('show-administration')">
                            <li><i class="fas fa-gavel"></i><a href="{{ route('emp.database') }}" class="@yield('emp-database')">Employee Database</a></li>
                            <li><i class="fas fa-running"></i><a href="{{ route('exit.clearance') }}" class="@yield('exit-clearance')">Exit Clearance</a></li>
                        </ul>
                    </li>

                    <li class="menu-title">Settings</li>
                    <li class="menu-item-has-children dropdown @yield('active-management') @yield('show-management')">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="menu-icon fas fa-cogs"></i> System Management</a>
                        <ul class="sub-menu children dropdown-menu font-weight-normal @yield('show-management')">
                            <li><i class="fas fa-gavel"></i><a href="{{ route('hr.compliance') }}" class="@yield('regulation')">Regulation</a></li>
                            <li><i class="far fa-newspaper"></i><a href="{{ route('marketing-campaign') }}" class="@yield('news-feed')">News Feed</a></li>
                        </ul>
                    </li>

                    <li class="menu-item-has-children dropdown @yield('active-access') @yield('show-access')" style="padding-bottom: 15%;">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-ban"></i>User Access Control</a>
                        <ul class="sub-menu children dropdown-menu font-weight-normal @yield('show-access')">
                            <li><i class="menu-icon fa fa-ban"></i><a href="{{ route('manage.access') }}" class="@yield('manage-access')">Manage Access</a></li>
                            <li><i class="menu-icon fa fa-times-circle"></i><a href="{{ route('manage.request') }}" class="@yield('manage-request')">Manage Allowed Method</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
    </aside>

    <div id="right-panel" class="right-panel">
        <!-- Header-->
        <header id="header" class="header">
            <div class="top-left">
                <div class="navbar-header">
                    <img src="{{ asset('img/rusera-logo-main-half.png') }}" class="mb-2 mr-2" style="height: 40px; width: 40px;" /> <span class="font-weight-bold">People & Culture</span>
                    <a id="menuToggle" class="menutoggle"><i class="fa fa-bars"></i></a>
                </div>
            </div>
            <div class="top-right">
                <div class="header-menu">
                    <div class="header-left">

                        <div class="dropdown for-notification">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="notification" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-bell"></i>
                                @if ($notifications->isEmpty() || $notificationsCount == 0)
                                @else
                                <span class="count bg-danger">
                                    <span class="badge badge-danger badge-counter">
                                        {{ $notificationsCount }}
                                    </span>
                                </span>
                                @endif
                            </button>
                            <div class="dropdown-menu" aria-labelledby="notification">
                                <p class="red">You have {{ $notificationsCount }} Notification(s)</p>
                                @foreach ($notifications as $notification)
                                    <a class="dropdown-item media" href="#">
                                        <i class="fa fa-check"></i>
                                        <p>{{ $notification->message }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle active" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img class="user-avatar rounded-circle" style="width:38px; height:38px;" @if(Auth::user()->users_detail->profile_pic) src="{{ url('/images_storage/'.Auth::user()->users_detail->profile_pic) }}" @else src="{{ asset('img/PC-01A.png') }}" @endif alt="User Avatar">
                        </a>

                        <div class="user-menu dropdown-menu">
                            <a class="nav-link" href="{{ route('myprofile') }}"><i class="fa fa-user"></i>My Profile</a>
                            <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa fa-power-off"></i>Logout</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </header>
        <!-- /#header -->
        @yield('breadcumbs')
        <!-- Content -->
        <div class="content">
            @yield('content')
        </div>
        <!-- /.content -->
        <div class="clearfix"></div>
        <!-- Footer -->
        <footer class="site-footer">
            <div class="footer-inner bg-white">
                <div class="row">
                    <div class="col-sm-6">
                        Copyright &copy; {{ date('Y') }} PT Rezeki Utami Sejahtera
                    </div>
                    <div class="col-sm-6 text-right">
                        <a href="#">Terms &amp; Conditions</a> | <a href="#">Privacy Policy</a> | <a href="#">Contact</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    <script src="{{ asset('assets/js/init/fullcalendar-init-monitor.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>

    <!-- Select2 CSS and JS -->
    <link href="{{ asset('assets/css/select2.min.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/js/select2.min.js') }}"></script>

    <!-- jQuery -->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>

    <!-- Popper.js -->
    <script src="{{ asset('assets/js/popper1.14.4.min.js') }}"></script>

    <!-- Custom Scripts -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/lib/chosen/chosen.jquery.min.js') }}"></script>

    <!-- FullCalendar -->
    <script src="{{ asset('assets/js/calendar.min.js') }}"></script>
    <script src="{{ asset('assets/js/luxon.min.js') }}"></script>

    <!-- Match Height -->
    <script src="{{ asset('assets/js/jquery.matchHeight.min.js') }}"></script>


    <script>
        jQuery(document).ready(function() {
            jQuery(".standardSelect").chosen({
                disable_search_threshold: 10,
                no_results_text: "Oops, nothing found!",
                width: "100%"
            });
        });
        $(document).ready(function () {
            // Check for the stored tab ID in local storage
            let selectedTab = localStorage.getItem('selectedTab');
            if (selectedTab) {
                $('.nav-tabs a[href="#' + selectedTab + '"]').tab('show');
            }

            // Store the selected tab ID in local storage when a tab is clicked
            $('.nav-tabs a').on('click', function () {
                let selectedTab = $(this).attr('href').substring(1); // Get the ID of the selected tab
                localStorage.setItem('selectedTab', selectedTab); // Store the selected tab ID in local storage

                // Set a timeout to remove the stored tab data after 5 minutes
                setTimeout(function () {
                    localStorage.removeItem('selectedTab');
                }, 5 * 60 * 1000); // 5 minutes in milliseconds
            });

            // Remove the stored tab data after 5 minutes if it exists on page load
            let storedTab = localStorage.getItem('selectedTab');
            if (storedTab) {
                setTimeout(function () {
                    localStorage.removeItem('selectedTab');
                }, 5 * 60 * 1000); // 5 minutes in milliseconds
            }
        });

        $(document).ajaxStart(function () {
            $('#loadingIndicator').fadeIn(); // Show loading spinner
        }).ajaxStop(function () {
            $('#loadingIndicator').fadeOut(); // Hide loading spinner
        });
    </script>

    @yield('javascript')
</body>
</html>
