@extends('layouts.main')

@section('active-timesheet')
active font-weight-bold
@endsection

@section('show-timesheet')
show
@endsection

@section('timesheet-entry')
font-weight-bold
@endsection

@section('content')
<!-- Page Heading -->

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between">
    <div>
        <h1 class="h3 font-weight-bold zoom90 mb-2 text-gray-800"><i class="fas fa-calendar"></i> Timesheet Entry</h1>
    <p class="mb-4">Timesheet Entry for {{ date("F", mktime(0, 0, 0, $month, 1)) }} - {{$year}}</a>.</p>
    </div>
    <a type="button" data-toggle="modal" data-target="#guidelines" class="text-white d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-tasks"></i> Guidelines</a>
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

@if ($message = Session::get('timesheet-cutoffdate'))
<div class="alert alert-warning alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    {{ $message }}
</div>
@endif

<div class="alert alert-success alert-success-saving" role="alert" style="display: none;">
    Your entry has been saved successfully.
</div>

<div class="alert alert-danger alert-success-delete" role="alert" style="display: none;">
    <span class="error-message"></span>
</div>

<div class="alert alert-danger-delete" role="alert" style="display: none;">
    An error occurred while deleting your entry. Please try again.
</div>

<div class="overlay overlay-mid" style="display: none;"></div>

<div class="alert alert-danger alert-success-delete-mid" role="alert" style="display: none;">
</div>

<div class="alert alert-success alert-success-saving-mid" role="alert" style="display: none;">
    Your entry has been saved successfully.
</div>

<div class="row">
    <div class="col-xl-12 col-lg-12">
        <div class="card shadow mb-4">
            <!-- Card Header - Dropdown -->
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-dark">Calendar</h6>
                <div class="text-right zoom90">
                    <a class="btn btn-outline-secondary btn-sm" type="button" href="{{ $previewButton }}" id="manButton"><i class="fas fa-eye"></i> Preview</a>
                </div>
            </div>
            <!-- Card Body -->
            <div class="card-body">
                <div id="calendar"></div>
            </div>
            <div class="d-block text-right card-footer">
                <!-- <button class="btn btn-outline-primary btn-sm text-primary" data-toggle="modal" data-target="#addModal" id="addButton" style="margin-right: 10px;" type="button">+ Bulk Entries</button> -->
                <button class="btn btn-outline-danger btn-sm delete-all text-danger" data-year="{{ $year }}" data-month="{{ $month }}" type="button">Reset All</button>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="yearSel" value="{{ $year }}">
