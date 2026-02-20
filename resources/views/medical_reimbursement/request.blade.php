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
<form method="post" action="/medical-reimbursement/create/submit" enctype="multipart/form-data" id="myForm">
    <div class="row align-items-center zoom90">
        <div class="col">
            <h1 class="h4 mb-2 font-weight-bold text-gray-800"><i class="fas fa-briefcase-medical"></i> New Medical Request #{{ $nextID }}</h1>
            <p class="mb-4"><i>Please fill all the blank fields correctly to maintain the success of submission.</i></p>
        </div>
        <div class="col-auto">
            <button class="btn btn-md btn-primary shadow-sm" id="showConfirmation" type="button">+ Submit Request</button>
        </div>
    </div>

        {{ csrf_field() }}


    <div class="row zoom90">
        <!-- Area Chart -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-dark">Medical Reimbursement Detail</h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group" id="medicalType">
                                        <label>Request Type <span class="text-danger">*</span>:</label><br />
                                        <select class="form-control" name="medicalType" required>
                                            <option value="Others" disabled selected>Select a type</option>
                                            @foreach($medicalType as $mt)
                                            <option value="{{ $mt->name_type }}">{{ $mt->name_type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="comment">Notes <span class="text-danger">*</span>:</label>
                                        <textarea class="form-control" id="comment" rows="2" name="notes" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Payment Method <span class="text-danger">*</span>:</label><br />
                                    <label class="col-md-5">
                                        <input class="form-radio-input" type="radio" name="payment_method" value="Cash" checked="">
                                        <span class="form-radio-sign">Cash</span>
                                    </label>
                                    <label class="col-md-6">
                                        <input class="form-radio-input" type="radio" name="payment_method" value="Transfer Bank">
                                        <span class="form-radio-sign">Transfer Bank</span>
                                    </label>
                                </div>
                                <div class="col-md-12" id="accountNumberField" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h6 class="m-0 font-weight-bold text-dark" id="judul">Your Account Number : {{ Auth::user()->users_detail->usr_bank_account }} ({{ Auth::user()->users_detail->usr_bank_name }})</h6>
                                        </div><br>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @php
            use Carbon\Carbon;
        @endphp
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold @role('freelancer') text-success @else text-dark @endrole">Medical Balance</h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <table class="table table-borderless table-sm" width="100%" cellspacing="0">
                        <tr>
                            <th>Initial Balance</th>
                            <td style="text-align: start; font-weight:500">
                                : IDR <span class="masked-value mr-4">************</span>
                                <span class="actual-value mr-4" style="display: none;">{{ Auth::user()->medicalBalance->initial_balance }}</span>
                                <i class="fas fa-eye toggle-visibility" style="cursor: pointer;"></i>
                            </td>
                        </tr>
                        <tr>
                            <th width="250px">Remaining Balance</th>
                            <td style="text-align: start;">
                                : IDR <span class="masked-value mr-4">************</span>
                                <span class="actual-value mr-4" style="display: none;">{{ Auth::user()->medicalBalance->medical_balance }}</span>
                                <i class="fas fa-eye toggle-visibility" style="cursor: pointer;"></i>
                            </td>
                        </tr>
                        <tr>
                            <th>Used Amount</th>
                            <td style="text-align: start; font-weight:500">
                                : IDR <span class="masked-value mr-4">************</span>
                                <span class="actual-value mr-4" style="display: none;">{{ Auth::user()->medicalBalance->medical_deducted }}</span>
                                <i class="fas fa-eye toggle-visibility" style="cursor: pointer;"></i>
                            </td>
                        </tr>
                        <tr>
                            <th>Expired on</th>
                            <td style="text-align: start; font-weight:500">
                                : <span class="font-weight-bold">{{ Carbon::parse(Auth::user()->medicalBalance->expiration)->format('d-M-Y') }}</span>
                            </td>
                        </tr>
                    </table>
                    <span class="text-danger">
                        Please read the company regulation for medical reimbursements!
                        <a href="#" data-toggle="modal" data-target="#additionalRulesModal">Click Here</a>
                    </span>
                </div>
            </div>
        </div>
        <!-- Area Chart -->
            <div class="col-xl-12 col-lg-12">
                <div class="card shadow mb-4">
                    <!-- Card Header - Dropdown -->
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-dark" id="judul">Receipt & Amount</h6>
                        <div class="text-right">
                            <div class="btn-group">
                                <button class="btn btn-danger btn-sm" type="button" id="undoButton" style="display: none; margin-right: 10px;"><i class="fas fa-fw fa-trash-alt"></i></button>
                                <input class="btn btn-primary btn-sm" type="button" id="copyButton" value="Add New Item">
                                </div>
                        </div>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body p-2">
                        <div class="col-md-12 p-0">
                            <div class="row m-0">
                                <div class="col-md-5 d-flex justify-content-between">
                                    <div class="row w-100">
                                        <div class="col-md-9 p-0">
                                        </div>
                                        <div class="col-md-3 p-0">
                                            <div class="text-right">
                                                <button class="btn btn-danger btn-sm" type="button" id="undoButton" style="display:none; margin-left: 35px;">
                                                    <i class="fas fa-fw fa-trash-alt"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 p-0">
                                <div class="row m-0" id="targetContainer">
                                    <div class="col-md-4 mt-2 p-1" id="originalForm">
                                        <div class="container p-0">
                                            <div class="card" style="border: 1px solid grey;">
                                                <div class="card-header bg-light p-2">
                                                    <h5 class="text-center m-0">Medical Receipt</h5>
                                                </div>
                                                <div class="card-body p-2">
                                                    <div class="row m-0">
                                                        <div class="col-md-12 p-1">
                                                            <div class="form-group mb-2">
                                                                <label for="receipt" class="m-0">Upload Receipt <span class="text-danger">*</span>:</label>
                                                                <input type="file" accept="image/*" onchange="loadFile(event)" class="file-input form-control" id="receipt" name="receipt[]" multiple required>
                                                                <img id="output" class="mt-2" width="100%" height="200"/>
                                                            </div>
                                                            <div class="form-group mb-2">
                                                                <label for="expiration" class="m-0">Receipt Date <span class="text-danger">*</span>:</label>
                                                                <input type="date" class="form-control" name="expiration[]" id="expiration" required>
                                                            </div>
                                                            <div class="form-group mb-2">
                                                                <label for="description" class="m-0">Description <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control" name="description[]" id="description" required>
                                                            </div>
                                                            <div class="form-group mb-2">
                                                                <label for="amount" class="m-0">Total Expenses <span class="text-danger">*</span>:</label>
                                                                <div class="input-group">
                                                                    <div class="input-group-prepend">
                                                                        <div class="input-group-text p-1">IDR</div>
                                                                    </div>
                                                                    <input type="text" class="form-control p-1" id="amount" name="amount[]" oninput="formatAmount(this)" placeholder="Total Expenses" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <br>
    <div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Confirm Submission</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to submit this request?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmSubmit">Confirm</button>
                </div>
            </div>
        </div>
    </div>
</form>
<div class="modal fade" id="additionalRulesModal" tabindex="-1" aria-labelledby="additionalRulesModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="additionalRulesModalLabel">Medical Reimbursement Regulations</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="additionalRulesContent">
                <h6 class="h6 mb-2 font-weight-bold text-gray-800">General Guidelines</h6>
                <ul class="ml-4">
                    <li>All reimbursement requests must comply with company policies and applicable laws.</li>
                    <li>Employees are responsible for accurately documenting all expenses with detailed receipts.</li>
                    <li>Medical reimbursements will only be provided for eligible medical expenses as defined by the company.</li>
                    <li>Medical expenses must be incurred during the employee's active employment period.</li>
                </ul>

                <h6 class="h6 mb-2 font-weight-bold text-gray-800">Eligible Medical Expenses</h6>
                <ul class="ml-4">
                    <li>Doctor consultations and medical treatments.</li>
                    <li>Prescription medications.</li>
                    <li>Medical tests and procedures prescribed by a licensed medical professional.</li>
                    <li>Hospitalization expenses.</li>
                    <li>Health insurance premiums (if applicable).</li>
                </ul>

                <h6 class="h6 mb-2 font-weight-bold text-gray-800">Submission Process</h6>
                <ul class="ml-4">
                    <li>Complete the medical reimbursement claim form with accurate and complete information.</li>
                    <li>Attach all necessary receipts and supporting documentation, including prescriptions and medical reports.</li>
                    <li>Submit the reimbursement request to the HR department for initial review.</li>
                    <li>Ensure that the reimbursement request is approved by the appropriate supervisor or manager.</li>
                    <li class="text-danger">
                        Submit the hardcopy of the receipts and supporting documents to the Finance Department within 30 days of the expense date.
                    </li>
                    <li class="text-danger">
                        Payment will be made within 30 days after approval and receipt submission to the Finance Department.
                    </li>
                </ol>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script src="{{ asset('js/medical-reimbursement.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleVisibilityButtons = document.querySelectorAll('.toggle-visibility');

    toggleVisibilityButtons.forEach(button => {
        button.addEventListener('click', function() {
            const maskedValue = this.previousElementSibling.previousElementSibling;
            const actualValue = this.previousElementSibling;

            if (maskedValue.style.display === 'none') {
                maskedValue.style.display = 'inline';
                actualValue.style.display = 'none';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            } else {
                maskedValue.style.display = 'none';
                actualValue.style.display = 'inline';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            }
        });
    });
});

</script>
@endsection
