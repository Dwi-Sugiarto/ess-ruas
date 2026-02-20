@extends('layouts.main')

@section('active-approval')
active font-weight-bold
@endsection

@section('content')
<!-- Page Heading -->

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
<style>
.img-profile.rounded-circle.no-image {
    margin-top: 15px;
    position: relative;
    width: 100px;
    height: 100px;
    background-color: #f5f5f5;
    border: 1px solid #ddd;
    border-radius: 4px;
    display: inline-block;
    align-items: center;
    justify-content: center;
    height: 20vh;
    width: 20vh;
}

.no-image-text {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 20vh;
}

</style>
<div class="row">
    <!-- Area Chart -->
    <div class="col-xl-12 col-lg-12">
        <div class="card shadow mb-4">
            <!-- Card Header - Dropdown -->
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between zoom90">
                <h6 class="m-0 font-weight-bold">Employee Information</h6>
                <div class="text-right">
                    <a class="btn btn-secondary btn-sm" type="button" href="{{ url()->previous() }}" id="manButton"><i class="fas fa-fw fa-backward fa-sm text-white-50"></i> Back</a>
                </div>
            </div>
            <!-- Card Body -->
            <div class="card-body zoom90">
                <div class="row">
                    <div class="col-md-3 align-items-center text-center">
                        @if($user_info->users_detail->profile_pic)
                            <img class="img-profile rounded-circle" height="150px"width="150px" style="object-fit:fill;" src="{{ url('/images_storage/'.$user_info->users_detail->profile_pic) }}" data-toggle="modal" data-target="#profileModal">
                        @else
                            <div class="img-profile rounded-circle no-image"><i class="no-image-text">No Image Available</i></div>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <table class="table table-borderless">
                            <thead>
                                <tr>
                                    <th style="padding-left: 0;" class="m-0 font-weight-bold" colspan="2">Employee Information</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-sm">
                                    <td>Name</td>
                                    <td>: {{$user_info->name}}</td>
                                </tr>
                                <tr class="table-sm">
                                    <td>Service year</td>
                                    <td>: <?php
                                    $hired_date = $user_info->users_detail->hired_date; // assuming $hired_date is in Y-m-d format
                                    $current_date = date('Y-m-d'); // get the current date

                                    // create DateTime objects from the hired_date and current_date values
                                    $hired_date_obj = new DateTime($hired_date);
                                    $current_date_obj = new DateTime($current_date);

                                    // calculate the difference between the hired_date and current_date
                                    $diff = $current_date_obj->diff($hired_date_obj);

                                    // get the total number of years from the difference object
                                    $total_years_of_service = $diff->y;

                                    // output the total years of service
                                    echo $total_years_of_service.' Years';
                                    ?></td>
                                </tr>
                                <tr class="table-sm">
                                    <td>Assignment</td>
                                    <td class="clickable"><span class="long-text" title="{{ $assignmentNames }}">: {{ $assignmentNames }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-5">
                        <table class="table table-borderless">
                            <thead>
                                <tr>
                                    <th style="padding-left: 0;" class="m-0 font-weight-bold" colspan="2">Timesheet Information</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($info as $info)
                                <tr class="table-sm">
                                    <td>Periode :</td>
                                    <td>: {{ date("F", mktime(0, 0, 0, $month, 1)); }} {{ $year }}</td>
                                </tr>
                                <tr class="table-sm">
                                    <td>Status</td>
                                    <td>: {{ $info['status'] }}</td>
                                </tr>
                                <tr class="table-sm">
                                    <td>Updated At</td>
                                    <td>: {{ $info['lastUpdatedAt'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card shadow mb-4">
    <!-- Card Header - Dropdown -->
    <div class="card-header d-flex flex-row align-items-center justify-content-between zoom90">
        <h6 class="m-0 mb-3 mt-3 font-weight-bold">Timesheet Preview</h6>
        <div class="text-right">
            <div class="btn-group">
                <button class="btn btn-primary btn-sm" style="margin-right: 5px;" type="button" id="approveButton">
                    <i class="fas fa-fw fa-check fa-sm text-white-50"></i> Approve
                </button>
            </div>

            <!-- Reject Button -->
            <div class="btn-group">
                <button class="btn btn-danger btn-sm" style="margin-right: 5px;" type="button" id="rejectButton">
                    <i class="fas fa-fw fa-ban fa-sm text-white-50"></i> Reject
                </button>
            </div>
            <a class="btn btn-secondary btn-sm" type="button" href="/approval/timesheet/preview/print/{{$year}}/{{$month}}/{{$user_id}}" id="manButton">Download</a>
        </div>
    </div>
    <ul class="nav nav-tabs zoom90" id="pageTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="page1-tab" data-toggle="tab" href="#page1" role="tab" aria-controls="page1" aria-selected="true"><i class="fas fa-list"></i> Activities</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="page2-tab" data-toggle="tab" href="#page2" role="tab" aria-controls="page2" aria-selected="false"><i class="fas fa-stream"></i> Summary</a>
        </li>
    </ul>
    <div class="card-body">
        <div class="tab-content" id="pageTabContent">
            <div class="tab-pane fade show active" id="page1" role="tabpanel" aria-labelledby="page1-tab">
                @if($comments)
                <div class="alert alert-warning alert-block">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <strong>Comment : {{ $comments->comments }}</strong>
                </div>
                @endif
                <div class="table-responsive table-sm">
                    <table class="table table-bordered zoom80" id="tsPreview" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Day</th>
                                <th>Date</th>
                                <th>Task</th>
                                <th>Location</th>
                                <th>Activity</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Hours</th>
                        </thead>
                        <tbody>
                            <?php $total_work_hours = 0; ?>
                            @for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay())
                            @php
                                $currentDate = $date->format('Y-m-d');
                                $isHoliday = false;
                                $holidayDescription = '';

                                // Check if the current date is in the array of formatted holiday dates
                                foreach ($formattedDatesHoliday as $holiday) {
                                    if ($holiday['date'] === $currentDate) {
                                        $isHoliday = true;
                                        $holidayDescription = $holiday['summary'];
                                        break; // Break the loop once found
                                    }
                                }
                            @endphp
                                <tr>
                                    <td>
                                        @if ($date->dayOfWeek === 0 || $date->dayOfWeek === 6)
                                            <span class="text-danger">{{ $date->format('D') }}</span>
                                        @elseif ($isHoliday)
                                            <span class="text-danger">{{ $date->format('D') }}</span>
                                        @else
                                            @if(in_array($date->format('Y-m-d'), $formattedDatesWeekendRepl))
                                                <span class="text-danger">{{ $date->format('D') }}</span>
                                            @else
                                                {{ $date->format('D') }}
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if ($date->dayOfWeek === 0 || $date->dayOfWeek === 6)
                                            @if (in_array($date->format('Y-m-d'), $srtDate))
                                                <a href="/timesheet/entry/preview/surat_penugasan/download/<?php echo $date->format('Ymd'); ?>/{{Auth::id()}}"><span class="text-danger">{{ $date->format('d-M-Y') }}</span>&nbsp;&nbsp;&nbsp;<i class="fas fa-fw fa-download fa-sm text-danger"></i></a>
                                            @elseif ($isHoliday)
                                                <span class="text-danger">{{ $date->format('d-M-Y') }}</span>
                                            @elseif(in_array($date->format('Y-m-d'), $formattedDatesWeekendRepl))
                                                <span class="text-danger">{{ $date->format('d-M-Y') }}</span>
                                            @else
                                                <span class="text-danger">{{ $date->format('d-M-Y') }}</span>
                                            @endif
                                        @else
                                            @if (in_array($date->format('Y-m-d'), $srtDate))
                                                <a href="/timesheet/entry/preview/surat_penugasan/download/<?php echo $date->format('Ymd'); ?>/{{Auth::id()}}"><span>{{ $date->format('d-M-Y') }}</span>&nbsp;&nbsp;&nbsp;<i class="fas fa-fw fa-download fa-sm text-primary"></i></a>
                                            @elseif ($isHoliday)
                                                <span class="text-danger">{{ $date->format('d-M-Y') }}</span>
                                            @elseif(in_array($date->format('Y-m-d'), $formattedDatesWeekendRepl))
                                                <span class="text-danger">{{ $date->format('d-M-Y') }}</span>
                                            @else
                                                {{ $date->format('d-M-Y') }}
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if (in_array($date->format('Y-m-d'), $formattedDates))
                                            <span><i>Leave Day</i></span>
                                        @elseif(in_array($date->format('Y-m-d'), $formattedDatesWeekendRepl))
                                            <span class="text-danger"><i>Weekend Replacement</i></span>
                                        @elseif ($isHoliday)
                                            @php
                                                $timesheetFound = false;
                                            @endphp
                                            @foreach ($activities as $timesheet)
                                                @if ($timesheet->ts_date == $date->format('Y-m-d'))
                                                    {{ $timesheet->ts_task }}<br>
                                                    @php
                                                        $timesheetFound = true;
                                                        break; // Break out of the loop once a matching timesheet is found
                                                    @endphp
                                                @endif
                                            @endforeach
                                            @unless($timesheetFound)
                                                <span class="text-danger">{{ $holidayDescription }}</span>
                                            @endunless
                                        @else
                                            @foreach ($activities as $timesheet)
                                                @if ($timesheet->ts_date == $date->format('Y-m-d'))
                                                    {{ $timesheet->ts_task }}<br>
                                                @endif
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        @if (in_array($date->format('Y-m-d'), $formattedDates))
                                            -
                                        @elseif(in_array($date->format('Y-m-d'), $formattedDatesWeekendRepl))
                                            -
                                        @else
                                            @foreach ($activities as $timesheet)
                                                @if ($timesheet->ts_date == $date->format('Y-m-d'))
                                                    {{ $timesheet->ts_location }}<br>
                                                @endif
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        @if (in_array($date->format('Y-m-d'), $formattedDates))
                                            -
                                        @elseif(in_array($date->format('Y-m-d'), $formattedDatesWeekendRepl))
                                            -
                                        @else
                                            @foreach ($activities as $timesheet)
                                                @if ($timesheet->ts_date == $date->format('Y-m-d'))
                                                    {{ $timesheet->ts_activity }}<br>
                                                @endif
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        @if (in_array($date->format('Y-m-d'), $formattedDates))
                                            -
                                        @elseif(in_array($date->format('Y-m-d'), $formattedDatesWeekendRepl))
                                            -
                                        @else
                                            @foreach ($activities as $timesheet)
                                                @if ($timesheet->ts_date == $date->format('Y-m-d'))
                                                    {{ $timesheet->ts_from_time }}<br>
                                                @endif
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        @if (in_array($date->format('Y-m-d'), $formattedDates))
                                            -
                                        @elseif(in_array($date->format('Y-m-d'), $formattedDatesWeekendRepl))
                                            -
                                        @else
                                            @foreach ($activities as $timesheet)
                                                @if ($timesheet->ts_date == $date->format('Y-m-d'))
                                                    {{ $timesheet->ts_to_time }}<br>
                                                @endif
                                            @endforeach
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if (in_array($date->format('Y-m-d'), $formattedDates))
                                            -
                                        @elseif(in_array($date->format('Y-m-d'), $formattedDatesWeekendRepl))
                                            -
                                        @else
                                        <?php
                                                $work_hours = 0;
                                                $start_time = PHP_INT_MAX;
                                                $end_time = 0;

                                                foreach ($activities as $timesheet) {
                                                    if ($timesheet->ts_date == $date->format('Y-m-d')) {
                                                        $current_start_time = strtotime($timesheet->ts_from_time);
                                                        $current_end_time = strtotime($timesheet->ts_to_time);

                                                        if ($current_start_time < $start_time) {
                                                            $start_time = $current_start_time;
                                                        }

                                                        if ($current_end_time > $end_time) {
                                                            $end_time = $current_end_time;
                                                        }
                                                    }
                                                }

                                                if ($end_time > $start_time) {

                                                    $time_diff_seconds = $end_time - $start_time;
                                                    if($time_diff_seconds > $getRestHour->amount){
                                                        $time_diff_seconds -= $getRestHour->amount;
                                                    } else {
                                                        $time_diff_seconds -= $time_diff_seconds;
                                                    }
                                                    $time_diff_hours = gmdate('H', $time_diff_seconds);
                                                    $time_diff_minutes = substr(gmdate('i', $time_diff_seconds), 0, 2);
                                                    $total_work_hours += ($time_diff_hours + ($time_diff_minutes / 60));
                                                    echo $time_diff_hours.':'.$time_diff_minutes." Hours";
                                                }
                                            ?>
                                        @endif
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div><br>
                <div class="table-responsive zoom90 table-sm">
                    <table class="table table-borderless">
                        <tbody>
                            <tr class="table-sm">
                                <td class="m-0 font-weight-bold text-danger" width="900px"></td>
                                @if($total_work_hours < $totalHours)
                                    <td class="text-center text-danger font-weight-bold" title="Should be above {{ $totalHours }} Hours">
                                        <i>
                                            Total :
                                            <?php
                                                $totalHoursWithoutDays = intval($total_work_hours);
                                                $totalMinutes = ($total_work_hours - intval($total_work_hours)) * 60; // Extract minutes
                                                echo $totalHoursWithoutDays." Hours ".intval($totalMinutes)." Minutes";
                                                $percentage = (($totalHoursWithoutDays + $totalMinutes / 60) / $totalHours) * 100;
                                                // echo "(".intval($percentage)."%)";
                                            ?>
                                            <br><small>NB : Each Day is Deducted (1 Hour) for Break Time</small>
                                        </i>
                                    </td>
                                @else
                                    <td class="text-center text-success font-weight-bold">
                                        <i>
                                            Total :
                                            <?php
                                                $totalHoursWithoutDays = intval($total_work_hours);
                                                $totalMinutes = ($total_work_hours - intval($total_work_hours)) * 60; // Extract minutes
                                                echo $totalHoursWithoutDays." Hours ".intval($totalMinutes)." Minutes";
                                                $percentage = (($totalHoursWithoutDays + $totalMinutes / 60) / $totalHours) * 100;
                                                // echo "(".intval($percentage)."%)";
                                            ?>
                                            <br><small>NB : Each Day is Deducted (1 Hour) for Break Time</small>
                                        </i>
                                    </td>
                                @endif
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="tab-pane fade zoom90" id="page2" role="tabpanel" aria-labelledby="page2-tab">
                <div class="col-md-12">
                    <h6 class="h5 m-0 font-weight-bold text-primary mt-2 mb-4"><i class="far fa-calendar"></i> Timesheet Summary</h6>
                    <hr class="sidebar-divider mb-4">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th>Location</th>
                                <th>Mandays</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($workflow->isEmpty())
                                <tr>
                                    <td colspan="3" class="text-center">No data available</td>
                                </tr>
                            @else
                                @foreach($workflow as $index => $wf)
                                    <tr>
                                        @if ($index > 0 && $wf->ts_task === $workflow[$index-1]->ts_task && $wf->ts_location === $workflow[$index-1]->ts_location)
                                        @else
                                            <td style="border-bottom: none; border-top: none;"><span>{{ $wf->ts_task }}</span></td>
                                            <td style="border-bottom: none; border-top: none;">{{ $wf->location->description }}</td>
                                            <td style="border-bottom: none; border-top: none;">{{ $wf->ts_mandays }}</td>
                                        @endif
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table><br>
                    <div class="table-responsive">
                        <table class="table" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th colspan="2">Approvers</th>
                                    <th>Status</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($workflow as $index => $wf)
                                    <tr>
                                        <td style="border-right: none;" class="title text-center" style="width: 20px;">
                                            @if($wf->requestTo->users_detail->profile_pic)
                                                <img class="img-profile rounded-circle" height="110px"width="110px" style="object-fit:fill;" src="{{ url('/images_storage/'.$wf->requestTo->users_detail->profile_pic) }}" data-toggle="modal" data-target="#profileModal">
                                            @else
                                                <div class="img-profile rounded-circle no-image"><i class="no-image-text">No Image Available</i></div>
                                            @endif
                                        </td>
                                        <td style="vertical-align: middle;">
                                            <div class="candidate-list-details">
                                                <div class="candidate-list-info">
                                                    <div class="candidate-list-title">
                                                        <h5 class="mb-0"><a href="#">{{ $wf->requestTo->name }}</a></h5>
                                                    </div>
                                                    <div class="candidate-list-option">
                                                        <ul class="list-unstyled">
                                                            <li><i class="fas fa-envelope"></i> {{ $wf->requestTo->email }}</li>
                                                            <li><i class="fas fa-user-tie"></i> {{ $wf->requestTo->users_detail->position->position_name }}</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="candidate-list-favourite-time text-center" style="vertical-align: middle;">
                                            {!! $wf->approval_status->icon_html !!} {{ $wf->approval_status->status_desc }}
                                        </td>
                                        <td width='350px'>{{ $wf->note }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                <h5 class="modal-title" id="approveModalLabel">Approval Notes</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="/approval/timesheet/approve/{{ $user_id }}/{{ $year }}/{{ $month }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="approval_notes">Notes:</label>
                        <textarea class="form-control" name="approval_notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-sm">Send & Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                <h5 class="modal-title" id="rejectModalLabel">Rejection Notes</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="/approval/timesheet/reject/{{ $user_id }}/{{ $year }}/{{ $month }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="reject_notes">Notes:</label>
                        <textarea class="form-control" name="reject_notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger btn-sm">Send & Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>
<br>
<!-- Modal Profile -->
<div class="modal fade" id="profileModal" tabindex="-1" role="dialog" aria-labelledby="profileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                <h5 class="modal-title text-small" id="exampleModalLabel">Profile Picture</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <img src="{{ url('/images_storage/'.$user_info->users_detail->profile_pic) }}" class="img-fluid" alt="Profile Picture">
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        // Approve Button Logic
        $('#approveButton').on('click', function() {
            swal({
                title: "Approval Notes",
                text: "Please provide your approval notes:",
                content: {
                    element: "textarea",
                    attributes: {
                        placeholder: "Write your approval notes here",
                        rows: 3,
                        name: "approval_notes"
                    },
                },
                buttons: {
                    cancel: "Close",
                    confirm: {
                        text: "Send & Approve",
                        closeModal: false,
                    }
                },
            })
            .then((approval_notes) => {
                if (approval_notes) {
                    // Send approval via POST request
                    sendApprovalOrRejection('approve', approval_notes);
                }
            });
        });

        // Reject Button Logic
        $('#rejectButton').on('click', function() {
            swal({
                title: "Rejection Notes",
                text: "Please provide your rejection notes:",
                dangerMode: true,
                content: {
                    element: "textarea",
                    attributes: {
                        placeholder: "Write your rejection notes here",
                        rows: 3,
                        name: "reject_notes"
                    },
                },
                buttons: {
                    cancel: "Close",
                    confirm: {
                        text: "Send & Reject",
                        closeModal: false,
                    }
                },
            })
            .then((reject_notes) => {
                if (reject_notes) {
                    // Send rejection via POST request
                    sendApprovalOrRejection('reject', reject_notes);
                }
            });
        });

        // Function to send approval/rejection
        function sendApprovalOrRejection(action, notes) {
            let userId = "{{ $user_id }}";
            let year = "{{ $year }}";
            let month = "{{ $month }}";

            let url = `/approval/timesheet/${action}/${userId}/${year}/${month}`;

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    notes: notes
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success alert, then redirect to the timesheet approval route
                    swal("Success", "Your request has been processed successfully!", "success")
                    .then(() => {
                        // Redirect to the route name 'approval_primary'
                        window.location.href = "{{ route('approval_primary') }}";
                    });
                } else {
                    swal("Error", "There was an error processing your request.", "error");
                }
            })
            .catch(error => {
                swal("Error", "An unexpected error occurred.", "error");
            });
        }
    });