<input type="hidden" id="monthSel" value="{{ $month }}">

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="modalSign">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Entry <a id="selected-date-display"></a></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span>&times;</span>
				</button>
			</div>
			<form method="post" id="entry-form" enctype="multipart/form-data">
                @csrf
				<div class="modal-body" style="">
                    <input type="hidden" id="clickedDate" name="clickedDate">
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-12" id="fileInputIfexistWfh" >
                                <div class="form-group d-flex align-items-center" style="margin-bottom: 8px;">
                                    <label for="email" style="margin-bottom: 0;">
                                        <span class="text-danger"><i>Surat Penugasan :</i></span>
                                    </label>
                                    <div class="ml-auto">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckWfh">
                                            <label class="form-check-label" for="flexCheckWfh">Show Recent Files</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group" style="display: block;" id="uploadFileWfh">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="surat_penugasan_wfh" name="surat_penugasan_wfh" onchange="changeFileName('surat_penugasan_wfh', 'sp-label-wfh')">
                                        <label class="custom-file-label" id="sp-label-wfh">Choose file</label>
                                    </div>
                                    <small style="color: red;"><i>Only pdf, jpg, png, jpeg allowed! Maximum 500kb</i></small>
                                </div>
                                <div id="filesUploadedWfh" style="display: none;">
                                    @if($filesUploaded)
                                        @foreach($filesUploaded as $fu)
                                            <div class="file-container">
                                                <div class="file-infoWfh">
                                                    {{ $fu->file_name }}
                                                </div>
                                                <a data-fileid="{{ $fu->id }}" id="selectFileWfh{{$fu->id}}" class="btn btn-sm btn-primary selectFileWfh">Select</a>
                                                <div id="loadingIndicatorWfh{{$fu->id}}" style="display: none;" class="spinner-border" role="status">
                                                    <span class="sr-only">Loading...</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            <input name="selectedFileUploadedWfh" id="selectedFileUploadedWfh" type="hidden" />
                        </div>
                        <div class="row" id="fields">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Task :</label>
                                    <select class="form-control" id="task" name="task" required>
                                        <option value="HO">Head Office</option>
                                        <option value="Training">Training</option>
                                        <optgroup label="Presales">
                                        <option value="Presales">Presales</option>
                                        <option value="Trainer">Trainer</option>
                                        </optgroup>
                                        <optgroup label="Others">
                                            <option value="StandbyLK">Standby (LK)</option>
                                            <option value="StandbyLN">Standby (LN)</option>
                                            {{-- <option value="Lembur">Lembur</option> --}}
                                            <option value="Sick">Sick</option>
                                            <option value="Other">Other</option>
                                        </optgroup>
                                        <optgroup label="Projects">
                                            @if ($assignment->isEmpty())
                                                <option disabled><i>No Project Assigned</i></option>
                                            @else
                                                @foreach($assignment as $assign)
                                                    <option value="{{$assign->project_assignment_id}}">{{ $assign->project_name}}</option>
                                                @endforeach
                                            @endif
                                        </optgroup>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group" id="locationContainer">
                                    <label for="location">Location :</label>
                                    <select class="form-control" id="location" name="location" required></select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">From :</label>
                                    <input type="text" class="form-control validate time-input" required autocomplete="off" placeholder="HH:mm" name="from" id="start-time" timeFormat="HH:mm">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">To :</label>
                                    <input type="text" class="form-control validate time-input" required autocomplete="off" placeholder="HH:mm" name="to" id="end-time" timeFormat="HH:mm">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Detail Activity :</label>
                                    <textarea type="text" class="form-control validate" id="activity" name="activity" rows="3" required></textarea>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" id="addNextTaskCheckbox" class="form-check-input">
                                    <label for="addNextTaskCheckbox" class="form-check-label">Add New Task Next</label>
                                </div>
                            </div>
                        </div>
				    </div>
                </div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" id="save-entry" class="btn btn-primary" data-dismiss="modal"><i class="far fa-save"></i> Save changes</button>
                </div>
			</form>
		</div>
	</div>
