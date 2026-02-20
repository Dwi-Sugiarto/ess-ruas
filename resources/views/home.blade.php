@extends('layouts.main')

@section('active-dashboard')
active font-weight-bold
@endsection

@section('content')
<div class="d-sm-flex align-items-center zoom90 justify-content-between">
    <div>
        <h1 class="h3 mb-2 font-weight-bold">Welcome onboard, {{ Auth::user()->name }}!</h1>
        <p class="mb-4">We're glad to have you as part of our team. Explore your dashboard to get started!</a></p>
    </div>
    @usr_acc(908)
    <div class="d-sm-flex"> <!-- Add this div to wrap the buttons -->
        <a href="{{ route('dashboard-hr') }}" class="btn btn-sm btn-primary shadow-sm text-white"><i class="fas fa-tachometer-alt"></i> &nbsp;Dashboard</a>
    </div>
    @endusr_acc
</div>
@if($isAnniversary)
<div class="d-sm-flex align-items-center zoom90 justify-content-between mb-4">
    <h1 class="h4 mb-0 font-weight-bold text-gray-800"><i class="far fa-smile-beam"></i>  Happy Anniversary working as Perdana Employee 🎉, {{ Auth::user()->name }}!</h1>
    {{-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-smile-beam fa-sm text-white-50"></i> Show Details</a> --}}
</div>
@endif

@if ($message = Session::get('quotes'))
<div class="alert alert-success alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{!! $message !!}</strong>
</div>
@endif

@if ($message = Session::get('warning-upload'))
<div class="alert alert-danger alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{!! $message !!}</strong>
</div>
@endif

@if ($message = Session::get('warning-upload-picture'))
<div class="alert alert-warning alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{!! $message !!}</strong>
</div>
@endif

@if ($message = Session::get('failed'))
<div class="alert alert-danger alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{{ $message }}</strong>
</div>
@endif
@if ($message = Session::get('warning'))
<div class="alert alert-warning alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{{ $message }}</strong>
</div>
@endif
<div class="row">

    <div class="col-lg-3 col-md-6 animateBox">
        <a href="" class="clickable-card">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-five">
                        <div class="stat-icon dib flat-color-1">
                            <i class="ti-cup"></i>
                        </div>
                        <div class="stat-content">
                            <div class="text-left dib">
                                <div class="stat-text"><span>{{ \Carbon\Carbon::parse(Auth::user()->users_detail->hired_date)->age }} years</span></div>
                                <div class="stat-heading">Service Years</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-6 animateBox">
        <a href="" class="clickable-card">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-five">
                        <div class="stat-icon dib flat-color-2">
                            <i class="fas fa-plane-departure"></i>
                        </div>
                        <div class="stat-content">
                            <div class="text-left dib">
                                <div class="stat-text"><span class="count">{{ $totalQuota }}</span></div>
                                <div class="stat-heading">Leave Balance</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-6 animateBox">
        <a href="" class="clickable-card">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-five">
                        <div class="stat-icon dib flat-color-3">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="stat-content">
                            <div class="text-left dib">
                                <div class="stat-text"><span> {{ $reimbursementCount }}</span></div>
                                <div class="stat-heading">Reimbursements</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-6 animateBox">
        <a href="" class="clickable-card">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-five">
                        <div class="stat-icon dib flat-color-4">
                            <i class="fas fa-network-wired"></i>
                        </div>
                        <div class="stat-content">
                            <div class="text-left dib">
                                <div class="h6"><span>{{ $countAssignments }}</span></div>
                                <div class="stat-heading">Project Assigned</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-xl-7 col-md-7 mb-2">
        <div class="card-hover-shadow-2x mb-3 card">
            <!-- Card Header - Dropdown -->
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold"><i class="fa fa-tasks"></i>&nbsp;Task To-do</h6>
            </div>
            <div class="scroll-area-sm">
                <perfect-scrollbar class="ps-show-limits">
                    <div style="position: static;" class="ps ps--active-y">
                        <div class="ps-content">
                            <ul class="list-group list-group-flush">
                                @if($approvals)
                                <li class="list-group-item">
                                    <div class="todo-indicator bg-warning"></div>
                                    <div class="widget-content p-0">
                                        <div class="widget-content-wrapper ml-2">
                                            <div class="widget-content-left">
                                                <div class="widget-heading">
                                                    Approve Users Timesheet!
                                                </div>
                                                <div class="widget-subheading"><i>ESS Admin</i></div>
                                            </div>
                                            <div class="widget-content-right">
                                                <a class="border-0 btn-transition btn btn-outline-success" href="{{ route('approval_primary') }}">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                @endif
                                @if(!$timesheetSubmissionCheck)
                                <li class="list-group-item">
                                    <div class="todo-indicator bg-warning"></div>
                                    <div class="widget-content p-0">
                                        <div class="widget-content-wrapper ml-2">
                                            <div class="widget-content-left">
                                                <div class="widget-heading">
                                                    Submit your timesheet before the deadline to ensure timely processing.
                                                </div>
                                                <div class="widget-subheading"><i>ESS Admin</i></div>
                                            </div>
                                            <div class="widget-content-right">
                                                <a class="border-0 btn-transition btn btn-outline-success" href="{{ route('timesheet') }}">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                @endif
                                @if(!Auth::user()->users_detail->profile_pic)
                                <li class="list-group-item">
                                    <div class="todo-indicator bg-warning"></div>
                                    <div class="widget-content p-0">
                                        <div class="widget-content-wrapper ml-2">
                                            <div class="widget-content-left">
                                                <div class="widget-heading">
                                                    Upload your profile picture!
                                                </div>
                                                <div class="widget-subheading"><i>ESS Admin</i></div>
                                            </div>
                                            <div class="widget-content-right">
                                                <a class="border-0 btn-transition btn btn-outline-success" href="{{ route('myprofile') }}">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                @endif
                                @if(!Auth::user()->resume->filepath)
                                <li class="list-group-item">
                                    <div class="todo-indicator bg-warning"></div>
                                    <div class="widget-content p-0">
                                        <div class="widget-content-wrapper ml-2">
                                            <div class="widget-content-left">
                                                <div class="widget-heading">
                                                    Submit your latest resume!
                                                </div>
                                                <div class="widget-subheading"><i>ESS Admin</i></div>
                                            </div>
                                            <div class="widget-content-right">
                                                <a class="border-0 btn-transition btn btn-outline-success" href="{{ route('myprofile') }}">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                @endif
                                @if(!$approvals && Auth::user()->resume->filepath && Auth::user()->users_detail->profile_pic && $timesheetSubmissionCheck)
                                <li class="list-group-item">
                                    <div class="todo-indicator bg-focus"></div>
                                    <div class="widget-content p-0">
                                      <div class="widget-content-wrapper ml-2">
                                        <div class="widget-content-left mr-2">
                                        </div>
                                        <div class="widget-content-left">
                                          <div class="widget-heading">Everything is done!</div>
                                          <div class="widget-subheading">

                                          </div>

                                        </div>
                                      </div>
                                    </div>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </perfect-scrollbar>
            </div>
        </div>
    </div>
    <div class="col-xl-5 col-md-5">
        <div class="card-leaderboard">
            <div class="card-header-leaderboard bg-white text-secondary" style="border-bottom: 1px solid rgb(205, 205, 205);">
                <i class="fa fa-trophy"></i>
                <span class="title">Morning Person</span>
                <span class="subtitle">LEADERBOARD</span>
            </div>
            <div class="scroll-area-sm bg-white">
                <perfect-scrollbar class="ps-show-limits">
                    <div style="position: static;" class="ps ps--active-y">
                        <div class="ps-content">
                            <table id="leaderboard" class="table table-borderless">
                                <tbody>
                                    @php $no = ($activities->currentPage() - 1) * $activities->perPage() + 1; @endphp
                                    @foreach($activities as $key => $activity)
                                    <tr class="text-secondary">
                                        <td>
                                            <a href="#">
                                                <div class="d-flex align-items-center ml-1">
                                                    {{ $no++ }}. &nbsp;&nbsp;<img @if($activity['ts_user_profile_pic']) src="{{ $activity['ts_user_profile_pic'] }}" @else src="{{ asset('img/PC-01A.png') }}" @endif alt="" class="rounded mr-2" style="width:50px; height:60px; border: 1px solid rgb(211, 211, 211);">
                                                    <span class="instructor-name zoom90 mt-2">{{ $activity['ts_user_id'] }}<br>{{ $activity['ts_user_age'] }} Tahun</span>
                                                </div>
                                            </a>
                                        </td>
                                        <td class="text-right zoom90 pt-4">
                                            <span class="ml-2">{{ $activity['attendance_days_count'] }} days of attendances</span><br>
                                            @if($key === 0)
                                                <small class="ml-4">< {{ $activity['earliest_come_time'] }}</small>
                                            @else
                                                <small class="ml-4">{{ $activity['earliest_come_time'] }} - 08:00 AM</small>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </perfect-scrollbar>
            </div>
        </div>
    </div>
    <div class="col-xl-12 col-md-12">
        <div class="card shadow mb-4">
            <!-- Card Header - Dropdown -->
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold">News Feed</h6>
            </div>
            <!-- Card Body -->
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        @if(!$headline || $headline->isEmpty())
                            No Data Available
                        @else
                        <div id="carouselExampleIndicators2" class="carousel slide" data-ride="carousel">

                            <div class="carousel-inner">
                                @foreach($headline->chunk(3) as $index => $chunk)
                                <div class="carousel-item{{ $index === 0 ? ' active' : '' }}">
                                    <div class="row">
                                        @foreach($chunk as $hl)
                                        <div class="col-md-4 mb-1">
                                            <div class="card" style="border: 1px solid #e1e1e1;">
                                                <img class="img-fluid" alt="100%x280" style="max-height: 200px;" src="{{ asset($hl->img_filepath) }}">
                                                @php
                                                    $created_athl = \Carbon\Carbon::parse($hl->created_at);
                                                    $nowhl = \Carbon\Carbon::now();
                                                    $diffInDayshl = $created_athl->diffInDays($nowhl);
                                                @endphp
                                                <div class="card-body">
                                                    <h4 class="card-title">{{ $hl->campaign_name }}</h4>
                                                    <div class="card-text short-news mb-3">{!! Str::limit($hl->campaign_result, 300, '...') !!}</div>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span>
                                                            @if($diffInDayshl < 7)
                                                                {{ $created_athl->diffForHumans() }}
                                                            @else
                                                                a long time ago
                                                            @endif
                                                        </span>
                                                        <a class="btn btn-secondary btn-sm read-more-button" href="{{ route('preview-campaign', $hl->id) }}">Read More</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="col-12 text-right p-0">
                            <a class="btn btn-primary mr-1" href="#carouselExampleIndicators2" role="button" data-slide="prev">
                                <i class="fa fa-arrow-left"></i>
                            </a>
                            <a class="btn btn-primary " href="#carouselExampleIndicators2" role="button" data-slide="next">
                                <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row zoom90">
    <div class="col-xl-12 col-lg-12">
        <div class="content card">
            <div class="photo-soho" style="background-image: url('{{ asset('img/1105.jpg') }}');">
                <h2>Welcome to PT Rezeki Utami Sejahtera!</h2>
            </div>
            <div class="desc mt-4">
                <div class="row">
                    <div class="col-lg-12">
                        <p>
                            We are delighted to welcome you to PT Rezeki Utami Sejahtera, also known as
                            <span style="font-weight: 1000;">RUAS / RUSERA</span>, a trusted provider of professional building maintenance, facility management, and infrastructure support services.
                            Since our founding, we have been committed to ensuring the safety, functionality, and efficiency of our clients' facilities through proactive maintenance, skilled teams, and reliable service.
                            At RUSERA, we believe in fostering operational excellence, sustainability, and long-term value in every project we handle.
                        </p>
                        <p>
                            Let’s get started and learn more about us!
                        </p>
                    </div>
                    <div class="col-lg-8 mt-4">
                        <!-- Location and Social Media -->
                        <p><i class="fas fa-map-marker-alt"></i> <span style="font-weight: 1000;">Our head office is located at: </span><br>
                            <span style="font-weight: 1000;">GRAHA STEPS ID</span><br>
                            Jl. Pd. Kelapa Raya No.5B Blok F1 <br>Kec. Duren Sawit, Kota Jakarta Timur, <br>Daerah Khusus Ibukota Jakarta 13450.
                            <br><br>Stay connected with us through our social media channels:
                        </p>

                        <!-- Social Media Icons -->
                        <p>
                            <a href="https://www.instagram.com/ruas_official" target="_blank" style="text-decoration: none;">
                                <i class="fab fa-instagram"></i> @ruas_official
                            </a>
                            &nbsp;|&nbsp;
                            <a href="https://www.facebook.com/PerdanaConsulting" target="_blank" style="text-decoration: none;">
                                <i class="fab fa-facebook-f"></i> RUAS
                            </a>
                            &nbsp;|&nbsp;
                            <a href="https://www.linkedin.com/company/ruas" target="_blank" style="text-decoration: none;">
                                <i class="fab fa-linkedin-in"></i> RUAS
                            </a>
                        </p>
                    </div>
                    <div class="col-lg-4">
                        <img class="img-responsive img-rounded" style="background-size: cover; background-repeat: no-repeat; height: 250px; border-radius: 15px;" src="{{ asset('img/pc-map.png') }}" alt="">
                    </div>
                </div>

                <!-- About Us -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="pb-2 mt-4 mb-2 border-bottom">
                            About Us
                        </div>
                        <p>
                            PT Rezeki Utami Sejahtera (RUSERA) is a professional company specializing in building maintenance, facility management, and infrastructure support services.
                            With years of experience and a commitment to excellence, RUSERA is trusted by clients across Indonesia to deliver reliable, sustainable, and effective solutions that ensure their facilities operate at peak performance.
                        </p>
                    </div>
                    <div class="col-lg-6">
                        <div class="pb-2 mt-4 mb-2 border-bottom">
                            Vision & Mission
                        </div>
                        <p>
                            Our vision is to be the leading provider of integrated facility services that uphold the highest standards of quality, safety, and sustainability.
                            Our mission is to deliver solutions that enhance operational efficiency, extend asset lifespan, and create value for our clients while fostering a positive impact on the environment and the community.
                        </p>
                    </div>
                </div>

                <!-- Our Service -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="pb-2 mt-4 mb-2 border-bottom">
                            Our Services
                        </div>
                        <p>
                            We work closely with our clients to provide services that match their needs and exceed expectations. Our core services include:
                        </p>
                        <ol class="ml-4">
                            <li>Building Maintenance</li>
                            <li>Facility Management</li>
                            <li>Infrastructure Support</li>
                            <li>Mechanical, Electrical & Plumbing Services</li>
                            <li>Cleaning & Housekeeping Services</li>
                            <li>Security & Safety Support</li>
                        </ol>
                    </div>
                    <div class="col-lg-6">
                        <div class="pb-2 mt-4 mb-2 border-bottom">
                            Contact Information
                        </div>
                        <p>
                            If you have any inquiries or need assistance, please reach out to our team:
                        </p>
                        <ol class="ml-4">
                            <li>General Inquiries: info@ruas.co.id</li>
                            <li>Operations: operations@ruas.co.id</li>
                            <li>Marketing: marketing@ruas.co.id</li>
                            <li>Finance: finance@ruas.co.id</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- <div class="row zoom90">
    <div class="col-xl-12 col-lg-12">
        <div class="content card">

            <div class="desc mt-4">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="pb-2 mb-2 border-bottom">
                            <span class="h3">Comprehensive Web Portal</span>
                        </div>
                        <p>Our portal offers seamless access to essential services: ESS for all HR needs, E-Forms for document handling, Bank Data for past information, and our Company Web for Perdana Consulting resources.</p>
                    </div>
                </div>
                <div class="row">
                    <!-- ESS -->
                    <article class="col-md-3 article-intro">
                        <a href="#">
                            <img class="img-responsive img-rounded" src="{{ asset('img/1.png') }}" alt="">
                        </a>
                        <h3>
                            <a href="#">ESS</a>
                        </h3>
                        <p>ESS (Employee Self-Service) covers Time Reports, Reimbursements, Leave requests, and many other HR needs to streamline workforce management.</p>
                    </article>

                    <!-- E-Forms -->
                    <article class="col-md-3 article-intro">
                        <a target="_blank" href="https://e-form.perdana.co.id">
                            <img class="img-responsive img-rounded" src="{{ asset('img/2.png') }}" alt="">
                        </a>
                        <h3>
                            <a target="_blank" href="https://e-form.perdana.co.id">E-Forms</a>
                        </h3>
                        <p>E-Forms simplifies document handling, covering everything from Purchase Orders to Procurement, Asset Management, and more.</p>
                    </article>

                    <!-- Bank Data -->
                    <article class="col-md-3 article-intro">
                        <a target="_blank" href="https://myspace.perdana.co.id/login">
                            <img class="img-responsive img-rounded" src="{{ asset('img/myspace.png') }}" alt="">
                        </a>
                        <h3>
                            <a target="_blank" href="https://myspace.perdana.co.id/login">MySpace</a>
                        </h3>
                        <p>MySpace is Cloud Managed by Perdana for your secure solution for storing and managing data and files, ensuring easy access and availability for authorized employees.</p>
                    </article>

                    <!-- Company Web -->
                    <article class="col-md-3 article-intro">
                        <a target="_blank" href="https://www.perdana.co.id">
                            <img class="img-responsive img-rounded" src="{{ asset('img/3.png') }}" alt="">
                        </a>
                        <h3>
                            <a target="_blank" href="https://www.perdana.co.id">Company Web</a>
                        </h3>
                        <p>The Company Web showcases everything about Perdana Consulting, from company resources to the latest updates and insights.</p>
                    </article>
                </div>
            </div>
        </div>
    </div>
</div> --}}

