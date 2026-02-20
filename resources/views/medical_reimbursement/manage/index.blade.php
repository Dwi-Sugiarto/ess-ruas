@extends('layouts.main')

@section('active-medical-reimbursement')
active font-weight-bold
@endsection

@section('show-medical-reimbursement')
show
@endsection

@section('medical-balance')
font-weight-bold
@endsection

@section('css-js-if-exist')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker.css" rel="stylesheet"/>
@endsection

@section('content')
<h1 class="h4 mb-2 text-gray-800 font-weight-bold"><i class="fas fa-briefcase-medical"></i> Employee's Medical Balance</h1>
<p class="mb-4">
    Oversee and manage the reimbursement requests submitted by employees.
</p>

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

<form method="GET" action="/medical-reimbursement/manage">
<div class="card shadow mb-4 zoom90">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold" id="judul">Employee Medical Balance</h6>
        <div class="text-right">
            <button class="btn btn-primary btn-sm" type="button" data-toggle="modal" data-target="#balanceModal"><i class="fa fa-plus" aria-hidden="true"></i> Add Balance</button>
        </div>
    </div>
    <div class="card-body">
        <div class="col-md-12 zoom90">
            <div class="row d-flex justify-content-start">
                <div class="col-md-12">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="position_id">Filter by Name:</label>
                                <select name="user_id" class="form-control" id="user_id">
                                    <option value="1">All User</option>
                                    @foreach($user as $us)
                                    <option value="{{ $us->id }}" {{ request('user_id') == $us->id ? 'selected' : '' }}>
                                        {{ $us->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="status">Year:</label>
                                <select name="year" class="form-control" id="year">
                                    {{-- <option value="">All Years</option> --}}
                                    @foreach ($years as $y)
                                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-self-end justify-content-start">
                            <div class="form-group">
                                <div class="align-self-center">
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12"><br>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover " id="dataTableRoles" width="100%" cellspacing="0">
                            <thead class="thead-light">
                                <tr>
                                    {{-- <th class="text-center">
                                        <div class="form-check form-check-inline larger-checkbox">
                                            <input class="form-check-input" type="checkbox" id="checkAll" onclick="toggleCheckboxes()">
                                        </div>
                                    </th> --}}
                                    <th>Emp ID</th>
                                    <th>Name</th>
                                    <th><i>Initial Balance</i></th>
                                    <th>Available Balance</th>
                                    <th>Deducted</th>
                                    <th>Balance Periode</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($medBalance as $mB)
                                <tr>
                                    <td>{{ $mB->user->users_detail->employee_id }}</td>
                                    <td>{{ $mB->user->name }}</td>
                                    <td><i>{{ $mB->initial_balance }}</i></td>
                                    <td>{{ $mB->medical_balance }}</td>
                                    <td>{{ $mB->medical_deducted }}</td>
                                    <td>{{ $mB->periode }}</td>
                                    <td class="text-center col-2">
                                        <a data-toggle="modal" data-target="#editAmountModal" data-item-id="{{ $mB->id }}" class="btn btn-primary btn-sm mr-2 btn-edit text-white"><i class="fas fa-fw fa-edit"></i> Update</a>
                                        <a title="Delete" class="btn btn-danger btn-sm delete-btn-balance text-white" data-id="{{ $mB->id }}">
                                            <i class="fas fa-fw fa-trash justify-content"></i> Delete
                                        </a>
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
</div>
</form>
<div class="modal fade" id="editAmountModal" tabindex="-1" role="dialog" aria-labelledby="modalPeriod" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                <h5 class="modal-title" id="staticBackdropLabel">Update Balance Employee</h5>
                <button type="button" class="close" style="color: white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
			<form method="post" id="editItemForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="item_id" id="item_id" value="">
				<div class="modal-body text-start">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="password">Initial Balance</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1">Rp.</span>
                                </div>
                                <input class="form-control flex" name="initial_balance" id="initial_balance" oninput="formatAmount(this)" required/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password">Available Medical Balance </label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1">Rp.</span>
                                </div>
                                <input class="form-control flex" name="available_balance" id="available_balance" oninput="formatAmount(this)" required/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password">Input Medical Deducted</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1">Rp.</span>
                                </div>
                                <input class="form-control flex" name="deducted_balance" id="deducted_balance"  oninput="formatAmount(this)" required/>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="updateMedicalBalanceDataSubmit">Submit Request</button>
                  </div>
			</form>
		</div>
	</div>
</div>
{{-- Modal Add Balance --}}
<form method="POST" action="/medical-reimbursement/manage/add_balance" enctype="multipart/form-data" >
@csrf
    <div class="modal fade" id="balanceModal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="balanceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                    <h5 class="modal-title" id="staticBackdropLabel">Add Balance For Employee</h5>
                    <button type="button" class="close" style="color: white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-start">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="position_id">Name Employee:</label>
                            <select name="input_user_id" class="form-control" id="user_id" required>
                                <option value="">Choose..</option>
                                @foreach($user as $us)
                                <option value="{{ $us->id }}">{{ $us->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="password">Initial Balance</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1">Rp.</span>
                                </div>
                                <input class="form-control flex" name="initial_balance" id="input_remaining" placeholder="Remaining..." oninput="formatAmount(this)" required/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password">Available Medical Balance </label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1">Rp.</span>
                                </div>
                                <input class="form-control flex" name="input_balance" id="input_balance" placeholder="Balance..." oninput="formatAmount(this)" required/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password">Input Medical Deducted</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1">Rp.</span>
                                </div>
                                <input class="form-control flex" name="input_deducted" id="input_deducted" placeholder="Deducted..."  oninput="formatAmount(this)" required/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="periode">Periode:</label>
                                    <input type="text" class="form-control from" name="input_periode" id="input_periode" autocomplete="off" placeholder="YYYY"/>
                                </div>
                            </div>
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">Expiration :</label>
                                    <input class="form-control" type="date"  name="input_expiration" id="expiration" value="" required/>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i> Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-save"></i> Submit</button>
                    {{-- <input type="submit" class="btn btn-primary btn-sm" value="Yes Im Sure" id="btn-submit"> --}}
                </div>
            </div>
        </div>
    </div>
</form>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function toggleCheckboxes() {
    var checkboxes = document.getElementsByClassName('data-checkbox');
    var checkAllCheckbox = document.getElementById('checkAll');

    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = checkAllCheckbox.checked;
    }
}

function formatAmount(input) {
  // Mengambil nilai input
  let amount = input.value;

  // Menghapus karakter selain angka
  amount = amount.replace(/\D/g, '');

  // Menambahkan pemisah ribuan setiap 3 angka
  amount = amount.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

  // Memperbarui nilai input dengan format terbaru
  input.value = amount;
}
// Fungsi untuk menangani tindakan klik pada tombol delete
$(document).on('click', '.delete-btn-balance', function(e) {
    e.preventDefault();

    // Mengambil id dari data yang akan dihapus
    var id = $(this).data('id');

    // Konfirmasi pengguna sebelum menghapus data
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Lakukan pemanggilan Ajax untuk menghapus data
            $.ajax({
                url: '/medical-reimbursement/manage/delete/' + id,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    // Tampilkan SweetAlert jika penghapusan berhasil
                    Swal.fire(
                        'Deleted!',
                        'Your data has been deleted.',
                        'success'
                    ).then((result) => {
                        // Muat ulang halaman setelah penghapusan data
                        window.location.reload();
                    });
                },
                error: function(xhr) {
                    // Ambil pesan kesalahan dari respons server
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Failed to delete data.';

                    // Tampilkan pesan kesalahan dengan menggunakan SweetAlert
                    Swal.fire(
                        'Error!',
                        errorMessage,
                        'error'
                    );
                }
            });
        }
    });
});

$('.from').datepicker({
    format: "yyyy",
    autoclose: true,
    minViewMode: "years"
});

const label = document.getElementById("receipt-label");

$(document).on('click', '.btn-edit', function() {
    var Id = $(this).data('item-id');
    $('#item_id').val(Id);

    $.ajax({
        url: '/retrieveMedicalBalanceData/' + Id,
        method: 'GET',
        success: function(response) {
            // Populate the form fields with the received data
            $('#initial_balance').val(response.initial_balance);
            $('#available_balance').val(response.medical_balance);
            $('#deducted_balance').val(response.medical_deducted);
            label.innerText = response.receipt_file;
        },
        error: function(xhr) {
            // Handle error
            console.log(xhr.responseText);
        }
    });
});

$(document).on('click', '#updateMedicalBalanceDataSubmit', function() {
    var formData = new FormData($('#editItemForm')[0]); // Use FormData to include the file
    var itemId = $('#item_id').val();

    // Make an AJAX request to update the project data
    $.ajax({
        url: '/medical-reimbursement/manage-balance/update/' + itemId,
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
</script>

@endsection
