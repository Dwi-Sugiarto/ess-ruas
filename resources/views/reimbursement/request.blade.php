@extends('layouts.main')

@section('active-reimbursement')
active font-weight-bold
@endsection

@section('show-reimbursement')
show
@endsection

@section('reimbursement-entry')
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
<form method="post" action="/reimbursement/create/submit" enctype="multipart/form-data" id="myForm">
    <div class="row align-items-center zoom90">
        <div class="col">
            <h1 class="h4 mb-2 font-weight-bold text-gray-800"><i class="fas fa-hand-holding-usd"></i> New Reimbursement Request #{{ $nextID }}</h1>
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
                    <h6 class="m-0 font-weight-bold">Reimbursement Detail</h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12 mb-4">
                                    <label>Type of Reimbursement <span class="text-danger">*</span>:</label><br />
                                    <label class="col-md-4">
                                        <input class="form-radio-input" type="radio" name="type_reimburse" id="projectRadio" value="Project" checked="">
                                        <span class="form-radio-sign">Project</span>
                                    </label>
                                    <label class="col-md-4">
                                        <input class="form-radio-input" type="radio" name="type_reimburse" id="othersRadio" value="Others">
                                        <span class="form-radio-sign">Non-Project</span>
                                    </label>
                                    <label class="col-md-3">
                                        <input class="form-radio-input" type="radio" name="type_reimburse" id="salesRadio" value="Project">
                                        <span class="form-radio-sign">Sales</span>
                                    </label>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group" id="projectSelect">
                                        <select class="form-control" name="project" required>
                                            <option value="Others" disabled selected>Select a type</option>
                                            <optgroup label="Your Projects" id="project">
                                                @if ($getProject->isEmpty())
                                                    <option disabled><i>No Project Assigned</i></option>
                                                @else
                                                    @foreach($getProject as $assignment)
                                                        <option value="{{ $assignment->company_project?->id }}">
                                                            {{ $assignment->company_project?->project_name ?? 'No Project Name' }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </optgroup>
                                            <optgroup label="Others" style="display: none;" id="reimbursementType">
                                                <option value="Travel Reimbursement">Travel Reimbursement</option>
                                                <option value="Expense Reimbursement">Expense Reimbursement</option>
                                                <option value="Mileage Reimbursement">Mileage Reimbursement</option>
                                                <option value="Cell Phone Reimbursement">Cell Phone Reimbursement</option>
                                                <option value="Sales & Marketing Reimbursement">Sales & Marketing Reimbursement</option>
                                                <option value="Eksternal">Eksternal Reimbursement</option>
                                                <option value="Others Reimbursement">Others</option>
                                            </optgroup>
                                            <optgroup label="Sales Opty" style="display: none;" id="salesOpty">
                                                @if ($salesOpty->isEmpty())
                                                    <option disabled><i>No Opty Available</i></option>
                                                @else
                                                    @foreach($salesOpty as $opty)
                                                        <option value="{{ $opty->description }}">{{ $opty->description }}</option>
                                                    @endforeach
                                                @endif
                                            </optgroup>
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
                                        <div class="col-md-12"><br>
                                            <h6 class="m-0 font-weight-bold" id="judul">Your Account Number : {{ Auth::user()->users_detail->usr_bank_account }} ({{ Auth::user()->users_detail->usr_bank_name }})</h6>
                                            {{-- <div class="form-group">
                                                <label for="email">Account Number :</label>
                                                <input type="text" class="form-control" name="account_no" id="accountNo" value="{{ Auth::user()->users_detail->usr_bank_name }} : {{ Auth::user()->users_detail->usr_bank_account }}" readonly>
                                            </div> --}}
                                        </div>
                                        {{-- <div class="col-md-2 d-flex align-items-end">
                                            <div class="form-group">
                                                <button type="button" id="editButton" class="btn btn-primary">Edit</button>
                                            </div>
                                        </div>--}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            {{-- <div class="form-group" style="display: none;" id="reqApproval">
                                <label for="password">Request Approval To <span class="text-danger">*</span>:</label>
                                <select class="form-control" id="approver" name="approver">
                                    <option value="" disabled selected>Select Division...</option>
                                    @foreach($approver as $app)
                                        <option value="{{$app->group_id}}">{{ $app->user->name}}</option>
                                    @endforeach
                                </select>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <span class="font-weight-bold">Reimbursement Policy</span>
                </div>
                <div class="card-body rules" style="background-color: rgb(247, 247, 247);">
                    <h6 class="h6 mb-2 font-weight-bold text-gray-800">General Guidelines</h6>
                    <ul class="ml-4">
                        <li>All reimbursement requests must comply with company policies.</li>
                        <li>Employees are responsible for accurately documenting all expenses.</li>
                        <li>Reimbursements will only be provided for approved business-related expenses.</li>
                    </ul>

                    <h6 class="h6 mb-2 font-weight-bold text-gray-800">Submission Process</h6>
                    <ol class="ml-4">
                        <li>Attach all necessary receipts and supporting documentation.</li>
                        <li>Submit the reimbursement request to the appropriate supervisor or manager for approval.</li>
                        <li>Hardcopy of the receipt must be given to finance within 2 weeks</li>
                        <li class="text-danger">
                            Payment will be made 14 days after approval and receipt submission to the Finance Department
                            <a href="#" data-toggle="modal" data-target="#additionalRulesModal">Read More.</a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <!-- Area Chart -->
            <div class="col-xl-12 col-lg-12">
                <div class="card shadow mb-4">
                    <!-- Card Header - Dropdown -->
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold" id="judul">Receipt & Amount</h6>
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
                                                    <h5 class="text-center m-0">Receipt</h5>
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
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                <h5 class="modal-title" id="additionalRulesModalLabel">Additional Rules</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="additionalRulesContent">
                <h6 class="h6 mb-2 font-weight-bold text-gray-800">General Guidelines</h6>
                <ul class="ml-4">
                    <li>All reimbursement requests must comply with company policies.</li>
                    <li>Employees are responsible for accurately documenting all expenses.</li>
                    <li>Reimbursements will only be provided for approved business-related expenses.</li>
                </ul>

                <h6 class="h6 mb-2 font-weight-bold text-gray-800">Submission Process</h6>
                <ol class="ml-4">
                    <li>Attach all necessary receipts and supporting documentation.</li>
                    <li>Submit the reimbursement request to the appropriate supervisor or manager for approval.</li>
                    <li>Hardcopy of the receipt must be given to finance within 2 weeks</li>
                    <li class="text-danger">
                        Payment will be made 14 days after approval and receipt submission to the Finance Department.
                    </li>
                    <li>Reimbursement will take 2 weeks or more.</li>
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
<script src="{{ asset('js/reimburse.js') }}"></script>
@endsection
