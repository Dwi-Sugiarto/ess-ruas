@extends('layouts.main')

@section('active-user')
active font-weight-bold
@endsection

@section('show-user')
show
@endsection

@section('manage-users')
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

{{-- Validation error messages --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if ($message = Session::get('warning'))
<div class="alert alert-warning alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{{ $message }}</strong>
</div>
@endif
<form method="POST" action="/users/store" enctype="multipart/form-data">
    @csrf
    <div id="step1" class="step">
        <div class="d-sm-flex align-items-center zoom90 justify-content-between mb-4">
            <h4 class="h4 mb-0 font-weight-bold text-gray-800"><i class="fas fa-user-plus"></i>&nbsp; User Registration</h4>
            <div class="d-sm-flex justify-content-end ">
                <a href="/manage/users" class="btn btn-secondary mr-2"><i class="fas fa-backward"></i>&nbsp; Back</a>
                <button type="submit" class="btn btn-primary" id="submitBtn"><i class="fas fa-save"></i> Submit</button>
            </div>
        </div>
        <div class="row zoom90">
         <!-- Area Chart -->
            <div class="col-xl-4 col-lg-4">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card shadow mb-4">
                            <!-- Card Header - Dropdown -->
                            <div class="dropdown">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-dark">Profile Picture</h6>
                                </div>
                                    <!-- Card Body -->
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <div class="d-flex align-items-top justify-content-center text-center">
                                            <label for="file-upload" style="cursor: pointer;">
                                                <img id="image-preview" src="{{ asset('img/default-img.png') }}" style="height: 150px; width: 150px; border-radius: 15px; border: 2px solid #8d8d8d;" class="card-img shadow" alt="..."><br>
                                                <small style="font-size: 10px;"><i><u>Click above to upload image!</u></i></small>
                                            </label>
                                            <input id="file-upload" type="file" name="profile" style="display: none;" accept="image/*" onchange="previewImage(event)">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card shadow mb-4">
                            <!-- Card Header - Dropdown -->
                            <div class="dropdown">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-dark">Employee's Resume</h6>
                                </div>
                                    <!-- Card Body -->
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Emp. CV :</label>
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" id="cv" name="cv" value="" onchange="openFileInIframe('cv', 'cv-label', 'cv-preview')">
                                                        <label class="custom-file-label" for="cv" id="cv-label">Choose file</label>
                                                    </div>
                                                    <iframe id="cv-preview" src="" frameborder="0" class="mt-4" style="display: none; width: 100%; max-height: 400px; margin-top: 10px;"></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header">
                                <span class="text-danger font-weight-bold">User Data Verification</span>
                            </div>
                            <div class="card-body" style="background-color: rgb(247, 247, 247);">
                                <h6 class="h6 mb-2 font-weight-bold text-gray-800">General Guidelines</h6>
                                <ul class="ml-4">
                                    <li>Ensure all user data is accurately updated in accordance with company policies.</li>
                                    <li>Verify and validate user information to maintain data integrity.</li>
                                    <li>Unauthorized modifications to user records are strictly prohibited.</li>
                                    <li>Double-check user details for completeness and correctness before saving changes.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-8 col-lg-8">
                <div class="card shadow mb-4">
                    <!-- Card Header - Dropdown -->
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-dark">Employee Biodata</h6>
                    </div>
                    <ul class="nav nav-tabs zoom90" id="pageTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="page1-tab" data-toggle="tab" href="#page1" role="tab" aria-controls="page1" aria-selected="true"><i class="fas fa-user-circle"></i> Account & Profile Details</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="page3-tab" data-toggle="tab" href="#page3" role="tab" aria-controls="page3" aria-selected="false"><i class="fas fa-university"></i> Identity Card & Bank Account Details</a>
                        </li>
                    </ul>
                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="tab-content" id="pageTabContent">
                            <div class="tab-pane fade show active" id="page1" role="tabpanel" aria-labelledby="page1-tab">
                                <div class="row form-group">
                                    <div class="col col-md-3"><label class=" form-control-label">Emp. ID <span class="text-danger">*</span></label></div>
                                    <div class="col-12 col-md-9"><input type="number" id="employee_id" name="employee_id" placeholder="Employment Number" value="{{ $nextEmpID }}" class="form-control" required></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3">
                                        <label class="form-control-label">User ID <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-12 col-md-9">
                                        <input type="text" id="usr_id" name="usr_id" placeholder="User ID" class="form-control" oninput="validateUserId()" required autocomplete="off"/>
                                        <small id="user_id_help" class="help-block form-text text-danger d-none">
                                            User ID cannot contain numbers, symbols, or spaces! Use an underscore if needed...
                                        </small>
                                        <small id="user_id_taken" class="help-block form-text text-danger d-none">
                                            User ID is already taken!
                                        </small>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="name" class=" form-control-label">Full Name <span class="text-danger">*</span></label></div>
                                    <div class="col-12 col-md-9"><input type="text" id="name" name="name" placeholder="Full Name" class="form-control" required></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="email" class=" form-control-label">E-Mail Address <span class="text-danger">*</span></label></div>
                                    <div class="col-12 col-md-9"><input type="email" id="email" name="email" placeholder="Enter Email" class="form-control" required></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3">
                                        <label for="password" class="form-control-label">Password <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-12 col-md-9">
                                        <div class="input-group">
                                            <input type="password" id="password" name="password" placeholder="Enter Password" class="form-control" oninput="validatePassword()" required autocomplete="new-password"/>
                                            <div class="input-group-append">
                                                <button class="btn btn-default" type="button" onclick="togglePasswordVisibility()">
                                                    <i class="fa fa-eye" id="toggle-password-icon"></i>
                                                </button>
                                                <button class="btn btn-primary" type="button" onclick="generatePassword()">Generate</button>
                                            </div>
                                        </div>
                                        <small id="password_help" class="help-block form-text text-danger d-none">
                                            Password cannot contain spaces!
                                        </small>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_dob" class=" form-control-label">Birth Date </label></div>
                                    <div class="col-12 col-md-9"><input type="date" id="usr_dob" name="usr_dob" class="form-control"></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_birth_place" class=" form-control-label">Birth Place </label></div>
                                    <div class="col-12 col-md-9"><input type="text" id="usr_birth_place" name="usr_birth_place" class="form-control"></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="gender" class=" form-control-label">Gender</label></div>
                                    <div class="col-12 col-md-9">
                                        <select class="form-control" id="gender" name="usr_gender">
                                            <option selected disabled>Choose...</option>
                                            <option value="M">Male</option>
                                            <option value="F">Female</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="religion" class=" form-control-label">Religion</label></div>
                                    <div class="col-12 col-md-9">
                                        <select class="form-control" id="religion" name="usr_religion">
                                            <option selected disabled>Choose...</option>
                                            <option value="Islam">Islam</option>
                                            <option value="Kristen">Kristen Protestan</option>
                                            <option value="Katholik">Kristen Katholik</option>
                                            <option value="Konghucu">Konghucu</option>
                                            <option value="Hindu">Hindu</option>
                                            <option value="Buddha">Buddha</option>
                                            <option value="O">Others</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="merital" class=" form-control-label">Merital Status/label></div>
                                    <div class="col-12 col-md-9">
                                        <select class="form-control" id="merital" name="usr_merital_status">
                                            <option selected disabled>Choose...</option>
                                            <option value="S">Single</option>
                                            <option value="M">Married</option>
                                            <option value="Widow">Widow (Janda)</option>
                                            <option value="Widower">Widower (Duda)</option>
                                            <option value="Divorced">Divorced (Cerai)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_children" class=" form-control-label">Num. of Childrens</label></div>
                                    <div class="col-12 col-md-9"><input type="number" id="usr_children" name="usr_children" class="form-control"></div>
                                </div>
                                <h6 class="h6 m-0 font-weight-bold mt-4 mb-4"><i class="fas fa-map-marker"></i> Contact Information</h6>
                                <hr class="sidebar-divider mb-4">
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_phone_home" class=" form-control-label">Home Number</label></div>
                                    <div class="col-12 col-md-9"><input type="text" id="usr_phone_home" name="usr_phone_home" class="form-control"></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_phone_mobile" class=" form-control-label">Phone Number </label></div>
                                    <div class="col-12 col-md-9"><input type="text" id="usr_phone_mobile" name="usr_phone_mobile" class="form-control"></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_address_city" class=" form-control-label">City</label></div>
                                    <div class="col-12 col-md-9"><input type="text" id="usr_address_city" name="usr_address_city" class="form-control"></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_address_postal" class=" form-control-label">Postal Code </label></div>
                                    <div class="col-12 col-md-9"><input type="text" id="usr_address_postal" name="usr_address_postal" class="form-control"></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_address" class=" form-control-label">Address <span class="text-danger">*</span> </label></div>
                                    <div class="col-12 col-md-9"><textarea type="text" id="usr_address" name="usr_address" class="form-control" required></textarea></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="current_address" class=" form-control-label">Current Address</label></div>
                                    <div class="col-12 col-md-9"><textarea type="text" id="current_address" name="current_address" class="form-control"></textarea></div>
                                </div>
                                <h6 class="h6 m-0 font-weight-bold mt-4 mb-4"><i class="fa fa-user"></i> Users Department & Position</h6>
                                <hr class="sidebar-divider mb-4">
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="department" class=" form-control-label">Department </label></div>
                                    <div class="col-12 col-md-9">
                                        <select class="form-control " id="department" name="department">
                                            <option selected disabled>Choose...</option>
                                            @foreach($dep_data as $depart)
                                            <option value="{{ $depart ->id }}">{{ $depart ->department_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="position" class=" form-control-label">Position <span class="text-danger">*</span></label></div>
                                    <div class="col-12 col-md-9">
                                        <select class="form-control " id="position" name="position" required >
                                            <option selected disabled>Choose...</option>
                                            @foreach($pos_data as $pos)
                                            <option value="{{ $pos ->id }}">{{ $pos ->position_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="user_status" class=" form-control-label">Employment Status </label></div>
                                    <div class="col-12 col-md-9">
                                        <select class="form-control " name="employee_status">
                                            <option selected disabled>Choose...</option>
                                            <option value="Freelance">Freelance</option>
                                            <option value="Probation">Probation</option>
                                            <option value="MT">Management Trainee</option>
                                            <option value="Contract">Contract</option>
                                            <option value="Permanent">Permanent</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="user_status" class=" form-control-label">Account Status</label></div>
                                    <div class="col-12 col-md-9">
                                        <select class="form-control " name="status">
                                            <option selected disabled>Choose...</option>
                                            <option value="Active">Active</option>
                                            <option value="nonActive">Non Active</option>
                                        </select>
                                    </div>
                                </div>
                                <h6 class="h6 m-0 font-weight-bold mt-4 mb-4"><i class="fa fa-user"></i> Contract Status</h6>
                                <hr class="sidebar-divider mb-4">
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="hired_date" class=" form-control-label">Hired Date <span class="text-danger">*</span></label></div>
                                    <div class="col-12 col-md-9"><input type="date" id="hired_date" name="hired_date" class="form-control" required/></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="resignation_date" class=" form-control-label">End of Contract</label></div>
                                    <div class="col-12 col-md-9"><input type="date" id="resignation_date" name="resignation_date" class="form-control"/></div>
                                </div>
                                <h6 class="h6 m-0 font-weight-bold mt-4 mb-4"><i class="fa fa-user"></i> Assign Roles</h6>
                                <hr class="sidebar-divider mb-4">
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="roles" class="form-control-label">Set as</label></div>
                                    <div class="col-12 col-md-9">
                                        <select data-placeholder="Assign roles..." multiple class="standardSelect form-control" id="roles" name="roles[]">
                                            @foreach ($roles as $item)
                                            <option value="{{ $item->id }}" @if($item->role == 'employee') selected @endif>{{ $item->description }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="page3" role="tabpanel" aria-labelledby="page3-tab">
                                <h6 class="h6 m-0 font-weight-bold mb-4"><i class="fa fa-user"></i> Identity Card</h6>
                                <hr class="sidebar-divider mb-4">
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_id_type" class=" form-control-label">Identity Type </label></div>
                                    <div class="col-12 col-md-9">
                                        <select class="form-control" id="usr_id_type" name="usr_id_type">
                                            <option selected disabled>Choose...</option>
                                            <option value="KTP">KTP</option>
                                            <option value="SIM">SIM</option>
                                            <option value="Passport">Passport</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_id_no" class=" form-control-label">Identity Number</label></div>
                                    <div class="col-12 col-md-9"><input type="text" id="usr_id_no" name="usr_id_no" class="form-control"/></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_id_expiration" class=" form-control-label">Identity Expiration</label></div>
                                    <div class="col-12 col-md-9"><input type="date" id="usr_id_expiration" name="usr_id_expiration" class="form-control" value="2999-01-01"/></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_npwp" class=" form-control-label">NPWP</label></div>
                                    <div class="col-12 col-md-9"><input type="text" id="usr_npwp" name="usr_npwp" class="form-control"/></div>
                                </div>
                                <h6 class="h6 m-0 font-weight-bold mt-4 mb-4"><i class="fa fa-user"></i> Bank Account</h6>
                                <hr class="sidebar-divider mb-4">
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="banks" class=" form-control-label">Bank Name</label></div>
                                    <div class="col-12 col-md-9">
                                        <select class="form-control" name="usr_bank_name" id="banks">
                                            <option value="">Choose Bank</option>
                                            @foreach ($bankNames as $bank)
                                                <option value="{{ $bank }}">{{ $bank }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_bank_branch" class=" form-control-label">Bank Branch</label></div>
                                    <div class="col-12 col-md-9"><input type="text" id="usr_bank_branch" name="usr_bank_branch" class="form-control" /></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_bank_account" class=" form-control-label">Bank Account Number</label></div>
                                    <div class="col-12 col-md-9"><input type="text" id="usr_bank_account" name="usr_bank_account" class="form-control" /></div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="usr_bank_account_name" class=" form-control-label">Bank Account Name</label></div>
                                    <div class="col-12 col-md-9"><input type="text" id="usr_bank_account_name" name="usr_bank_account_name" class="form-control"/></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
function openFileInIframe(inputId, labelId, iframeId) {
    var input = document.getElementById(inputId);
    var label = document.getElementById(labelId);
    var iframe = document.getElementById(iframeId);

    if (input.files && input.files[0]) {
        var fileURL = URL.createObjectURL(input.files[0]);

        // Set the iframe src with the file URL
        iframe.src = fileURL;
        iframe.style.display = 'block';

        // Update the label to show the selected file name
        label.innerHTML = input.files[0].name;
    } else {
        // If no file is selected, hide the iframe and reset the label
        iframe.style.display = 'none';
        iframe.src = '';
        label.innerHTML = 'Choose file';
    }
}

function changeFileName(inputId, labelId) {
  var input = document.getElementById(inputId);
  var label = document.getElementById(labelId);
  label.textContent = input.files[0].name;
}


function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('image-preview');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}

function validateUserId() {
    const userIdInput = document.getElementById('usr_id');
    const userIdHelp = document.getElementById('user_id_help');
    const userIdTaken = document.getElementById('user_id_taken');

    // Regex to allow letters and underscores only (no numbers, spaces, or symbols)
    const regex = /^[a-zA-Z_]+$/;

    if (!regex.test(userIdInput.value)) {
        // Show invalid format message
        userIdHelp.classList.remove('d-none');
        userIdInput.classList.add('is-invalid'); // Add red outline
    } else {
        // Hide invalid format message
        userIdHelp.classList.add('d-none');
        userIdInput.classList.remove('is-invalid'); // Remove red outline

        // Check if the User ID is already taken
        checkUserIdAvailability(userIdInput.value);
    }
}

function checkUserIdAvailability(userId) {
    const userIdInput = document.getElementById('user_id');
    const userIdTaken = document.getElementById('user_id_taken');

    // AJAX request to check if the User ID is taken
    fetch(`/check-user-id/${userId}`)
        .then(response => response.json())
        .then(data => {
            if (data.exists) {
                // Show 'User ID is taken' message and add red outline
                userIdTaken.classList.remove('d-none');
                userIdInput.classList.add('is-invalid');
            } else {
                // Hide 'User ID is taken' message and remove red outline
                userIdTaken.classList.add('d-none');
                userIdInput.classList.remove('is-invalid');
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

function generatePassword() {
    const chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()";
    let password = "";
    for (let i = 0; i < 12; i++) {
        const randomIndex = Math.floor(Math.random() * chars.length);
        password += chars[randomIndex];
    }

    // Ensure no spaces are in the generated password
    if (!password.includes(' ')) {
        document.getElementById('password').value = password;
        document.getElementById('password_help').classList.add('d-none'); // Hide the notification
    }
}

function togglePasswordVisibility() {
    const passwordField = document.getElementById('password');
    const togglePasswordIcon = document.getElementById('toggle-password-icon');
    if (passwordField.type === "password") {
        passwordField.type = "text";
        togglePasswordIcon.classList.remove('fa-eye');
        togglePasswordIcon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = "password";
        togglePasswordIcon.classList.remove('fa-eye-slash');
        togglePasswordIcon.classList.add('fa-eye');
    }
}

function validatePassword() {
    const passwordField = document.getElementById('password');
    const passwordHelp = document.getElementById('password_help');

    // Check if the password contains spaces
    if (passwordField.value.includes(' ')) {
        passwordHelp.classList.remove('d-none'); // Show notification
    } else {
        passwordHelp.classList.add('d-none'); // Hide notification
    }
}
</script>
@endsection
