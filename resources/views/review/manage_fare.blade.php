@extends('review.layout')

@section('button-up')
<a class="btn btn-secondary btn-sm shadow-sm mr-2" href="/timesheet/review/fm"><i class="fas fa-solid fa-backward fa-sm text-white-50"></i> Go Back</a>
@endsection

@section('tabs-pane')
<ul class="nav nav-tabs" id="pageTabs" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" id="page1-tab" data-toggle="tab" href="#page1" role="tab" aria-controls="page1" aria-selected="true"><i class="fas fa-map-marker-alt"></i> Locations</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="page2-tab" data-toggle="tab" href="#page2" role="tab" aria-controls="page2" aria-selected="false"><i class="fas fa-user-tag"></i> Project Roles</a>
    </li>
    {{-- <li class="nav-item">
        <a class="nav-link" id="page3-tab" data-toggle="tab" href="#page3" role="tab" aria-controls="page3" aria-selected="false"><i class="fas fa-user-tag"></i> Deduction Fee</a>
    </li> --}}
</ul>
@endsection

@section('body')
<div class="tab-content" id="pageTabContent">
    <div class="tab-pane fade show active" id="page1" role="tabpanel" aria-labelledby="page1-tab">
        <div class="table-responsive">
            <table class="table table-bordered zoom90" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Locations Code</th>
                        <th width='400px'>Description</th>
                        <th>Fare</th>
                        <th width='150px'>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allowanceFare as $allowance)
                        <tr>
                            <td>{{ $allowance->id }}</td>
                            <td>{{ $allowance->location_code }}</td>
                            <td>{{ $allowance->description }}</td>
                            <td>IDR {{ number_format($allowance->fare, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <a data-toggle="modal" data-target="#editAmountModal" data-item-id="{{ $allowance->id }}" class="btn btn-primary btn-sm mr-2 btn-edit">
                                    <i class="fas fa-fw fa-edit"></i> Update
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="tab-pane fade" id="page2" role="tabpanel" aria-labelledby="page2-tab">
        <div class="table-responsive">
            <table class="table table-bordered zoom90" id="dataTableRoles" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th width='80px'>Role Code</th>
                        <th width='450px'>Description</th>
                        <th>Fare</th>
                        <th width='100px'>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($incentiveFare as $incentive)
                        <tr>
                            <td>{{ $incentive->id }}</td>
                            <td>{{ $incentive->role_code }}</td>
                            <td>{{ $incentive->role_name }}</td>
                            <td>IDR {{ number_format($incentive->fare, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <a data-toggle="modal" data-target="#editRoleFareModal" data-item-id="{{ $incentive->id }}" class="btn btn-primary btn-sm mr-2 btn-edit-role-fare">
                                    <i class="fas fa-fw fa-edit"></i> Update
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="editRoleFareModal" tabindex="-1" role="dialog" aria-labelledby="modalPeriod" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom-1">
                <h5 class="modal-title m-0 font-weight-bold text-secondary" id="editAmountModalLabel">Edit Item</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" id="editRoleForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="item_id_role" id="item_id_role" value="">
                <div class="modal-body">
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="role_name">Description :</label>
                                    <textarea class="form-control" name="role_name" id="role_name" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="role_fare">Fare :</label>
                                    <input type="text" class="form-control" name="role_fare" oninput="formatAmount(this)" id="role_fare" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="updateDataRole">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editAmountModal" tabindex="-1" role="dialog" aria-labelledby="modalPeriod" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom-1">
                <h5 class="modal-title m-0 font-weight-bold text-secondary" id="editAmountModalLabel">Edit Item</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" id="editAllowanceForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="item_id_allowance" id="item_id_allowance" value="">
                <div class="modal-body">
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description">Description :</label>
                                    <textarea class="form-control" name="description" id="description" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="amount">Fare :</label>
                                    <input type="text" class="form-control" name="amount" oninput="formatAmount(this)" id="amount" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="updateDataAllowance">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
$(document).on('click', '.btn-edit', function() {
    var itemId = $(this).data('item-id');
    $('#item_id_allowance').val(itemId); // Ensure this is the correct ID

    $.ajax({
        url: '/retrieveProjectLocation/item/' + itemId,
        type: 'GET',
        success: function(response) {
            // Populate the form fields with the received data
            $('#description').val(response.description);
            $('#amount').val(response.fare);
        },
        error: function(response) {
            console.log(response);
        }
    });
});

$(document).on('click', '.btn-edit-role-fare', function() {
    var itemId = $(this).data('item-id');
    $('#item_id_role').val(itemId); // Ensure this is the correct ID

    $.ajax({
        url: '/retrieveProjectRoles/item/' + itemId,
        type: 'GET',
        success: function(response) {
            // Populate the form fields with the received data
            $('#role_name').val(response.role_name);
            $('#role_fare').val(response.fare);
        },
        error: function(response) {
            console.log(response);
        }
    });
});

$(document).on('submit', '#editAllowanceForm', function(event) {
    event.preventDefault();
    var formData = new FormData(this); // Use FormData to include the file
    var itemId = $('#item_id_allowance').val();

    // Make an AJAX request to update the project data
    $.ajax({
        url: '/update-fare-allowance/' + itemId,
        method: 'POST', // Use POST instead of PUT
        data: formData,
        contentType: false, // Important for handling file uploads
        processData: false, // Important for handling file uploads
        success: function(response) {
            // Handle success
            console.log(response);

            // Close the modal
            $('#editAmountModal').modal('hide');
            $('#editAllowanceForm')[0].reset();
            window.location.reload();
        },
        error: function(xhr) {
            // Handle error
            console.log(xhr.responseText);
        }
    });
});

$(document).on('click', '#updateDataAllowance', function() {
    $('#editAllowanceForm').submit(); // Trigger form submission
});

$(document).on('click', '#updateDataRole', function() {
    $('#editRoleForm').submit(); // Trigger form submission
});

$(document).on('submit', '#editRoleForm', function(event) {
    event.preventDefault();
    var formData = new FormData(this); // Use FormData to include the file
    var itemId = $('#item_id_role').val();

    // Make an AJAX request to update the project data
    $.ajax({
        url: '/update-fare-role/' + itemId,
        method: 'POST', // Use POST instead of PUT
        data: formData,
        contentType: false, // Important for handling file uploads
        processData: false, // Important for handling file uploads
        success: function(response) {
            // Handle success
            console.log(response);

            // Close the modal
            $('#editRoleFareModal').modal('hide');
            $('#editRoleForm')[0].reset();
            window.location.reload();
        },
        error: function(xhr) {
            // Handle error
            console.log(xhr.responseText);
        }
    });
});


function formatAmount(input) {
    // Remove non-numeric characters
    let amount = input.value.replace(/[^0-9]/g, '');

    // Add thousands separator (dots) using a regular expression
    amount = amount.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    // Set the formatted value back to the input
    input.value = amount;
}
</script>

<style>
.action{
    width: 40px;
}
</style>
@endsection
