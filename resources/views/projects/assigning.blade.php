@extends('layouts.main')

@section('active-project')
active font-weight-bold
@endsection

@section('show-project')
show
@endsection

@section('assignments')
font-weight-bold
@endsection

@section('content')
<div class="d-sm-flex align-items-center justify-content-between">
    <div>
        <h1 class="h4 font-weight-bold mb-2 text-gray-800"><i class="fas fa-network-wired"></i> Project Assignment</h1>
        <p class="mb-4">Projects Assignments for various employees in Perdana Consulting.</p>
    </div>
    <div class="d-sm-flex">
        <select class="form-control" id="yearSelected" name="yearSelected" required onchange="redirectToPageAssignment()">
            @foreach (array_reverse($yearsBefore) as $year)
                <option value="{{ $year }}" @if ($year == $yearSelected) selected @endif>{{ $year }}</option>
            @endforeach
        </select>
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
        <h6 class="m-0 font-weight-bold">Project Assignment</h6>
        <div class="text-right">
            <a data-toggle="modal" data-target="#addModal" class="text-white d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> New Assignment</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered zoom90" id="listAssignments" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>Request Date</th>
                        <th>Assignment No.</th>
                        <th>Project Name</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assignment as $assign)
                    <tr>
                        <td>{{ $assign->req_date }}</td>
                        <td>{{ $assign->assignment_no }}</td>
                        <td><span class="long-text">{{ $assign->project_name }}</span></td>
                        <td class="text-center">@if($assign->approval_status == 40)
                            <i class="fas fa-spinner fa-spin" style="color: #808080;"></i>
                            @elseif($assign->approval_status == 29)
                            <i class="fas fa-check-circle" style="color: #0050db;"></i>
                            @else
                            <i class="fas fa-times-circle" style="color: #ff0000;"></i>
                            @endif
                        </td>
                        <td class="text-center"><a class="btn btn-primary btn-sm" href="/assignment/member/{{ $assign->id }}"><i class='fas fa-fw fa-eye'></i> View</a></td>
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
        <h6 class="h6 mb-2 font-weight-bold text-gray-800">Employee Assignment Management Guidelines</h6>
        <ul class="ml-4">
            <li>This section provides tools for managing and reviewing employee assignments. Ensure each task is aligned with the employee's skills, role, and current workload.</li>
            <li>Authorized personnel should regularly review and update assignments to reflect changes in project requirements, deadlines, or team capacity.</li>
            <li>Assignment data can be exported for reporting and analysis, helping managers track employee workload and optimize resource allocation across projects.</li>
            <li>Be mindful of overlapping assignments or potential conflicts that may affect project timelines. Coordinate with relevant departments as necessary.</li>
            <li>Once assignments are finalized, notify employees promptly to allow them to plan and prioritize their work accordingly. Modifications require re-evaluation and approval.</li>
        </ul>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="modalSign" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Add New Assignment</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form action="/assignment/add_entries" method="post">
                @csrf
				<div class="modal-body" style="">
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="text-primary" for="email">Date Prepared :</label>
                                        <?php $date_str = date('Y-m-d');
                                        $date = date('j F Y', strtotime($date_str));
                                        echo $date; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">No :</label>
                                            <input type="text" class="form-control" required name="no_doc">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password">Reference Doc :</label>
                                            <input type="text" class="form-control" name="ref_doc">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Project :</label>
                                    <select class="form-control" id="update_location" name="project" required>
                                            @foreach($project as $company_project)
                                            <option value="{{$company_project->id}}">{{ $company_project->project_name}}</option>
                                            @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Notes Assigment :</label>
                                    <textarea type="text" class="form-control" name="notes"></textarea>
                                </div>
                            </div>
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
<style>
.action{
    width: 180px;
}
</style>
<script>
    function redirectToPageAssignment() {
        var selectedOption = document.getElementById("yearSelected").value;
        var url = "{{ url('/assignment') }}"; // Specify the base URL

        url += "/" + selectedOption;

        window.location.href = url; // Redirect to the desired page
    }
</script>
@endsection

@section('javascript')
<script src="{{ asset('js/project.js') }}"></script>
@endsection