<div class="modal fade" id="changePicture" tabindex="-1" role="dialog" aria-labelledby="changePictureLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom-1">
                <h5 class="modal-title m-0 font-weight-bold text-secondary" id="changePictureLabel">Upload Profile Picture</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="/myprofile/upload-picture/{{ Auth::id() }}" enctype="multipart/form-data" id="profilForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="col-md-12 zoom90">
                        <div class="form-group d-flex align-items-center">
                            <label for="email" style="margin-bottom: 0;">
                                <span class="text-danger"><i>File :</i></span>
                            </label>
                        </div>
                        <div class="form-group">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="picture" name="picture" accept="image/*" onchange="changeFileName('picture', 'picture-label')">
                                <label class="custom-file-label" for="picture" id="picture-label">Choose file</label>
                            </div>
                            <small style="color: red;"><i>Only picture type allowed!</i></small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="whatsNewModal" tabindex="-1" aria-labelledby="whatsNewModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header d-flex flex-row align-items-center justify-content-between border-bottom-1">
            <h5 class="modal-title" id="whatsNewModalLabel">What's New</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <p>Welcome to the new and improved Employees Self-Service! We've made several exciting updates:</p>
            <ul class="pl-4 pr-4 ml-2">
                <li><strong>New Design:</strong> A sleek, modern interface for an enhanced user experience.</li>
                <li><strong>Improved Alert Confirmation:</strong> More intuitive and clearer confirmation dialogs to guide your actions.</li>
                <li><strong>Optimized Logic:</strong> Behind-the-scenes improvements for smoother performance and faster processing.</li>
                <li><strong>Enhanced Security:</strong> Stronger safeguards to protect your documents and data.</li>
                <li><strong>Additional Middleware:</strong> Better control and functionality for a more secure and seamless workflow.</li>
                <li><strong>General Improvements:</strong> Numerous upgrades throughout the platform to boost reliability and efficiency.</li>
            </ul>
            <p>Explore these new features and see how they can help you handle your documents with even more ease and confidence!</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" data-dismiss="modal">Get Started</button>
        </div>
        </div>
    </div>