</div>
<div class="modal fade" id="redModal" tabindex="-1" role="dialog" aria-labelledby="modalSign">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Entry <a id="selected-date-display-red"></a></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span>&times;</span>
				</button>
			</div>
			<form method="post" id="entry-form-red" enctype="multipart/form-data">
                @csrf
				<div class="modal-body" style="">
                    <input type="hidden" id="clickedDateRed" name="clickedDateRed">
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-12" id="fileInputIfexist">
                                <div class="form-group d-flex align-items-center" style="margin-bottom: 8px;">
                                    <label for="email" style="margin-bottom: 0;">
                                        <span class="text-danger"><i>Surat Penugasan :</i></span>
                                    </label>
                                    <div class="ml-auto">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">Show Recent Files</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group" style="display: block;" id="uploadFile">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input validate-red" id="surat_penugasan" name="surat_penugasan" onchange="changeFileName('surat_penugasan', 'sp-label')">
                                        <label class="custom-file-label" id="sp-label">Choose file</label>
                                    </div>
                                    <small style="color: red;"><i>Only pdf, jpg, png, jpeg allowed! Maximum 5000kb</i></small>
                                </div>
                                <div id="filesUploaded" style="display: none;">
                                    @if($filesUploaded)
                                        @foreach($filesUploaded as $fu)
                                            <div class="file-container">
                                                <div class="file-info">
                                                    {{ $fu->file_name }}
                                                </div>
                                                <a data-fileid="{{ $fu->id }}" id="selectFile{{$fu->id}}" class="btn btn-sm btn-primary selectFile">Select</a>
                                                <div id="loadingIndicator{{$fu->id}}" style="display: none;" class="spinner-border" role="status">
                                                    <span class="sr-only">Loading...</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            <input name="selectedFileUploaded" id="selectedFileUploaded" type="hidden" />
                        </div>
                        <div class="row" id="fields-red">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Task :</label>
                                    <select class="form-control" id="task-red" name="task" required>
                                        <option value="HO">Head Office</option>
                                        <option value="Training">Training</option>
                                        <optgroup label="Presales">
                                        <option value="Presales">Presales</option>
                                        <option value="Trainer">Trainer</option>
                                        <optgroup label="Others">
                                            <option value="StandbyLK">Standby (LK)</option>
                                            <option value="StandbyLN">Standby (LN)</option>
                                            {{-- <option value="Lembur">Lembur</option> --}}
                                            <option value="Sick">Sick</option>
                                            <option value="Other">Other</option>
                                        </optgroup>
                                        <optgroup label="Projects">
                                            @if ($assignment->isEmpty())
                                                <option disabled><i>No Project Assigned</i></option>
                                            @else
                                                @foreach($assignment as $assign)
                                                    <option value="{{$assign->project_assignment_id}}">{{ $assign->project_name}}</option>
                                                @endforeach
                                            @endif
                                        </optgroup>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group" id="locationContainerRed">
                                    <label for="password">Location :</label>
                                    <select class="form-control" id="location-red" name="location" required></select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">From :</label>
                                    <input type="text" class="form-control validate-red time-input" required autocomplete="off" placeholder="HH:mm" name="from" id="start-time" timeFormat="HH:mm">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">To :</label>
                                    <input type="text" class="form-control validate-red time-input" required autocomplete="off" placeholder="HH:mm" name="to" id="end-time" timeFormat="HH:mm">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Detail Activity :</label>
                                    <textarea type="text" class="form-control validate-red" id="activity" name="activity" rows="3" required></textarea>
                                </div>
                            </div>
                        </div>
				    </div>
                </div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" id="save-entry-red" class="btn btn-primary" data-dismiss="modal"><i class="far fa-save"></i> Save changes</button>
                  </div>
			</form>
		</div>
	</div>
</div>


