@extends('layouts.main')

@section('active-administration')
active font-weight-bold
@endsection

@section('show-administration')
show
@endsection

@section('emp-database')
font-weight-bold
@endsection

@section('content')
<div class="d-sm-flex align-items-center justify-content-between">
    <div>
        <h1 class="h4 font-weight-bold mb-2 text-gray-800"><i class="fas fa-file-pdf"></i> Curriculum Vitae Preview</h1>
        <p class="mb-4">View & Download Employees Resume.</p>
    </div>
    <div class="d-sm-flex">
        <a href="/manage/list/employees" class="d-sm-inline-block btn btn-sm btn-secondary shadow-sm"><i class="fas fa-backward"></i> Go Back</a>
    </div>
</div>

@if ($message = Session::get('success'))
<div class="alert alert-success alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{{ $message }}</strong>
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
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold" id="judul">{{ $getResume->name }} Curriculum Vitae</h6>
        <div class="text-right">
            {{-- <button class="btn @role('freelancer') btn-primary @else btn-success @endrole btn-sm" type="button" id="manButton"><i class="fas fa-download fa-sm text-white-50"></i> Export Selected</button> --}}
        </div>
    </div>

    <div class="card-body">
        <div class="col-md-12 zoom90">
            @if($getResume && $getResume->resume && $getResume->resume->filepath)
                <iframe id="pdfIframe" src="{{ asset($getResume->resume->filepath) }}" style="width: 100%; height: 1200px;"></iframe>
            @else
                <p>Preview is unavailable.</p>
            @endif
        </div>
    </div>

</div>

<div class="card mb-4">
    <div class="card-header">
        <span class="text-danger font-weight-bold">Notes</span>
    </div>
    <div class="card-body" style="background-color: rgb(247, 247, 247);">
        <h6 class="h6 mb-2 font-weight-bold text-gray-800">Employee Database & Resume Management Guidelines</h6>
        <ul class="ml-4">
            <li>This section contains an overview of employee data, including resumes, work history, and relevant qualifications. Maintain accuracy and confidentiality for all stored information.</li>
            <li>Use this data to support recruitment, team assignments, and talent management efforts. Ensure records are updated with any new skills or certifications.</li>
            <li>Authorized users can export employee data as needed for reporting, auditing, or workforce planning, while adhering to data privacy guidelines.</li>
            <li>Only authorized personnel should access or modify employee records to maintain data integrity and comply with company policies.</li>
            <li>Any changes to employee records should be logged, and users should ensure that data aligns with HR documentation and regulatory requirements.</li>
        </ul>
    </div>
</div>
@endsection