</div>

<style>
.card-leaderboard {
    width: 100%;
    margin-bottom: 20px;
    border-radius: 8px;
    box-shadow: 0px 2px 8px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    font-family: Arial, sans-serif;
}
/* Header Section */
.card-header-leaderboard {
    background-color: #4589b4;
    color: white;
    padding: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.card-header-leaderboard .trophy-icon {
    width: 24px;
    height: 24px;
    background: url('trophy-icon.png') no-repeat center center;
    background-size: contain;
    margin-right: 10px;
}

.card-header-leaderboard .title {
    font-size: 14px;
    font-weight: bold;
}

.card-header-leaderboard .subtitle {
    font-size: 10px;
    font-weight: normal;
}

/* Body Section */
.card-body-leaderboard {
    background-color: #f9f9f9;
    padding-top: 4px;
    padding-right: 16px;
    padding-bottom: 16px;
    padding-left: 16px;
}

.table-borderless {
    margin-bottom: 0;
}


.instructor-name {
    padding-left: 10px;
    margin-bottom: 20px;
}

/* Loader Animation */
.loader {
    border: 4px solid rgba(0, 0, 0, 0.1);
    border-left-color: #4978f4;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
<script>
    function redirectToPage() {
        var selectedOption = document.getElementById("type").value;
        var url = "{{ url('/home') }}"; // Specify the base URL

        url += "/" + selectedOption;

        window.location.href = url; // Redirect to the desired page
    }
    $(document).ready(function() {
    $('.read-more-button').click(function() {
        var id = $(this).data('id');
        var $shortNews = $('.short-news[data-id="' + id + '"]');
        var $expandedNews = $('.expanded-news[data-id="' + id + '"]');

        if ($shortNews.is(':visible')) {
            $shortNews.hide();
            $expandedNews.show();
            $(this).text('Read Less');
        } else {
            $shortNews.show();
            $expandedNews.hide();
            $(this).text('Read More');
        }
    });
});
function changeFileName(inputId, labelId) {
  var input = document.getElementById(inputId);
  var label = document.getElementById(labelId);
  label.textContent = input.files[0].name;
}
</script>
@endsection