<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="modalSign">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Edit Entry <a id="entry-date-update"></a></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span>&times;</span>
				</button>
			</div>
			<form method="post" id="update-form">
                @csrf
				<div class="modal-body" >
                    <input type="hidden" id="update_clickedDate" name="update_clickedDate">
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-12" id="fileInputIfexistWfh">
                                <div class="form-group">
                                    <label for="email"><span class="text-danger"><i>Surat Penugasan :</i></span></label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="surat_penugasan_wfh" name="surat_penugasan_wfh" onchange="changeFileName('surat_penugasan_wfh', 'sp-label-wfh')">
                                        <label class="custom-file-label" id="sp-label-wfh">Choose file</label>
                                    </div>
                                    <small style="color: red;"><i>Only pdf, jpg, png, jpeg allowed! Maximum 50000kb / 50Mb</i></small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Task :</label>
                                    <select class="form-control" id="update_task" name="update_task" required>
                                        <option value="HO">Head Office</option>
                                        <option value="Training">Training</option>
                                        <optgroup label="Presales">
                                        <option value="Presales">Presales</option>
                                        <option value="Trainer">Trainer</option>
                                        <optgroup label="Others">
                                            <option value="StandbyLK">Standby (LK)</option>
                                            <option value="StandbyLN">Standby (LN)</option>
                                            {{-- <option value="Lembur">Lembur</option> --}}
                                            <option value="Sick">Sick</option>
                                            <option value="Other">Other</option>
                                        </optgroup>
                                        <optgroup label="Projects">
                                            @if ($assignment->isEmpty())
                                                <option disabled><i>No Project Assigned</i></option>
                                            @else
                                                @foreach($assignment as $assign)
                                                    <option value="{{$assign->project_assignment_id}}">{{ $assign->project_name}}</option>
                                                @endforeach
                                            @endif
                                        </optgroup>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" id="updateLocationSelect">
                                    <label for="password">Location :</label>
                                    <select class="form-control" id="update_location" name="update_location" required></select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">From :</label>
                                    <input type="text" class="form-control time-input" required autocomplete="off" name="update_from" id="update_from">
                                    <input type="hidden" class="form-control" required autocomplete="off" name="ts_type" id="ts_type">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">To :</label>
                                    <input type="text" class="form-control time-input" required autocomplete="off" name="update_to" id="update_to">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Detail Activity :</label>
                                    <textarea type="text" class="form-control" id="update_activity" name="update_activity" rows="3" required></textarea>
                                </div>
                            </div>
                        </div>
				    </div>
                </div>
				<div class="modal-footer">
                    {{-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> --}}
                    <a class="btn btn-danger delete-btn-update text-white" data-dismiss="modal" id="deleteBtn"><i class="fas fa-trash-alt"></i> Reset</a>
                    <button type="submit" id="update-entry" class="btn btn-primary text-white" data-dismiss="modal"><i class="far fa-save"></i> Save changes</button>
                  </div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="modalSign">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Add Entry Manually<a id="entry-date-update"></a></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span>&times;</span>
				</button>
			</div>
			<form method="post" id="multiple-entry-form">
                @csrf
				<div class="modal-body" style="">
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="email">Date :</label>
                                    <input type="text" class="form-control validateMult" name="daterange" id="daterange"/>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Task :</label>
                                    <select class="form-control" id="task" name="task" required>
                                        <option value="HO">Head Office</option>
                                        <option value="Training">Training</option>
                                        <optgroup label="Presales">
                                        <option value="Presales">Presales</option>
                                        <option value="Trainer">Trainer</option>
                                        <optgroup label="Others">
                                            <option value="StandbyLK">Standby (LK)</option>
                                            <option value="StandbyLN">Standby (LN)</option>
                                            {{-- <option value="Lembur">Lembur</option> --}}
                                            <option value="Sick">Sick</option>
                                            <option value="Other">Other</option>
                                        </optgroup>
                                        <optgroup label="Projects">
                                            @if ($assignment->isEmpty())
                                                <option disabled><i>No Project Assigned</i></option>
                                            @else
                                                @foreach($assignment as $assign)
                                                    <option value="{{$assign->project_assignment_id}}">{{ $assign->project_name}}</option>
                                                @endforeach
                                            @endif
                                        </optgroup>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Location :</label>
                                    <select class="form-control" id="location" name="location" required>
                                        @foreach($pLocations as $loc)
                                            <option value="{{$loc->location_code}}">{{ $loc->description }}</option>
                                        @endforeach
                                        <option hidden value="N/a">N/a</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">From :</label>
                                    <input type="text" class="form-control validateMult time-input" placeholder="HH:mm" required autocomplete="off" name="from" id="from">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">To :</label>
                                    <input type="text" class="form-control validateMult time-input" placeholder="HH:mm" required autocomplete="off" name="to" id="to">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Detail Activity :</label>
                                    <textarea type="text" class="form-control validateMult" id="activity" name="activity" required rows="3"></textarea>
                                </div>
                            </div>
                        </div>
				    </div>
                </div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" id="multiple-entries" class="btn btn-primary" data-dismiss="modal">Save changes</button>
                  </div>
			</form>
		</div>
	</div>