</script>
<style>
.transparent-input {
	background-color:transparent !important;
	border:none !important;
}
.p-4 {
    padding: 1.5rem!important;
}
.mb-0, .my-0 {
    margin-bottom: 0!important;
}
.shadow-sm {
    box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
}
/* user-dashboard-info-box */
.user-dashboard-info-box .candidates-list .thumb {
    margin-right: 20px;
}
.user-dashboard-info-box .candidates-list .thumb img {
    width: 80px;
    height: 80px;
    -o-object-fit: cover;
    object-fit: cover;
    overflow: hidden;
    border-radius: 50%;
}

.user-dashboard-info-box .title {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    padding: 30px 0;
}

.user-dashboard-info-box .candidates-list td {
    vertical-align: middle;
}

.user-dashboard-info-box td li {
    margin: 0 4px;
}

.user-dashboard-info-box .table thead th {
    border-bottom: none;
}

.table.manage-candidates-top th {
    border: 0;
}

.user-dashboard-info-box .candidate-list-favourite-time .candidate-list-favourite {
    margin-bottom: 10px;
}

.table.manage-candidates-top {
    min-width: 650px;
}

.user-dashboard-info-box .candidate-list-details ul {
    color: #969696;
}

/* Candidate List */
.candidate-list {
    background: #ffffff;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    border-bottom: 1px solid #eeeeee;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    padding: 20px;
    -webkit-transition: all 0.3s ease-in-out;
    transition: all 0.3s ease-in-out;
}
.candidate-list:hover {
    -webkit-box-shadow: 0px 0px 34px 4px rgba(33, 37, 41, 0.06);
    box-shadow: 0px 0px 34px 4px rgba(33, 37, 41, 0.06);
    position: relative;
    z-index: 99;
}
.candidate-list:hover a.candidate-list-favourite {
    color: #e74c3c;
    -webkit-box-shadow: -1px 4px 10px 1px rgba(24, 111, 201, 0.1);
    box-shadow: -1px 4px 10px 1px rgba(24, 111, 201, 0.1);
}

