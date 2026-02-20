@extends('layouts.main')

@section('active-medical-reimbursement')
active font-weight-bold
@endsection

@section('show-medical-reimbursement')
show
@endsection

@section('medical-disbursement')
font-weight-bold
@endsection

@section('content')
<div class="row align-items-center zoom90">
    <div class="col">
        <h1 class="h4 mb-2 font-weight-bold text-gray-800"><i class="fas fa-hand-holding-usd"></i> Reimbursement #{{ $f_id }}</h1>
        @if($reimbursement->status_id == 20)
        <p class="mb-4 text-dark"><i>Waiting for Approval</i></p>
        @elseif($reimbursement->status_id == 404)
        <p class="mb-4 text-danger"><i>Rejected</i></p>
        @else
        <p class="mb-4 text-primary"><i>Approved</i></p>
        @endif
    </div>
    <div class="col-auto">
        <a href="/medical-reimbursement/payment" class="btn btn-dark btn-sm">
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
                    <h6 class="m-0 font-weight-bold text-dark">Reimbursement Information</h6>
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
                                        <td style="width: 180px;">Requested By</td>
                                        <td>: {{ $reimbursement->user->name }}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 180px;">Medical Type</td>
                                        <td class="font-weight-bold text-dark">: {{ $reimbursement->f_type }}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 150px;">Payment Method</td>
                                        <td>: {{ $reimbursement->f_payment_method }}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 150px;" class="font-weight-bold">Total Granted Funds</td>
                                        <td class="font-weight-bold">: IDR {{ number_format($reimbursement->f_granted_funds, 0, ',', '.') }}</td>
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
                                    <?php
                                        $commaDelimitedApprovers = implode(', ', $approversArrayName);
                                    ?>
                                    <tr class="table-sm">
                                        <td style="width: 180px;">Approval</td>
                                        <td class="long-text" title="{{ $commaDelimitedApprovers }}">:
                                            <?php
                                            echo $commaDelimitedApprovers;
                                            ?>
                                        </td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 150px;">Notes</td>
                                        <td>: {{ $reimbursement->notes }}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 150px;">Date Requested</td>
                                        <td>: {{ $reimbursement->created_at->format('d-M-Y') }}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 180px;">Last Updated</td>
                                        <td>: {{ $reimbursement->updated_at->format('d-M-Y') }}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 150px;" class="font-weight-bold">Paid On</td>
                                        <td class="font-weight-bold">: {{ $reimbursement->f_paid_on }}</td>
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
                <h6 class="m-0 font-weight-bold text-dark">Reimbursement Items</h6>
                <div class="text-right">
                    <div id="proccessContainer" style="display: none;">
                        {{-- <a href="/medical-reimbursement/manage/disbursed-item/{{ $reimbursement->id }}" class="btn btn-success btn-sm mr-2" onclick='isconfirm();'>
                            <i class="fas fa-check"></i> Mark as Paid
                        </a> --}}
                        <a class="btn btn-success btn-sm mr-2 text-white" type="button" data-toggle="modal" data-target="#changePicture" id="changePictureButton"><i class="fas fa-check"></i> Mark as Paid</a>
                        <a href="/medical-reimbursement/export/request/{{ $reimbursement->id }}" class="btn btn-secondary btn-sm"><i class="far fa-file-excel"></i> Export as Excel</a>
                    </div>
                    @if($isReceived == TRUE)
                        <div>
                            <a class="btn btn-success btn-sm mr-2 text-white" type="button" data-toggle="modal" data-target="#changePicture" id="changePictureButton"><i class="fas fa-check"></i> Mark as Paid</a>
                            <a href="/medical-reimbursement/export/request/{{ $reimbursement->id }}" class="btn btn-secondary btn-sm"><i class="far fa-file-excel"></i> Export as Excel</a>
                        </div>
                    @else
                        @if($reimbursement->status_id !== 404)
                        <div id="rejectContainer">
                            <div class="btn-group">
                                <button class="btn btn-danger btn-sm dropdown-toggle" style="margin-right: 5px;" type="button" id="approveDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-fw fa-ban fa-sm text-white-50"></i> Reject Request
                                </button>
                                <div class="dropdown-menu" aria-labelledby="approveDropdown">
                                    <form action="/medical-reimbursement/manage/reject-request/{{ $reimbursement->id }}" method="post">
                                        @csrf
                                        <div class="col-md-12 zoom90">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="approval_notes">Notes :</label>
                                                                <textarea type="text" class="form-control" style="width: 300px;" name="notes">Kwitansi / Nota Belum Diterima oleh Tim Keuangan!</textarea>
                                                            </div>
                                                            <div class="text-right">
                                                                <button type="submit" class="btn btn-sm btn-danger" onclick='isconfirm();'>Send & Reject</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endif
                </div>
            </div>
            <!-- Card Body -->
            <div class="card-body">
                <table class="table table-bordered zoom90" width="100%" id="dataTable" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Receipt</th>
                            <th>Description</th>
                            <th class="text-danger font-weight-bold">Emp. Request</th>
                            <th class="text-success font-weight-bold">Granted Funds</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $row_number = 1;
                        @endphp
                        @foreach ($reimbursement_items as $usr)
                            <tr>
                                <td class="text-center"><a href="#" class="btn btn-outline-secondary btn-sm btn-sm preview-pdf" data-id="{{ $usr->id }}" style="margin-right: 3%;">Preview</a></td>
                                <td>{{ $usr->description }}</td>
                                <td class="text-danger font-weight-bold">Rp. {{ $usr->amount }}</td>
                                <td class="text-success font-weight-bold">Rp. {{ $usr->approved_amount ?? '—' }}</td>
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
                                <td class="text-center">
                                    <a data-toggle="modal" data-target="#editAmountModal" data-item-id="{{ $usr->id }}" class="btn btn-success btn-sm mr-2 btn-edit text-white"><i class="fas fa-fw fa-edit"></i> Approve</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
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
                <div class="text-right">
                    <a id="downloadBtn" class="btn btn-sm btn-primary"><i class="fas fa-download"></i> Download</a>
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
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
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
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <span class="m-0 font-weight-bold text-success">Action executed successfully.</span>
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
			<form method="post" id="editItemForm" action="">
                @csrf
                <input type="hidden" name="item_id" id="item_id" value="">
                <input type="hidden" id="requested_amount" value="">
                <div class="modal-body">
                    <div class="col-md-12 zoom90">
                        <div class="form-group">
                            <label for="amount">Modify Granted Amount <span class="text-danger">*</span>:</label>
                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">Rp.</div>
                                </div>
                                <input type="text" class="form-control" name="amount" oninput="formatAmount(this)" id="amount" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="comment">Notes <span class="text-danger">*</span>:</label>
                            <textarea class="form-control" id="comment" rows="2" name="notes" required></textarea>
                        </div>
                        <small style="color: red;"><i>Changes will send notification to request owner.</i></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger btn-sm" id="rejectBtn" onclick="setFormAction('/medical-reimbursement/finance/reject/')"><i class="fas fa-times"></i> Reject Item</button>
                    <button type="button" class="btn btn-primary btn-sm" id="approveBtn" onclick="setFormAction('/medical-reimbursement/finance/approve/')"><i class="fas fa-save"></i> Approve Item</button>
                </div>
            </form>
		</div>
	</div>
