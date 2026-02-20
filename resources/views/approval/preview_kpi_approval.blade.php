@extends('layouts.main')

@section('active-approval')
active font-weight-bold
@endsection

@section('content')
<div class="d-sm-flex align-items-center zoom90 justify-content-between">
    <div>
        <h1 class="h3 mb-2 font-weight-bold text-secondary"><i class="fas fa-chart-line"></i> KPI - {{ $kpiItem->indicator }}</h1>
        <p class="mb-4">Approval Pencapaian : {{ $selectedUser->name }}</a></p>
    </div>
    <div class="d-sm-flex"> <!-- Add this div to wrap the buttons -->
        <a class="btn btn-secondary btn-sm shadow-sm mr-2" href="{{ route('approval.kpi') }}"><i class="fa fa-backward fa-sm text-white-50"></i> Go Back</a>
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

<div class="animated fadeIn">
    <div class="row">

        <div class="col-md-6">
            <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold">{{ $runningQuarter->months }} Realization</h6>
                </div>
                <div class="card-body pt-2">
                    <div class="progress-box-modified progress-1" style="font-size: 20px;">
                        <div class="row mb-3 mt-2 h6">
                            <div class="col-md-6">
                                Target : {{ number_format($kpiItem->isPercentage == true ? $kpiItem->target : $kpiItem->target / 4, 0, ',', '.') }} {{ $kpiItem->isPercentage == true ? ' %' : '' }}
                            </div>
                            <div class="col-md-6">
                                @php
                                    $achievedScore = $kpiItem->isPercentage
                                        ? ($kpiItem->pencapaian->sum('score') / max($kpiItem->pencapaian->count(), 1))
                                        : $kpiItem->pencapaian->sum('score');
                                @endphp
                                Achieved : {{ number_format($achievedScore, 0, ',', '.') }}{{ $kpiItem->isPercentage ? ' %' : '' }}
                            </div>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar
                                 @if($percentage >= 75) bg-success
                                 @elseif($percentage >= 50) bg-warning
                                 @else bg-danger
                                 @endif"
                                 role="progressbar" style="width: {{ $percentage }}%; font-size: 15px;" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                {{ $kpiItem->isPercentage == true ? '' : round($percentage). ' %' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold">Yearly Realization</h6>
                </div>
                <div class="card-body pt-2">
                    <div class="progress-box-modified progress-1" style="font-size: 20px;">
                        <div class="row mb-3 mt-2 h6">
                            <div class="col-md-6">
                                Target : {{ number_format($kpiItem->target, 0, ',', '.') }} {{ $kpiItem->isPercentage == true ? ' %' : '' }}
                            </div>
                            <div class="col-md-6">
                                @php
                                    $achievedScoreYearly = $kpiItemYearly->isPercentage
                                        ? ($kpiItemYearly->pencapaian->sum('score') / max($kpiItemYearly->pencapaian->count(), 1))
                                        : $kpiItemYearly->pencapaian->sum('score');
                                @endphp
                                Achieved : {{ number_format($achievedScoreYearly, 0, ',', '.') }}{{ $kpiItemYearly->isPercentage ? ' %' : '' }}
                            </div>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar
                                 @if($percentageYearly >= 75) bg-success
                                 @elseif($percentageYearly >= 50) bg-warning
                                 @else bg-danger
                                 @endif"
                                 role="progressbar" style="width: {{ $percentageYearly }}%; font-size: 15px;" aria-valuenow="{{ $percentageYearly }}" aria-valuemin="0" aria-valuemax="100">
                                {{ $kpiItem->isPercentage == true ? '' : round($percentageYearly). ' %' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold">List Pencapaian {{ $selectedUser->name }} - {{ $kpiItem->indicator }}</h6>
                </div>
                <div class="card-body">
                    <table id="docLetter" class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>No.</th>
                                <th>Pencapaian</th>
                                <th>Tercapai</th>
                                <th>KPI</th>
                                <th>Status</th>
                                <th>Periode</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody> @php $no = 1; @endphp
                        @foreach ($kpiItemAll->pencapaian as $item)
                            <tr data-indicator="{{ $item->indicator->indicator }}">
                                <td>{{ $no++ }}</td>
                                <td>{{ $item->pencapaian }}</td>
                                <td>{{ number_format($item->score, 0, ',', '.') }} {{ $kpiItem->isPercentage == true ? ' %' : '' }}</td>
                                <td>{{ $item->indicator->indicator }}</td>
                                <td>
                                    @if ($item->status_id == 20)
                                        <a style='font-size: small;'><i class='fa fa-spinner'></i> Waiting for Approval</a>
                                    @elseif($item->status_id == 30)
                                        <a style='font-size: small;'><i class='fa fa-spinner'></i> Partially Approved</a>
                                    @elseif($item->status_id == 29)
                                        <a style='font-size: small;'><i class='fa fa-check'></i> Approved</a>
                                    @elseif($item->status_id == 404)
                                        <a style='font-size: small;'><i class='fa fa-times-circle'></i> Rejected</a>
                                    @else
                                        <i class="fa fa-exclamation-triangle"></i>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($item->periode_start)->format('d/m/y') }} - {{ \Carbon\Carbon::parse($item->periode_end)->format('d/m/y') }}</td>
                                <td class="text-center">
                                    @if($checkStatus->status)
                                        <a style='font-size: small;'>No Action Required</a>
                                    @else
                                        <button class="btn btn-outline-secondary btn-sm action-button" style="margin-right: 5px;" data-id="{{ $item->id }}" type="button">
                                            <i class="fas fa-ellipsis-h"></i> Action
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    // Action Button Logic
    $(document).on('click', '.action-button', function() {
        const id = $(this).data('id'); // Get the item ID from data-id attribute

        // Show SweetAlert with centered Approve, Reject, and View Evidence options
        swal({
            title: "Choose an Action",
            text: "Select an option below:",
            buttons: {
                viewEvidence: {
                    text: "View Evidence",
                    value: "viewEvidence",
                    className: "btn btn-secondary"
                },
                approve: {
                    text: "Approve",
                    value: "approve",
                    className: "btn btn-primary" // Centered with margin
                },
                reject: {
                    text: "Reject",
                    value: "reject",
                    className: "btn btn-danger"
                }
            },
            content: {
                element: "div",
                attributes: {
                    className: "text-left" // Centering the content of SweetAlert
                }
            }
        }).then((value) => {
            switch (value) {
                case "approve":
                    setTimeout(() => {
                        showNotesModal("Approval Notes", "Send & Approve", "approve", id);
                    }, 500); // 1-second delay before opening notes modal
                    break;
                case "reject":
                    setTimeout(() => {
                        showNotesModal("Rejection Notes", "Send & Reject", "reject", id);
                    }, 500); // 1-second delay before opening notes modal
                    break;
                case "viewEvidence":
                    // Redirect to the view evidence route
                    window.location.href = `/download-evidence/${id}`;
                    break;
            }
        });
    });

    // Function to show a SweetAlert modal for notes input
    function showNotesModal(title, confirmText, action, id) {
        swal({
            title: title,
            text: "Please provide your notes:",
            content: {
                element: "textarea",
                attributes: {
                    placeholder: "Write your notes here",
                    rows: 3,
                    name: "notes"
                },
            },
            buttons: {
                cancel: "Close",
                confirm: {
                    text: confirmText,
                    closeModal: false,
                }
            }
        })
        .then((notes) => {
            if (notes) {
                // Delay the next step before sending the request
                setTimeout(() => {
                    sendApprovalOrRejection(action, notes, id);
                }, 500); // 500ms delay before the next step
            }
        });
    }

    // Function to send approval/rejection request
    function sendApprovalOrRejection(action, notes, id) {
        let url = `/approval-kpi/${action}/${id}`;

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
                // Show success alert, then reload the page
                swal("Success", "Your request has been processed successfully!", "success")
                .then(() => {
                    window.location.reload();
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

function formatAmount(input) {
    // Parse the maximum allowable value from data attribute
    const maxAllowed = parseInt(input.getAttribute('data-max').replace(/\./g, ''));

    // Remove non-numeric characters for display purposes
    let displayValue = input.value.replace(/[^0-9]/g, '');

    // Check if the input value exceeds the allowed maximum
    if (parseInt(displayValue) > maxAllowed) {
        displayValue = maxAllowed.toString();
        alert(`The score cannot exceed ${input.getAttribute('data-max')}.`);
    }

    // Add thousands separator (dots) for display
    displayValue = displayValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    // Set the formatted value back to the input (for display)
    input.value = displayValue;

    // Also set the unformatted value in a hidden input for submission
    document.getElementById('target_hidden').value = input.value.replace(/\./g, '');
}

function formatAmount2(input) {
    // Remove non-numeric characters for display purposes
    let displayValue = input.value.replace(/[^0-9]/g, '');

    // Add thousands separator (dots) for display
    input.value = displayValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    // Also set the unformatted value in the hidden input for submission
    document.getElementById('score_hidden').value = displayValue;
}
</script>
@endsection
