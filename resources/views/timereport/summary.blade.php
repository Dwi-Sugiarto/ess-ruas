@extends('layouts.main')

@section('active-timesheet')
active font-weight-bold
@endsection

@section('show-timesheet')
show
@endsection

@section('timesheet-summary')
font-weight-bold
@endsection

@section('content')
<h1 class="h4 mb-2 text-gray-800 font-weight-bold"><i class="fas fa-calendar"></i> Timesheet Surveillance</h1>
<p class="mb-4">Monitor Employee's Timesheet Submission.</p>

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
        <h6 class="m-0 font-weight-bold">Training Calendar</h6>
    </div>
    <div class="card-body d-flex justify-content-center align-items-center">
        <div id="calendar"></div>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold" id="judul">Filter Timesheets</h6>
        {{-- <div class="text-right">
            <a class="d-none d-sm-inline-block btn btn-secondary btn-sm shadow-sm" type="button" href="/timesheet/review/fm/export/{{ $Month }}/{{ $Year }}"><i class="fas fa-fw fa-download fa-sm text-white-50"></i> Export All (XLS)</a>
        </div> --}}
    </div>
    <form method="GET" action="/timesheet/summary/all">
        @csrf
        <div class="card-body">
            <div class="row zoom90">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="email">Employee :</label>
                        <select class="form-control" name="showOpt" required>
                            <option value="1">All</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}" @if ($emp->id == $userSelected) selected @endif>{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label for="password">Year :</label>
                        <select class="form-control" name="yearOpt" required>
                            @foreach (array_reverse($yearsBefore) as $year)
                                <option value="{{ $year }}" @if ($year == $Year) selected @endif>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="password">Month :</label>
                        <select class="form-control" name="monthOpt" required>
                            @foreach (range(1, 12) as $month)
                                <option value="{{ $month }}" @if ($month == $Month) selected @endif>{{ date("F", mktime(0, 0, 0, $month, 1)) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-1 d-flex justify-content-center align-items-end">
                    <div class="form-group">
                        <input type="submit" class="btn btn-primary" value="Display">
                    </div>
                </div>
                <div class="col-md-12"><br>
                    <div class="table-responsive">
                        <table class="table table-bordered zoom90" width="100%" cellspacing="0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Emp ID</th>
                                    <th>Name</th>
                                    <th>Project</th>
                                    <th>Timesheet Status</th>
                                    <th>Date Created</th>
                                    <th>Approver</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @if ($approvals->isEmpty())
                                    <tr style="border-bottom: 1px solid #dee2e6;">
                                        <td colspan="7" class="text-center"><a><i>No Data Available</i></a></td>
                                    </tr>
                                @else
                                    @foreach($approvals as $index => $approval)
                                        <tr>
                                            @if ($index > 0 && $approval->user->name === $approvals[$index-1]->user->name)
                                            <td style="border-bottom: none; border-top: none;"></td>
                                            <td style="border-bottom: none; border-top: none;"></td>
                                            <td style="border-bottom: none; border-top: none;">{{ $approval->ts_task }}</td>
                                            <td style="border-bottom: none; border-top: none;">{{ $approval->activity }}</td>
                                            <td style="border-bottom: none; border-top: none;">{{ $approval->created_at->format('d-M-Y H:m') }}</td>
                                            <td style="border-bottom: none; border-top: none;">{{ $approval->RequestTo }}</td>
                                            <td style="border-bottom: none; border-top: none;"></td>
                                            @else
                                            <td style="border-bottom: none; border-top: none;">{{ $approval->user->users_detail->employee_id }}</td>
                                            <td style="border-bottom: none; border-top: none;">{{ $approval->user->name }}</td>
                                            <td style="border-bottom: none; border-top: none;">{{ $approval->ts_task }}</td>
                                            <td style="border-bottom: none; border-top: none;">{{ $approval->activity }}</td>
                                            <td style="border-bottom: none; border-top: none;">{{ $approval->created_at->format('d-M-Y H:m') }}</td>
                                            <td style="border-bottom: none; border-top: none;">{{ $approval->RequestTo }}</td>
                                            <td class="text-center" style="border-bottom: none; border-top: none;" width='230px'>
                                                <a href="/timesheet/summary/remind/{{ $approval->user_timesheet }}/{{ $Year }}/{{ $Month }}" class="btn btn-primary btn-sm mr-2"><i class="fas fa-fw fa-eye fa-sm text-white-50"></i> Remind</a>
                                                <a href="/timesheet/summary/preview/timesheet/{{ Crypt::encrypt($approval->user_timesheet) }}/{{ Crypt::encrypt($Year) }}/{{ Crypt::encrypt($Month) }}" class="btn btn-primary btn-sm"><i class="fas fa-fw fa-eye fa-sm text-white-50"></i> Preview</a>
                                            </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                @endif
                                <tr style="border-bottom: 1px solid #dee2e6;">
                                    <td colspan="7" class="text-center">Copyright @ Author of ESS Perdana Consulting</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title" id="eventModalLabel">Event Details</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span>&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="mb-2">
					<p><strong>Employee Name:</strong> <span id="modalEventEmployeeName"></span></p>
				</div>
				<div class="mb-2">
					<p><strong>Task:</strong> <span id="modalEventTask"></span></p>
				</div>
				<div class="row">
					<div class="col-md-4">
						<p><strong>Location:</strong> <span id="modalEventLocation"></span></p>
					</div>
					<div class="col-md-4">
						<p><strong>From:</strong> <span id="modalEventFrom"></span></p>
					</div>
					<div class="col-md-4">
						<p><strong>To:</strong> <span id="modalEventTo"></span></p>
					</div>
				</div>
				<hr>
				<div>
					<p><strong>Detail Activity:</strong></p>
					<p id="modalEventDesc" class="mb-0"></p>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<style>
.action{
    width: 190px;
}
.invisible {
    border-top: none;
    border-bottom: none;
}
.event-title-ellipsis {
  white-space: nowrap;        /* no wrapping */
  overflow: hidden;           /* hide overflow */
  text-overflow: ellipsis;    /* add "..." */
  max-width: 100%;            /* respect cell width */
  display: block;             /* required for ellipsis */
}
</style>
@endsection