</div>
<div class="modal fade" id="guidelines" tabindex="-1" role="dialog" aria-labelledby="modalguidelines">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom-1">
                <h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Timesheet Guidelines</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body mr-2" style="text-align: justify;">
                <p>Here are several rules for filling out the timesheet, namely:</p>
                <ol class="ml-4">
                    <li>Fill in by clicking the desired date on the calendar</li>
                    <li>Filling out daily timesheet can be done repeatedly as long as it does not conflict with other tasks</li>
                    <li>For holidays, you must attach an assignment letter (can be a WA screenshot, SE/SK, etc.)</li>
                    <li>To edit a task that has been filled in, you can do this by clicking on the task on the calendar, or going down to the <i>Activities Entry</i> table and clicking on the date in question.</li>
                    <li>Submitting timesheets can only be done at certain times.</li>
                    <li>Delete tasks can be done below, in the <i>Activities Entry</i> table.</li>
                    <li>The location on the project is regulated by the Project Controller.</li>
                    <li class="text-danger font-weight-bold">If there's a faulty or an error, CLEAR YOUR CACHE [Image Cache Only, Dont Clear Your browse or cookie history].</li>
                </ol>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>
    // Holidays passed from the server
    var holidays = @json($holidayData);
    const disabledDates = @json($disabledDates);
    const countSickDays = {{ $countSickDays }};
</script>
<style>
    /* CSS for the file container */
.file-container {
  border: 1px solid #ccc;
  padding: 8px;
  margin-bottom: 8px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%; /* Adjust width as needed */
  border-radius: 8px;
}

/* Style for the file information */
.file-info {
  flex-grow: 1;
  margin-right: 10px; /* Adjust spacing as needed */
}

/* Style for the "Select" button */
.select-button {
  background-color: #007bff; /* Change to your preferred button color */
  color: #fff;
  border: none;
  padding: 8px 16px;
  border-radius: 4px;
  cursor: pointer;
}
/* Ensure the event container fits the date container */
.fc-daygrid-event {
    display: block;
    max-width: 100%; /* Constrain width to the date container */
    overflow: hidden; /* Prevent text overflow */
    text-overflow: ellipsis; /* Add ellipsis for overflowed text */
    white-space: nowrap; /* Prevent wrapping */
}

/* Custom styling for the event content */
.event-container {
    color: #ffffff;
    padding: 5px;
    border-radius: 5px;
    font-size: 12px;
    width: 100%; /* Ensure the event uses full width of the date cell */
    box-sizing: border-box; /* Include padding in width calculation */
}

.event-title {
    font-weight: bold;
    margin-bottom: 2px;
}

.event-time,
.event-description {
    display: flex;
    align-items: center;
    font-size: 11px;
}

.event-time i,
.event-description i {
    margin-right: 5px;
    font-size: 10px;
}
/* Add custom colors to the day headers */
.fc .fc-col-header-cell {
    background-color: #c6c6c6; /* Light background for the header row */
    text-align: center;
    color: #575757;
}

.fc .fc-day-header .day-header {
    font-weight: bold;
    font-size: 14px;
    color: #007bff; /* Default blue color for weekdays */
}
/* Style the navigation buttons (prev and next) */
.fc-prev-button,
.fc-next-button {
    background-color: #007bff !important; /* Blue background */
    border: none; /* Remove border */
    color: white !important; /* White text */
    font-weight: bold; /* Bold text */
    padding: 8px 12px; /* Add some padding */
    border-radius: 5px; /* Rounded corners */
    transition: background-color 0.3s ease; /* Smooth hover effect */
}

.fc-prev-button:hover,
.fc-next-button:hover {
    background-color: #0056b3 !important; /* Darker blue on hover */
}

/* Style the view buttons (dayGridMonth, timeGridWeek, timeGridDay) */
.fc-button {
    background-color: #285da7 !important; /* Green background */
    border: none; /* Remove border */
    color: white !important; /* White text */
    font-weight: bold; /* Bold text */
    padding: 8px 12px; /* Add some padding */
    border-radius: 5px; /* Rounded corners */
    transition: background-color 0.3s ease; /* Smooth hover effect */
}

