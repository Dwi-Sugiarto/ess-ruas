@extends('layouts.main')

@section('active-project')
active font-weight-bold
@endsection

@section('show-project')
show
@endsection

@section('project-list')
font-weight-bold
@endsection

@section('content')
<h1 class="h4 mb-2 zoom90 text-gray-800 font-weight-bold"><i class="fas fa-network-wired"></i> Project Organization</h1>
<p class="mb-4">This section displays the projects from various clients.</p>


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
<div class="card shadow mb-4 zoom90">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold" id="judul">Projects Organization</h6>
        <div class="text-right">
            <a data-toggle="modal" data-target="#addModal" class="text-white d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> New Project</a>
        </div>
    </div>
    <ul class="nav nav-tabs" id="pageTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="page1-tab" data-toggle="tab" href="#page1" role="tab" aria-controls="page1" aria-selected="true"><i class="fas fa-list"></i> Project List</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="page2-tab" data-toggle="tab" href="#page2" role="tab" aria-controls="page2" aria-selected="false"><i class="fas fa-user-tie"></i> Clients</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="page3-tab" data-toggle="tab" href="#page3" role="tab" aria-controls="page3" aria-selected="false"><i class="fas fa-map-marker-alt"></i> Locations</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="page4-tab" data-toggle="tab" href="#page4" role="tab" aria-controls="page3" aria-selected="false"><i class="fas fa-user-tag"></i> Project Roles</a>
        </li>
    </ul>
    <div class="card-body">
        <div class="tab-content" id="pageTabContent">
            <div class="tab-pane fade show active" id="page1" role="tabpanel" aria-labelledby="page1-tab">
                <div class="table-responsive">
                    <table class="table table-bordered zoom90" id="dataTableProject" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Project Code</th>
                                <th>Project Name</th>
                                <th>Client Name</th>
                                <th>Periode Start</th>
                                <th>Periode End</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projects as $project)
                            <tr>
                                <td>{{ $project->id }}</td>
                                <td>{{ $project->project_code}}</td>
                                <td><span class="long-text">{{ $project->project_name}}</span></td>
                                <td>{{ $project->client->client_name}}</td>
                                <td>{{ $project->periode_start}}</td>
                                <td>{{ $project->periode_end}}</td>
                                <td class="text-center"><a class="btn btn-primary btn-sm" href="/project_list/view/details/{{$project->id}}"><i class='fas fa-fw fa-eye'></i> View</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="tab-pane fade" id="page2" role="tabpanel" aria-labelledby="page2-tab">
                <form id="new-client-form" method="post">
                    @csrf
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="email">Client Name :</label>
                                    <input type="text" class="form-control" name="client_name">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="email">Alias :</label>
                                    <input type="text" class="form-control" name="alias">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="password">Address :</label>
                                    <input type="text" class="form-control" name="address">
                                </div>
                            </div>
                            <div class="col-md-1 d-flex justify-content-center align-items-end">
                                <div class="form-group">
                                    <button type="button" id="save-client-entry" class="btn btn-primary">Insert</button>
                                </div>
                            </div>
                            <div class="col-md-12"><br>
                                <div class="alert alert-success alert-success-saving" role="alert" style="display: none;">
                                    Your entry has been saved successfully.
                                </div>
                                <div class="alert alert-danger" role="alert" style="display: none;">
                                    An error occurred while saving your entry. Please try again.
                                </div>
                                <div class="alert alert-danger alert-success-delete" role="alert" style="display: none;">
                                    Client has been deleted successfully.
                                </div>
                                <div class="alert alert-danger alert-danger-delete" role="alert" style="display: none;">
                                    An error occurred while saving your entry. Please try again.
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="listClients" width="100%" cellspacing="0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>No</th>
                                                <th>Client Name</th>
                                                <th>Alias</th>
                                                <th width='400px'>Address</th>
                                                <th width='150px'>Action</th>
                                            </tr>
                                        <tbody>
                                            @foreach($clients as $client)
                                                <tr>
                                                    <td>{{ $client->id }}</td>
                                                    <td>{{ $client->client_name }}</td>
                                                    <td>{{ $client->alias }}</td>
                                                    <td>{{ $client->address }}</td>
                                                    <td class="text-center">
                                                        <a data-toggle="modal" data-target="#editClientModal" data-item-id="{{ $client->id }}" class="btn btn-primary btn-sm mr-2 btn-edit-client text-white">
                                                            <i class="fas fa-fw fa-edit"></i> Update
                                                        </a>
                                                        {{-- <a class="btn-sm btn btn-danger delete-btn-location" data-id="{{ $allowance->id }}">Delete</a> --}}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="tab-pane fade" id="page3" role="tabpanel" aria-labelledby="page3-tab">
                <form id="new-location-form" method="post">
                    @csrf
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="email">Location Code :</label>
                                    <input type="text" class="form-control" name="loc_code">
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="password">Description :</label>
                                    <input type="text" class="form-control" name="loc_desc">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="password">Fare :</label>
                                    <input type="text" class="form-control" name="loc_fare">
                                </div>
                            </div>
                            <div class="col-md-1 d-flex justify-content-center align-items-end">
                                <div class="form-group">
                                    <button type="button" id="save-location-entry" class="btn btn-primary">Insert</button>
                                </div>
                            </div>
                            <div class="col-md-12"><br>
                                <div class="alert alert-success alert-success-saving" role="alert" style="display: none;">
                                    Your entry has been saved successfully.
                                </div>
                                <div class="alert alert-danger" role="alert" style="display: none;">
                                    An error occurred while saving your entry. Please try again.
                                </div>
                                <div class="alert alert-danger alert-success-delete" role="alert" style="display: none;">
                                    Location has been deleted successfully.
                                </div>
                                <div class="alert alert-danger alert-danger-delete" role="alert" style="display: none;">
                                    An error occurred while fetching your entries. Please try again.
                                </div>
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
                                                        <a data-toggle="modal" data-target="#editAmountModal" data-item-id="{{ $allowance->id }}" class="btn btn-primary btn-sm mr-2 btn-edit text-white">
                                                            <i class="fas fa-fw fa-edit"></i> Update
                                                        </a>
                                                        {{-- <a class="btn-sm btn btn-danger delete-btn-location" data-id="{{ $allowance->id }}">Delete</a> --}}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="tab-pane fade" id="page4" role="tabpanel" aria-labelledby="page4-tab">
                <form id="new-project-roles-form" method="post">
                    @csrf
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="email">Role Code :</label>
                                            <input type="text" class="form-control" name="role_code">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="password">Description :</label>
                                            <input type="text" class="form-control" name="role_desc">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="password">Fare :</label>
                                            <input type="text" class="form-control" name="role_fare">
                                        </div>
                                    </div>
                                    <div class="col-md-1 d-flex justify-content-center align-items-end">
                                        <div class="form-group">
                                            <button type="button" id="save-project-roles-entry" class="btn btn-primary">Insert</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12"><br>
                                <div class="alert alert-success alert-success-saving" role="alert" style="display: none;">
                                    Your entry has been saved successfully.
                                </div>
                                <div class="alert alert-danger" role="alert" style="display: none;">
                                    An error occurred while saving your entry. Please try again.
                                </div>
                                <div class="alert alert-danger alert-success-delete" role="alert" style="display: none;">
                                    Your entry has been delete successfully.
                                </div>
                                <div class="alert alert-danger alert-danger-delete" role="alert" style="display: none;">
                                    An error occurred while saving your entry. Please try again.
                                </div>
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
                                                        <a data-toggle="modal" data-target="#editRoleFareModal" data-item-id="{{ $incentive->id }}" class="btn btn-primary btn-sm mr-2 btn-edit-role-fare text-white">
                                                            <i class="fas fa-fw fa-edit"></i> Update
                                                        </a>
                                                        {{-- <a class="btn-sm btn btn-danger deleteRole" data-id="{{ $incentive->id }}">Delete</a> --}}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div>
    <div class="text-right">
        <a href="{{ route('export.project.organization') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-file-export"></i> Export Data</a>
    </div>
