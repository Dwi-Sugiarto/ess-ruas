@extends('layouts.main')

@section('active-medical-reimbursement')
active font-weight-bold
@endsection

@section('show-medical-reimbursement')
show
@endsection

@section('medical-entry')
font-weight-bold
@endsection

@section('content')
<div class="row align-items-center zoom90">
    <div class="col">
        <h1 class="h4 mb-2 font-weight-bold text-gray-800"><i class="fas fa-briefcase-medical"></i> Medical Reimbursement #{{ $f_id }}</h1>
        @if($reimbursement->status_id == 20)
        <p class="mb-4 text-primary"><i>Waiting for Approval</i></p>
        @elseif($reimbursement->status_id == 404)
        <p class="mb-4 text-danger"><i>Rejected</i></p>
        @else
        <p class="mb-4 text-primary"><i>Approved</i></p>
        @endif
    </div>
    <div class="col-auto">
        <a href="/medical-reimbursement/history/" class="btn btn-secondary btn-sm">
            <i class="fas fa-backward"></i>&nbsp; Go Back
        </a>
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
    <div class="row zoom90">
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <!-- Card Header - Accordion -->
                <a href="#collapseCardExample" class="d-block card-header py-3" data-toggle="collapse"
                    role="button" aria-expanded="true" aria-controls="collapseCardExample">
                    <h6 class="m-0 font-weight-bold text-dark">Medical Reimbursement Information</h6>
                </a>
                <!-- Card Content - Collapse -->
                <div class="collapse show" id="collapseCardExample">
                    <div class="card-body">
                        <div class="col-md-12">
                            <table class="table table-borderless">
                                <tbody>
                                    <tr class="table-sm">
                                        <td style="width: 150px;">Form ID.</td>
                                        <td>: {{ $reimbursement->id }}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 150px;">Payment Method</td>
                                        <td>: {{ $reimbursement->f_payment_method }}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 180px;">Medical Type</td>
                                        <td class="font-weight-bold text-dark">: {{ $reimbursement->f_type }}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 150px;" class="text-success font-weight-bold">Total Granted Funds</td>
                                        <td class="text-success font-weight-bold">: IDR {{ number_format($reimbursement->f_granted_funds, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <!-- Card Header - Accordion -->
                <a href="#collapseCardProject" class="d-block card-header py-3" data-toggle="collapse"
                    role="button" aria-expanded="true" aria-controls="collapseCardProject">
                    <h6 class="m-0 font-weight-bold text-dark">Additional Information</h6>
                </a>
                <!-- Card Content - Collapse -->
                <div class="collapse show" id="collapseCardProject">
                    <div class="card-body">
                        <div class="col-md-12">
                            <table class="table table-borderless">
                                <tbody>
                                    <tr class="table-sm">
                                        <td style="width: 150px;">Notes</td>
                                        <td>: {{ $reimbursement->notes }}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 150px;">Date Requested</td>
                                        <td>: {{ $reimbursement->created_at->format('Y-m-d') }}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 180px;">Last Updated</td>
                                        <td>: {{ $reimbursement->updated_at->format('Y-m-d') }}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 150px;" class="text-success font-weight-bold">Paid On</td>
                                        <td class="text-success font-weight-bold">: {{ $reimbursement->f_paid_on }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <div class="col-xl-12 col-lg-12">
        <div class="card shadow mb-4">
            <!-- Card Header - Dropdown -->
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-dark">Items</h6>
                @if($reimbursement->slip->filepath)
                <div class="text-right">
                    <a href="/medical-reimbursement/slip/{{ $reimbursement->id }}" class="d-none d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fas fa-print fa-sm text-white-50"></i> Print Payment Slip</a>
                </div>
                @endif
            </div>
            <!-- Card Body -->
            <div class="card-body">
                <div class="col-md-12">
                    <table class="table table-bordered zoom90" width="100%" id="dataTable" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Receipt</th>
                                <th>Description</th>
                                <th>My Request</th>
                                <th>Granted Funds</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $row_number = 1;
                            @endphp
                            @foreach ($reimbursement_items as $usr)
                            {{-- <small class="position-absolute top-0 start-100 translate-middle badge bg-success text-white">{{ $difference < 0 ? '+' : '-' }}{{ number_format(abs($difference), 0, ',', '.') }}</small> --}}
                            @php
                                $difference = floatval(str_replace([',','.'], '', $usr->amount)) - (floatval(str_replace([',','.'], '', $usr->approved_amount)) ?? 0);
                            @endphp
                                <tr>
                                    <td class="text-center" style="width: 15%;">
                                        @if($usr->receivable_receipt == FALSE) &#x2757; @endif
                                        <a href="#" class="btn btn-outline-secondary btn-sm btn-sm preview-pdf" data-id="{{ $usr->id }}" style="margin-right: 3%;">Preview</a>
                                    </td>
                                    <td>{{ $usr->description }}</td>
                                    <td class="text-danger font-weight-bold">IDR {{ $usr->amount }}</td>
                                    <td class="text-success font-weight-bold">IDR {{ $usr->approved_amount ?? '—' }}</td>
                                    <td>
                                        @php
                                            $approved = false;
                                        @endphp

                                        @foreach ($usr->approval as $status)
                                            @if ($status->status == 29)
                                                <a><i class="fas fa-check-circle" style="color: #005eff;"></i> <small>Approved</small></a>
                                                @php
                                                    $approved = true;
                                                    break;
                                                @endphp
                                            @elseif ($status->status == 404)
                                                <a><i class="fas fa-times-circle" style="color: #ff0000;"></i> <small>Rejected</small></a>
                                                @php
                                                    $approved = true;
                                                    break;
                                                @endphp
                                            @endif
                                        @endforeach

                                        @unless ($approved)
                                            <a><i class="fas fa-spinner fa-spin"></i> <small>Waiting for Approval</small></a>
                                        @endunless
                                    </td>
                                    <td class="text-center" style="width: 290px;">
                                        @php
                                            $approved = false;
                                        @endphp

                                        @foreach ($usr->approval as $status)
                                            @if ($status->status == 29 || $status->status == 30 || $status->status == 404)
                                                <a data-toggle="modal" data-target="#detailsModal" data-item-id="{{ $usr->id }}" class="btn btn-outline-secondary btn-sm btn-details"><i class="fas fa-info-circle"></i> Status</a>
                                                @php
                                                    $approved = true;
                                                    break;
                                                @endphp
                                            @endif
                                        @endforeach

                                        @unless ($approved)
                                            <a data-toggle="modal" data-target="#editAmountModal" data-item-id="{{ $usr->id }}" class="btn btn-primary btn-sm mr-2 btn-edit text-white"><i class="fas fa-fw fa-edit"></i> Update</a>
                                            <a data-toggle="modal" data-target="#detailsModal" data-item-id="{{ $usr->id }}" class="btn btn-outline-secondary btn-sm btn-details"><i class="fas fa-info-circle"></i> Status</a>
                                        @endunless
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

<div class="modal fade" id="editAmountModal" tabindex="-1" role="dialog" aria-labelledby="modalPeriod" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="editAmountModalLabel">Edit Item</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form method="post" id="editItemForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="item_id" id="item_id" value="">
				<div class="modal-body" style="">
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="receipt">Receipt File :</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="receiptInput" name="receipt" aria-describedby="inputreceipt" onchange="displayFileName()">
                                        <label class="custom-file-label" for="receiptInput" id="receipt-label">Choose file</label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="from">Description :</label>
                                            <textarea type="text" class="form-control" name="description" id="description" required></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="to">Amount :</label>
                                            <input type="text" class="form-control" name="amount" oninput="formatAmount(this)" id="amount" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="updateReimburseDataSubmit">Submit Request</button>
                  </div>
			</form>
		</div>
	</div>
</div>
<!-- Modal -->
<div class="modal fade" id="pdfModal" tabindex="-1" role="dialog" aria-labelledby="pdfModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                <h5 class="modal-title" id="pdfModalLabel">Receipt Preview</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger alert-receipt alert-block text-center">
                    <button type="button" class="close" data-dismiss="alert"></button>
                    <strong><span id="notify">Receipt is not confirmed yet for receivable from Finance Dept.</span></strong>
                </div>
                <!-- iframe to display the PDF -->
                <iframe id="pdfIframe" src="" style="width: 100%; height: 400px;"></iframe>
                <img id="imageframe" style="display: none;" src="" width="100%" height="400px"/>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade zoom90" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 1000px;" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                <h5 class="modal-title" id="detailsModalLabel">Approval Flow</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered zoom90" width="100%" id="dataTable" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Request To</th>
                            <th>Granted Funds</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th>Updated At</th>
                        </tr>
                    </thead>
                    <tbody id="ApproverList">
                        <!-- Ajax Data -->
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.action{
    width: 180px;
}
</style>
<script>
    $(document).ready(function () {
        // When a button with class 'preview-pdf' is clicked
        $('.preview-pdf').click(function () {
            // Get the user's ID from the data-id attribute
            var userId = $(this).data('id');

            // Set the URL for the PDF or image preview based on the user's ID
            var fileUrl = '{{ route("medical.pdf.preview", ":id") }}';
            fileUrl = fileUrl.replace(':id', userId);

            // Open the modal
            $('#pdfModal').modal('show');


            // Function to check if the file extension represents an image
            function isImage(filename) {
                var extension = filename.split('.').pop().toLowerCase();
                return ['jpg', 'jpeg', 'png', 'gif', 'bmp'].includes(extension);
            }

            $.ajax({
                url: '/retrieveMedicalData/' + userId,
                method: 'GET',
                success: function(response) {
                    if (isImage(response.receipt_file)) {
                        // If it's an image, show image frame and hide PDF frame
                        $('#imageframe').attr('src', fileUrl);
                        $('#imageframe').show();
                        $('#pdfIframe').hide();
                    } else {
                        // If it's not an image (assume it's a PDF), show PDF frame and hide image frame
                        $('#pdfIframe').attr('src', fileUrl);
                        $('#pdfIframe').show();
                        $('#imageframe').hide();
                    }
                    if(response.receivable_receipt == true) {
                        // Show the alert if receipt is not confirmed for receivable at Finance Dept.
                        $('.alert-receipt').hide();
                    } else {
                        // Hide the alert if receipt is confirmed for receivable
                        $('.alert-receipt').show();
                    }
                },
                error: function(xhr) {
                    // Handle error
                    console.log(xhr.responseText);
                }
            });

            // Prevent the default link behavior
            return false;
        });

        // When the modal is hidden, clear the iframe src
        $('#pdfModal').on('hidden.bs.modal', function () {
            $('#pdfIframe').attr('src', '');
        });
    });



    const label = document.getElementById("receipt-label");

    $(document).on('click', '.btn-edit', function() {
        var itemId = $(this).data('item-id');
        $('#item_id').val(itemId);

        $.ajax({
            url: '/retrieveMedicalData/' + itemId,
            method: 'GET',
            success: function(response) {
                // Populate the form fields with the received data
                $('#description').val(response.description);
                $('#amount').val(response.amount);
                label.innerText = response.receipt_file;
            },
            error: function(xhr) {
                // Handle error
                console.log(xhr.responseText);
            }
        });
    });

    $(document).on('click', '#updateReimburseDataSubmit', function() {
        var formData = new FormData($('#editItemForm')[0]); // Use FormData to include the file
        var itemId = $('#item_id').val();

        // Make an AJAX request to update the project data
        $.ajax({
            url: '/medical-reimbursement/edit/save/' + itemId,
            method: 'POST', // Use POST instead of PUT
            data: formData,
            contentType: false, // Important for handling file uploads
            processData: false, // Important for handling file uploads
            success: function(response) {
                // Handle success
                console.log(response);

                // Close the modal
                $('#editAmountModal').modal('hide');
                $('#editItemForm')[0].reset();
                window.location.reload();
            },
            error: function(xhr) {
                // Handle error
                console.log(xhr.responseText);
            }
        });
    });

    $(document).on('click', '.btn-details', function() {
        var itemId = $(this).data('item-id');
        $('#item_id').val(itemId);

        fetchApproverDetails(itemId);
    });


    function fetchApproverDetails(id) {
        $.ajax({
            url: '/retrieveMedicalApproverList/' + id,
            type: 'GET',
            success: function(response) {
                // Clear the table body
                $('#ApproverList').empty();
                // Check if the response is empty or null
                if (response.length === 0) {
                    // Display a message to the user
                    $('#ApproverList').append($('<tr><td class="text-center" colspan="3">No data available in table.</td></tr>'));
                } else {
                    // Loop through the activities and append each row to the table
                    $.each(response, function(index, activity) {
                        var row = $('<tr></tr>').attr('data-id', activity.id);
                        row.append($('<td></td>').text(activity.RequestTo));
                        row.append($('<td></td>').html('IDR '+activity.approved_amount));
                        row.append($('<td></td>').html(activity.status));
                        row.append($('<td></td>').text(activity.notes));
                        row.append($('<td></td>').text(activity.updated_at));
                        $('#ApproverList').append(row);
                        $('#approval_notes').val(activity.notes);
                    });
                }
            },
            error: function(response) {
                console.log(response);
            }
        });
    }
</script>
@endsection

@section('javascript')
<!-- Add PDF.js from a CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.7.570/pdf.min.js"></script>
<script src="{{ asset('js/reimburse.js') }}"></script>
@endsection