.fc-button:hover {
    background-color: #1e437e !important; /* Darker green on hover */
}

/* Active view button styling */
.fc-button-active {
    background-color: #173db8 !important; /* Light blue background for active button */
    color: white !important; /* White text */
    border: none; /* Remove border */
}

/* Title styling */
.fc-toolbar-title {
    font-size: 20px; /* Increase font size */
    color: #343a40 !important; /* Dark gray color */
    font-weight: bold; /* Bold text */
}
</style>
{{-- this need to be corrected --}}
<input type="hidden" id="usersAllowed" name="usersAllowed" value="{{Auth::id()}}">
<script>
$(document).ready(function() {
    // Initial state
    var activityContainer = $('#activityContainer');
    var switchInput = $('#customSwitch1');

    switchInput.change(function() {
        if (switchInput.is(':checked')) {
            activityContainer.show();
        } else {
            activityContainer.hide();
        }
    });
});

function setupTimeInputs() {
    $('.time-input').datetimepicker({
        format: 'HH:mm',
        useCurrent: false,
        showTodayButton: true,
        showClear: true,
        toolbarPlacement: 'bottom',
        sideBySide: true,
        icons: {
            time: "fas fa-clock",
            date: "fas fa-calendar",
            up: "fas fa-arrow-up",
            down: "fas fa-arrow-down",
            previous: "fas fa-chevron-left",
            next: "fas fa-chevron-right",
            today: "fas fa-clock",
            clear: "fas fa-trash"
        }
    });

    const timeInputs = document.querySelectorAll('.time-input');

    timeInputs.forEach(function(timeInput) {
        timeInput.addEventListener("input", function (event) {
            const input = event.target.value;
            const regex = /^([01]?[0-9]|2[0-3]):([0-5][0-9])$/; // regex for valid time format (24-hour)

            if (regex.test(input)) { // input is valid time
            timeInput.value = input; // no need to reformat
            } else {
            let formatted = input.replace(/\D/g, ""); // remove non-digits
            if (formatted.length > 4) formatted = formatted.substring(0, 4); // limit to 4 digits

            // insert colon between hours and minutes
            const hours = formatted.substring(0, 2);
            let minutes = formatted.substring(2);

            // allow user to delete leading zero
            if (minutes === "0" && formatted.length > 2) {
                minutes = "";
            } else if (minutes.length > 0 && minutes[0] === "0" && minutes[1] !== undefined) {
                minutes = "0" + minutes[1];
            }

            // add colon between hours and minutes if necessary
            if (hours.length > 0 && minutes.length > 0) {
                timeInput.value = `${hours}:${minutes}`;
            } else {
                timeInput.value = formatted;
            }
            }
        });

        timeInput.addEventListener("keydown", function (event) {
            if (event.key === "Backspace") {
            const input = event.target.value;
            const regex = /^([01]?[0-9]|2[0-3]):([0-5][0-9])$/; // regex for valid time format (24-hour)

            if (regex.test(input)) { // input is valid time
                // remove last character (colon)
                timeInput.value = input.substring(0, input.length - 1);
            }
            }
        });
    });
}

// Call the setupTimeInputs function initially
setupTimeInputs();

// Handle form submission or page refresh event
function handleFormSubmit() {
    // Handle form submission or page refresh logic here

    // After form submission or page refresh, call the setupTimeInputs function again
    setupTimeInputs();
}

function changeFileName(inputId, labelId) {
    var input = document.getElementById(inputId);
    var label = document.getElementById(labelId);
    label.textContent = input.files[0].name;
}
document.getElementById('addNextTaskCheckbox').addEventListener('change', function () {
    const saveButton = document.getElementById('save-entry');
    if (this.checked) {
        saveButton.removeAttribute('data-dismiss');
    } else {
        saveButton.setAttribute('data-dismiss', 'modal');
    }
});
</script>
@endsection

@section('javascript')
<script src="{{ asset('assets/js/init/fullcalendar-init.js') }}"></script>
@endsection