</div>
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="modalSign" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Create New Project</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form action="/project_list/new" method="post">
                @csrf
				<div class="modal-body" style="">
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Project Code :</label>
                                            <input type="text" class="form-control" name="p_code">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password">Project Name :</label>
                                            <input type="text" class="form-control" name="p_name">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Client :</label>
                                    <select class="form-control" id="update_location" name="p_client" required>
                                        @foreach($clients as $client)
                                        <option value="{{$client->id}}">{{ $client->client_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Location :</label>
                                    <select class="form-control js-example-basic-multiple" style="width: 100%;" name="p_location[]" multiple="multiple">
                                        @foreach($locations as $location)
                                            <option value="{{$location->id}}">{{ $location->description}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Address :</label>
                                    <textarea type="text" class="form-control" name="address" required></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">From :</label>
                                            <input type="date" class="form-control" name="from">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password">To :</label>
                                            <input type="date" class="form-control" name="to">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
				    </div>
                </div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                  </div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="editRoleFareModal" tabindex="-1" role="dialog" aria-labelledby="modalPeriod" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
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
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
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


<div class="modal fade" id="editClientModal" tabindex="-1" role="dialog" aria-labelledby="modalPeriod" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                <h5 class="modal-title m-0 font-weight-bold text-secondary" id="editAmountModalLabel">Edit Client Data</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" id="editClientForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="item_id_client" id="item_id_client" value="">
                <div class="modal-body">
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="clientName">Client Name :</label>
                                    <textarea class="form-control" rows="1" name="clientName" id="clientName" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="alias">Alias :</label>
                                    <input class="form-control" name="alias" id="alias" required>
                                </div>
                                <div class="form-group">
                                    <label for="amount">Address :</label>
                                    <textarea class="form-control" rows="3" name="address" id="address" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="updateDataClient">Submit Request</button>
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

$(document).on('click', '.btn-edit-client', function() {
    var itemId = $(this).data('item-id');
    $('#item_id_client').val(itemId); // Ensure this is the correct ID

    $.ajax({
        url: '/retrieveClient/item/' + itemId,
        type: 'GET',
        success: function(response) {
            // Populate the form fields with the received data
            $('#clientName').val(response.client_name);
            $('#alias').val(response.alias);
            $('#address').val(response.address);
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


$(document).on('submit', '#editClientForm', function(event) {
    event.preventDefault();
    var formData = new FormData(this); // Use FormData to include the file
    var itemId = $('#item_id_client').val();

    // Make an AJAX request to update the project data
    $.ajax({
        url: '/update-client-data/' + itemId,
        method: 'POST', // Use POST instead of PUT
        data: formData,
        contentType: false, // Important for handling file uploads
        processData: false, // Important for handling file uploads
        success: function(response) {
            // Handle success
            console.log(response);

            // Close the modal
            $('#editClientModal').modal('hide');
            $('#editClientForm')[0].reset();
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

$(document).on('click', '#updateDataClient', function() {
    $('#editClientForm').submit(); // Trigger form submission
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
    width: 200px;
}
</style>

<script>
$(document).ready(function() {
    $('.js-example-basic-multiple').select2({
        width: 'resolve',
        dropdownAutoWidth: 'false' // need to override the changed default
    });
fetchClients();
fetchLocations();
fetchProjectRoles();
});
</script>
@endsection

@section('javascript')
<script src="{{ asset('js/project.js') }}"></script>
@endsection