</div>

<div class="modal fade" id="changePicture" tabindex="-1" role="dialog" aria-labelledby="changePictureLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                <h5 class="modal-title m-0 font-weight-bold text-secondary" id="changePictureLabel">Upload Transfer Slip</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="/medical-reimbursement/manage/disbursed-item-with-slip/{{ $reimbursement->id }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="col-md-12 zoom90">
                        <div class="form-group d-flex align-items-center" style="margin-bottom: 8px;">
                            <label for="email" style="margin-bottom: 0;">
                                <span class="text-danger"><i>Bukti Bayar :</i></span>
                            </label>
                            <div class="ml-auto">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" onchange="toggleFileInput(this)">
                                    <label class="form-check-label" for="flexCheckDefault">Mark as Paid Without Slip</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group" style="display: block;" id="uploadFile">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input validate-red" id="slip" name="slip" onchange="changeFileName('slip', 'slip-label')">
                                <label class="custom-file-label" id="slip-label">Choose file</label>
                            </div>
                            <small style="color: red;"><i>Only pdf, jpg, png, jpeg allowed! Maximum 5000kb</i></small>
                        </div>
                        <input type="hidden" name="disable_slip" id="use_system_slip" value="1">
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
$('#amount').on('input', function() {
    // Get the value of current amount
    var currentAmount = parseFloat($('#requested_amount').val().replace(/[^0-9]/g, ''));

    // Get the value entered in the "Amount to be Processed" field
    var inputAmount = parseFloat($(this).val().replace(/[^0-9]/g, ''));

    // Check if the input amount is greater than the current amount
    if (inputAmount > currentAmount) {
        // Clear the input and show an alert
        $(this).val('');
        alert('Amount to be processed cannot be more than the current amount!');
    }
});
$(document).ready(function() {
    $('.confirm-button').click(function(e) {
        e.preventDefault();
        var id = $(this).data('item-id');
        $('#loadingIndicatorView'+ id).show();
        $('#confirmBtn'+ id).hide();
        $('#errorMsgView'+ id).hide();

        $.ajax({
            url: '/medical-reimbursement/finance/confirm-receivable/' + id,
            type: 'GET',
            timeout: 5000,
            success: function(response) {
                $('#loadingIndicatorView'+ id).hide();
                $('#confirmBtn'+ id).hide();
                $('#btnContainer'+ id).show();
                $('#proccessContainer').show();
                $('#rejectContainer').hide();
            },
            error: function() {
                $('#loadingIndicatorView'+ id).hide();
                $('#confirmBtn'+ id).hide();
                $('#errorMsgView'+ id).show();
            }
        });
    });
});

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
            url: '/retrieveReimburseData/' + userId,
            method: 'GET',
            success: function(response) {
                var downloadUrl = "/download-receipt/medical-reimbursement/" + response.id;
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
                // Set the href attribute of the download button
                $('#downloadBtn').attr('href', downloadUrl);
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
            $('#amount').val(response.approved_amount);
            $('#requested_amount').val(response.amount);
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

function setFormAction(url) {
    var itemId = $('#item_id').val();
    document.getElementById('editItemForm').action = url + itemId;
    document.getElementById('editItemForm').submit();
}

function fetchApproverDetails(id) {
    $.ajax({
        url: '/retrieveApproverList/' + id,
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
<script>
    function toggleFileInput(checkbox) {
        var fileInput = document.getElementById('slip');
        var hiddenInput = document.getElementById('use_system_slip');
        if (checkbox.checked) {
            fileInput.disabled = true;
            hiddenInput.value = "0";
        } else {
            fileInput.disabled = false;
            hiddenInput.value = "1";
        }
    }

    function changeFileName(inputId, labelId) {
        var input = document.getElementById(inputId);
        var label = document.getElementById(labelId);
        if (input.files && input.files.length > 0) {
            label.textContent = input.files[0].name;
        }
    }
</script>
@endsection

@section('javascript')
<!-- Add PDF.js from a CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.7.570/pdf.min.js"></script>
<script src="{{ asset('js/reimburse.js') }}"></script>
@endsection
