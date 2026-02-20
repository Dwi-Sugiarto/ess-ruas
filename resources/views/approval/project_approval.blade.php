@extends('layouts.main')

@section('active-approval')
active font-weight-bold
@endsection

@section('content')
<h1 class="h4 mb-2 font-weight-bold text-gray-800"><i class="fas fa-network-wired"></i> Assignments Approval</h1>
<p class="zoom90 mb-4">Approval Page.</p>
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

<div class="card shadow mb-4 zoom90">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold">Approval History</h6>
        <div class="text-right">
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable1" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>No. Assignment</th>
                        <th>Request Date</th>
                        <th>Requested By</th>
                        <th>Project</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach ($queue as $approval)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $approval->assignment_no }}</td>
                        <td>{{ $approval->req_date }}</td>
                        <td>{{ $approval->req_by }}</td>
                        <td>{{ $approval->company_project->project_name }}</td>
                        <td class="action text-center">
                            <a href="/approval/project/assignment/preview/{{ $approval->id }}" class="btn btn-secondary btn-sm" style="margin-right: 3%;"><i class="fas fa-fw fa-eye fa-sm text-white-50"></i> Preview</a>
                            <a href="javascript:void(0);"
                                onclick="confirmAlert('/approval/project/assignment/reject/{{ $approval->id }}')"
                                class="btn btn-danger btn-sm">
                                <i class="fas fa-fw fa-ban fa-sm text-white-50"></i> Reject
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <span class="text-danger font-weight-bold">Notes</span>
    </div>
    <div class="card-body" style="background-color: rgb(247, 247, 247);">
        <h6 class="h6 mb-2 font-weight-bold text-gray-800">Project Assignment Approval Guidelines</h6>
        <ul class="ml-4">
            <li>This section allows for the review and approval of project assignments to users. Ensure that each assignment aligns with the employee's role and capacity before approving.</li>
            <li>Authorized managers should verify project details, timelines, and responsibilities to confirm the feasibility and appropriateness of each assignment.</li>
            <li>Project assignment data can be exported for record-keeping or reporting purposes, allowing for better tracking and management of assignments across teams.</li>
            <li>Ensure timely approvals to avoid delays in project initiation and execution. Each assignment should be reviewed for alignment with current team workload and objectives.</li>
            <li>Once approved, project assignments become part of the employee's workload, impacting their availability for other tasks. Modifications to assignments require re-approval.</li>
        </ul>
    </div>
</div>
<style>
.action{
    width: 250px;
}
</style>
<script>
    function confirmAlert(Url) {
        swal({
            title: "Are you sure?",
            text: "Once deleted, you will not be able to undo this action!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                // Redirect to the delete URL if confirmed
                window.location.href = Url;
            }
        });
    }
</script>
@endsection
