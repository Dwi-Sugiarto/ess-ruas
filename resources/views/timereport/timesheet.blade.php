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
<div class="d-sm-flex align-items-center zoom90 justify-content-between">
    <div>
        <h1 class="h3 mb-2 font-weight-bold"><i class="fas fa-calendar"></i> Timesheet</h1>
        <p class="mb-4">Timesheet Table for Submission.</a></p>
    </div>
    <div class="d-sm-flex"> <!-- Add this div to wrap the buttons -->
        <select class="form-control" id="task" name="task" required onchange="redirectToPage()">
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
<div class="overlay overlay-mid" style="display: none;"></div>

<div class="alert alert-danger alert-success-delete-mid" role="alert" style="display: none;">
</div>

<div class="alert alert-success alert-success-saving-mid" role="alert" style="display: none;">
    Your entry has been saved successfully.
</div>
@if ($message = Session::get('failed'))
<div class="alert alert-danger alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{{ $message }}</strong>
</div>
@endif
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold" id="judul">Time Report</h6>
        <div class="text-right">
            <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="autoSubmit">
                <label class="custom-control-label" for="autoSubmit">Auto Submit</label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered zoom90" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>Month</th>
                        <th>Last Updated At</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entries as $entry)
                    <tr>
                        <td>{{ $entry['month'] }}</td>
                        <td>
                            @if ($entry['lastUpdatedAt'] !== 'None')
                                {{ \Carbon\Carbon::parse($entry['lastUpdatedAt'])->format('j F Y') }} at {{ \Carbon\Carbon::parse($entry['lastUpdatedAt'])->format('H:i') }}
                            @else
                                None
                            @endif
                        </td>

                        <td>{{ $entry['status'] }}</td>
                        <td class="action text-center">
                            @if (!$entry['isSubmitted'])
                                <a href="{{ $entry['editUrl'] }}" class="btn btn-danger btn-sm">
                                    <i class="fas fa-fw fa-edit fa-sm text-white-50"></i> Edit
                                </a>
                            @endif
                            @if ($entry['notify'])
                                <a href="{{ $entry['previewUrl'] }}" class="btn btn-primary notification-item btn-sm position-relative" data-notification-id="{{ $entry['notify'] }}" style="margin-left: 3%;">
                                    <i class="fas fa-eye"></i> Preview
                                    <span class="position-absolute top-0 start-100 translate-middle badge bg-danger">!</span>
                                </a>
                            @else
                            <a href="{{ $entry['previewUrl'] }}" class="btn btn-primary btn-sm" style="margin-left: 3%;"><i class="fas fa-eye"></i> Preview</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<style>
.action{
    width: 200px;
}
</style>
<script>
    function redirectToPage() {
        var selectedOption = document.getElementById("task").value;
        var url = "{{ url('/timesheet') }}"; // Specify the base URL

        url += "/" + selectedOption;

        window.location.href = url; // Redirect to the desired page
    }
</script>
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Function to fetch user preference
        function fetchUserPref() {
            $.ajax({
                url: '/get-user-pref',
                method: 'GET',
                success: function(response) {
                var isChecked = $(this).is(':checked');
                var validate = response.auto_submit == 1 ? true : false;
                    $('#autoSubmit').prop('checked', validate);
                },
                error: function(xhr) {
                    console.log('Error:', xhr.responseText);
                }
            });
        }

        // Fetch user preference on page load
        fetchUserPref();

        // Update user preference on checkbox change
        $('#autoSubmit').change(function() {
            var isChecked = $(this).is(':checked');
            var autoSubmitValue = isChecked ? 1 : 0;

            $.ajax({
                url: '/update-auto-submit',
                method: 'POST',
                data: {
                    auto_submit: autoSubmitValue
                },
                success: function(response) {
                    $('.alert-success-saving-mid').show();
                    $('.overlay-mid').show();
                    $('.alert-success-saving-mid').text(response.message);
                    setTimeout(function() {
                        $('.alert-success-saving-mid').fadeOut('slow');
                        $('.overlay-mid').fadeOut('slow');
                    }, 1000);
                },
                error: function(xhr) {
                    console.log('Error:', xhr.responseText);
                }
            });
        });
    });
</script>
@endsection