.candidate-list .candidate-list-image {
    margin-right: 25px;
    -webkit-box-flex: 0;
    -ms-flex: 0 0 80px;
    flex: 0 0 80px;
    border: none;
}
.candidate-list .candidate-list-image img {
    width: 80px;
    height: 80px;
    -o-object-fit: cover;
    object-fit: cover;
}

.candidate-list-title {
    margin-bottom: 5px;
}

.candidate-list-details ul {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-wrap: wrap;
    flex-wrap: wrap;
    margin-bottom: 0px;
}
.candidate-list-details ul li {
    margin: 5px 10px 5px 0px;
    font-size: 13px;
}

.candidate-list .candidate-list-favourite-time {
    margin-left: auto;
    text-align: center;
    font-size: 13px;
    -webkit-box-flex: 0;
    -ms-flex: 0 0 90px;
    flex: 0 0 90px;
}
.candidate-list .candidate-list-favourite-time span {
    display: block;
    margin: 0 auto;
}
.candidate-list .candidate-list-favourite-time .candidate-list-favourite {
    display: inline-block;
    position: relative;
    height: 40px;
    width: 40px;
    line-height: 40px;
    border: 1px solid #eeeeee;
    border-radius: 100%;
    text-align: center;
    -webkit-transition: all 0.3s ease-in-out;
    transition: all 0.3s ease-in-out;
    margin-bottom: 20px;
    font-size: 16px;
    color: #646f79;
}
.candidate-list .candidate-list-favourite-time .candidate-list-favourite:hover {
    background: #ffffff;
    color: #e74c3c;
}

.candidate-banner .candidate-list:hover {
    position: inherit;
    -webkit-box-shadow: inherit;
    box-shadow: inherit;
    z-index: inherit;
}

.bg-white {
    background-color: #ffffff !important;
}
.p-4 {
    padding: 1.5rem!important;
}
.mb-0, .my-0 {
    margin-bottom: 0!important;
}
.shadow-sm {
    box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
}

.user-dashboard-info-box .candidates-list .thumb {
    margin-right: 20px;
}
</style>

<input type="hidden" id="yearSel" value="{{ $year }}">
<input type="hidden" id="monthSel" value="{{ $month }}">
@endsection

@section('javascript')
<script src="{{ asset('js/timesheet.js') }}"></script>
@endsection
