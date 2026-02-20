@extends('layouts.main')

@section('myprofile')
active font-weight-bold
@endsection

@section('content')
@if (session('status'))
<div class="alert alert-success alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{{ session('status') }}</strong>
</div>
@endif
@error('email')
<div class="alert alert-danger alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{{ $message }}</strong>
</div>
@enderror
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

<div class="animated fadeIn zoom90">
    <div class="row">
        <div class="col-lg-8">
            <section class="card">
                <div class="twt-feed bg-login" style="background-image: url('{{ asset('img/soho-greyscale.png') }}');">
                    <div class="corner-ribon black-ribon">
                        {{-- <i class="fa fa-twitter"></i> --}}
                    </div>

                    <div class="media ml-4">
                        <a href="#">
                            <img class="align-self-center rounded-circle mr-3" style="width:85px; height:85px;" alt="" @if(Auth::user()->users_detail->profile_pic) src="{{ url('/images_storage/'.Auth::user()->users_detail->profile_pic) }}" @else src="{{ asset('img/PC-01A.png') }}" @endif>
                        </a>
                        <div class="media-body">
                            <h2 class="text-white display-6">{{ Auth::user()->name }}</h2>
                            <p class="text-light">{{ Auth::user()->users_detail->position->position_name }}</p>
                        </div>
                    </div>
                </div>
                <div class="row mt-4 mb-2 text-center">
                    <div class="col-md-4">
                        <a href="#" type="button" data-toggle="modal" data-target="#changePicture" id="changePictureButton"><i class="fas fa-images"></i> Change Picture</a>
                    </div>
                    <div class="col-md-4">
                        <a type="button" data-toggle="modal" data-target="#changePass" id="manButton" href="#"><i class="menu-icon fa fa-lock"></i> Change Password</a>
                    </div>
                    <div class="col-md-4">
                        <a type="button" data-toggle="modal" data-target="#cvModal" id="cvButton" href="#"><i class="fas fa-file"></i> Upload Your CV </a>
                    </div>
                </div>
                <hr>
                <div class="twt-write ml-4 mt-1 col-sm-12">
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th style="padding-left: 0;" class="m-0 font-weight-bold h5" colspan="2">Employment Information</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="table-sm">
                                <td>Employee ID</td>
                                <td>: {{ Auth::user()->users_detail->employee_id }}</td>
                            </tr>
                            <tr class="table-sm">
                                <td style="width: 180px;">Department</td>
                                <td style="width: 300px;">: @if($user_info->users_detail->department_id)
                                        {{ $user_info->users_detail->department->department_name }}
                                    @endif
                                </td>
                            </tr>
                            <tr class="table-sm">
                                <td style="width: 150px;">Position</td>
                                <td style="width: 300px;">: @if($user_info->users_detail->position_id)
                                        {{ $user_info->users_detail->position->position_name }}
                                    @endif
                                </td>
                            </tr>
                            <tr class="table-sm">
                                <td style="width: 200px;">Employment Status</td>
                                <td>: {{$user_info->users_detail->employee_status}}</td>
                            </tr>
                            <tr class="table-sm">
                                <td style="width: 200px;">Hired Date</td>
                                <td>: {{ \Carbon\Carbon::createFromFormat('Y-m-d', $user_info->users_detail->hired_date)->format('d-M-Y') }}</td>
                            </tr>
                            <tr class="table-sm">
                                <td style="width: 150px;">Status Active</td>
                                <td style="width: 200px;">: {{$user_info->users_detail->status_active}}</td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th style="padding-left: 0;" class="m-0 font-weight-bold h5" colspan="2">Profile Information</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="table-sm">
                                <td style="width: 250px;">Birth Date :</td>
                                <td>: {{$user_info->users_detail->usr_dob}}</td>
                            </tr>
                            <tr class="table-sm">
                                <td>Birth Place</td>
                                <td>: {{$user_info->users_detail->usr_birth_place}}</td>
                            </tr>
                            <tr class="table-sm">
                                <td>Gender</td>
                                <td>: @switch($user_info->users_detail->usr_gender)@case('M') Male @break @case('F') Female @break @default Unknown Gender @endswitch</td>
                            </tr>
                            <tr class="table-sm">
                                <td>Religion</td>
                                <td>: @switch($user_info->users_detail->usr_religion)
                                    @case('Islam') Islam @break
                                    @case('Kristen') Kristen Protestan @break
                                    @case('Katholik') Kristen Katholik @break
                                    @case('Hindu') Hindu @break
                                    @case('Buddha') Buddha @break
                                    @case('Konghucu') Konghucu @break
                                    @case('O') Other @break
                                    @default Unknown Religion @endswitch
                                </td>
                            </tr>
                            <tr class="table-sm">
                                <td>Marital Status</td>
                                <td>: @switch($user_info->users_detail->usr_merital_status)
                                    @case('S') Single @break
                                    @case('M') Married @break
                                    @case('Widow') Widow / Janda @break
                                    @case('Widower') Widower / Duda @break
                                    @case('Divorced') Divorced @break
                                    @default Unknown Merital Status @endswitch
                                </td>
                            </tr>
                            <tr class="table-sm">
                                <td>Number of Children</td>
                                <td>: {{$user_info->users_detail->usr_children}}</td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th style="padding-left: 0;" class="m-0 font-weight-bold h5" colspan="2">Contact Information</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="table-sm">
                                <td>Address</td>
                                <td>: {{$user_info->users_detail->usr_address}}</td>
                            </tr>
                            <tr class="table-sm">
                                <td class="pr-3">Current Address</td>
                                <td>: {{$user_info->users_detail->current_address}}</td>
                            </tr>
                            <tr class="table-sm">
                                <td>City</td>
                                <td>: {{$user_info->users_detail->usr_address_city}}</td>
                            </tr>
                            <tr class="table-sm">
                                <td>Postal Code</td>
                                <td>: {{$user_info->users_detail->usr_address_postal}}</td>
                            </tr>
                            <tr class="table-sm">
                                <td>Email</td>
                                <td>: {{$user_info->email}}</td>
                            </tr>
                            <tr class="table-sm">
                                <td>Home Phone</td>
                                <td>: {{$user_info->users_detail->usr_phone_home}}</td>
                            </tr>
                            <tr class="table-sm">
                                <td>Mobile Phone</td>
                                <td>: {{$user_info->users_detail->usr_phone_mobile}}</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <thead>
                                    <tr>
                                        <th style="padding-left: 0;" class="m-0 font-weight-bold h5" colspan="2">Document Information</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="table-sm">
                                        <td style="width: 180px;">NPWP</td>
                                        <td>: {{$user_info->users_detail->usr_npwp}}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 180px;">Identity Type</td>
                                        <td>: @switch($user_info->users_detail->usr_id_type)
                                            @case('KTP') KTP @break
                                            @case('SIM') SIM @break
                                            @case('Passport') Passport @break
                                            @default Unknown Identity Type @endswitch
                                        </td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 180px;">Identity No</td>
                                        <td>: {{$user_info->users_detail->usr_id_no}}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 200px;">Identity Expiration</td>
                                        <td>: {{$user_info->users_detail->usr_id_expiration}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <thead>
                                    <tr>
                                        <th style="padding-left: 0;" class="m-0 font-weight-bold h5" colspan="2">Bank Account</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="table-sm">
                                        <td style="width: 180px;">Bank Name</td>
                                        <td>: {{$user_info->users_detail->usr_bank_name}}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 180px;">Bank Branch</td>
                                        <td>: {{$user_info->users_detail->usr_bank_branch}}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 180px;">Bank Account Number</td>
                                        <td>: {{$user_info->users_detail->usr_bank_account}}</td>
                                    </tr>
                                    <tr class="table-sm">
                                        <td style="width: 200px;">Bank Account Name</td>
                                        <td>: {{$user_info->name}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <table class="table table-borderless mt-4">
                        <tbody>
                            <tr class="table-sm">
                                <td style="width: 180px;">Roles</td>
                                <td>:
                                    @php
                                        $badgeColors = ['bg-success', 'bg-danger', 'bg-warning', 'bg-info', 'bg-primary', 'bg-secondary'];
                                    @endphp
                                    @foreach (Auth::user()->role_id as $index => $usrRole)
                                        @if ($usrRole->role)
                                            <span class="badge text-white {{ $badgeColors[$index % count($badgeColors)] }}">{{ $usrRole->role->description }}</span>
                                        @endif
                                    @endforeach
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <footer class="twt-footer">
                    {{-- <a href="#"><i class="fa fa-camera"></i></a> --}}
                    All data is confidential
                    {{-- <span class="pull-right">
                        32
                    </span> --}}
                </footer>
            </section>
        </div>
        <div class="col-xl-4 col-lg-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <span class="font-weight-bold">Two-Factor Authentication</span>
                        </div>
                        <div class="card-body" style="background-color: rgb(247, 247, 247);">
                            @if(auth()->user()->two_factor_secret)
                                <form id="disable-mfa-form" method="POST" action="/user/two-factor-authentication">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm" type="button" onclick="confirmDisableMFA()">Disable</button>
                                </form>
                                <h6 class="h6 mb-2 font-weight-bold text-gray-800 mt-3">Scan the QR Code with your authenticator app:</h6>
                                <img style="width: 150px; height: 150px;" src="{{ url('/user/two-factor-qr-code') }}" alt="Two-Factor QR Code">
                            @else
                                <form method="POST" action="/user/two-factor-authentication">
                                    @csrf
                                    <button class="btn btn-outline-secondary btn-sm" type="submit">Enable</button>
                                </form>
                            @endif
                            @if(auth()->user()->two_factor_recovery_codes)
                                <h6 class="h6 mb-2 font-weight-bold text-gray-800 mt-3">Backup Codes:</h6>
                                <ul class="ml-4">
                                    @foreach(auth()->user()->recoveryCodes() as $code)
                                        <li>{{ $code }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="changePass" tabindex="-1" role="dialog" aria-labelledby="modalSign" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Change Password</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form id="resetPasswordForm" method="POST" action="{{ route('profile.reset.password') }}">
                @csrf
                <div class="modal-body">
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password_reset">{{ __('Password :') }}</label>
                                    <input id="password_reset" type="text" class="form-control @error('password_reset') is-invalid @enderror" name="password_reset"
                                    value="{{ old('password_reset') }}" required autocomplete="password_reset" autofocus>
                                    <small id="password_error" class="text-danger" style="display: none;">
                                        Password must contain at least one uppercase letter, one lowercase letter, one number, and one symbol.
                                    </small>
                                    @error('password_reset')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="generatePassword()">Generate Password</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button id="submit_button" type="submit" class="btn btn-primary">
                        {{ __('Reset Password') }}
                    </button>
                </div>
            </form>
		</div>
	</div>
</div>

<!-- Modal Profile -->
<div class="modal fade" id="profileModal" tabindex="-1" role="dialog" aria-labelledby="profileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                <h5 class="modal-title" id="exampleModalLabel">Picture</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <img src="{{ url('/images_storage/'.$user_info->users_detail->profile_pic) }}" class="img-fluid" alt="Profile Picture">
        </div>
    </div>
</div>
<div class="modal fade" id="cvModal" tabindex="-1" role="dialog" aria-labelledby="modalSign" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-md" role="document">
		<div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Upload CV</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
            <form method="POST" action="/myprofile/cv_upload/{{ $user_info->id }}" enctype="multipart/form-data" id="profilForm">
                @csrf
                @method('PUT')
				<div class="modal-body" style="">
                    <div class="col-md-12 zoom90">
                        <div class="form-group d-flex align-items-center">
                            <label for="email" style="margin-bottom: 0;">
                                <span class="text-danger"><i>File :</i></span>
                            </label>
                        </div>
                        <div class="form-group" style="display: block;" id="uploadFileWfh">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="cv" name="cv" accept=".pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" onchange="changeFileName('cv', 'cv-label')">
                                <label class="custom-file-label" for="cv" id="cv-label">Choose file</label>
                            </div>
                            <small style="color: red;"><i>Only document type allowed!</i></small>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="password">Preferred Roles :</label>
                                    <input type="text" class="form-control" name="preferred_roles">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="selectOption">Experiences :</label>
                                    <select class="form-control" name="experiences">
                                        <option value="Less than a year" selected>Less than a year</option>
                                        <option value="1 - 3 years">1 - 3 years</option>
                                        <option value="3 - 5 years">3 - 5 years</option>
                                        <option value="< 10 years">< 10 years</option>
                                        <option value="10+ years">10+ years</option>
                                    </select>
                                </div>
                            </div>
                        </div>
				    </div>
                    @if($user_info->users_detail->cv)
                        <span class="text-primary"><i>File Preview :</i></span>
                        <div class="col-md-12 mt-2">
                            @if(!$file)
                                <span><i>Unavailable Preview because resume is in docx format!</i></span>
                            @else
                                <iframe src="{{ $file }}" style="width: 100%;" alt="Profile Picture"></iframe>
                            @endif
                            <a href="{{ asset('cv_storage/' . $user_info->users_detail->cv) }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm mt-4" download>
                                <i class="fas fa-download fa-sm text-white-50"></i> Download Resume
                            </a>
                        </div>
                    @else
                        <span><i>Unavailable Preview</i></span>
                    @endif
                </div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                  </div>
			</form>
		</div>
	</div>
</div>
<div class="modal fade" id="changePicture" tabindex="-1" role="dialog" aria-labelledby="changePictureLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                <h5 class="modal-title m-0 font-weight-bold text-secondary" id="changePictureLabel">Upload Profile Picture</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="/myprofile/upload-picture/{{ $user_info->id }}" enctype="multipart/form-data" id="profilForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="d-flex align-items-top justify-content-center text-center">
                        <label for="file-upload" style="cursor: pointer;">
                            <img id="image-preview" src="{{ asset('img/default-img.png') }}" style="height: 150px; width: 150px; border-radius: 15px; border: 2px solid #8d8d8d;" class="card-img shadow" alt="..."><br>
                            <small style="font-size: 10px;"><i><u>Click above to upload image!</u></i></small>
                        </label>
                        <input id="file-upload" type="file" name="picture" style="display: none;" accept="image/*" onchange="previewImage(event)">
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
    .close-icon {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 9999;
    cursor: pointer;
}
.img-thumbnail.no-image {
  position: relative;
  width: 100px;
  height: 100px;
  background-color: #f5f5f5;
  border: 1px solid #ddd;
  border-radius: 4px;
  display: inline-block;
  align-items: center;
  justify-content: center;
}

.no-image-text {
  text-align: center;
}
</style>
<script>
$(document).ready(function() {
    $('#changePictureButton').click(function() {
        $('#changePicture').modal('show');
    });
});
</script>
<script>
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
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('resetPasswordForm');
    const passwordInput = document.getElementById('password_reset');
    const errorElement = document.getElementById('password_error');
    const submitButton = document.getElementById('submit_button');

    function validatePassword(password) {
        const hasUppercase = /[A-Z]/.test(password);
        const hasLowercase = /[a-z]/.test(password);
        const hasNumber = /\d/.test(password);
        const hasSymbol = /[\W_]/.test(password); // \W matches any non-word character, _ is included to match underscores

        return hasUppercase && hasLowercase && hasNumber && hasSymbol;
    }

    passwordInput.addEventListener('input', function () {
        const password = passwordInput.value;
        if (!validatePassword(password)) {
            errorElement.style.display = 'block';
            submitButton.disabled = true; // Disable submit button
        } else {
            errorElement.style.display = 'none';
            submitButton.disabled = false; // Enable submit button
        }
    });

    form.addEventListener('submit', function (event) {
        const password = passwordInput.value;
        if (!validatePassword(password)) {
            event.preventDefault(); // Prevent form submission
            errorElement.style.display = 'block';
        }
    });

});

function generatePassword() {
    const errorElement = document.getElementById('password_error');
    const submitButton = document.getElementById('submit_button');
    var length = 12;
    var charset = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()_+{}[]|:;<>,.?/~`-=";
    var password = "";
    for (var i = 0; i < length; i++) {
        var randomIndex = Math.floor(Math.random() * charset.length);
        password += charset[randomIndex];
    }
    document.getElementById('password_reset').value = password;
    errorElement.style.display = 'none';
    submitButton.disabled = false; // Enable submit button
}

function confirmDisableMFA() {
    swal({
        title: "Are you sure?",
        text: "Disabling Multi-Factor Authentication (MFA) will remove the additional security layer from your account. "
            + "If you choose to re-enable MFA later, you will need to set it up again by scanning a new QR code using an authenticator app. "
            + "Make sure you have access to your backup codes or another recovery method before proceeding.",
        icon: "warning",
        buttons: ["Cancel", "Yes, disable it"],
        dangerMode: true,
    }).then((willDisable) => {
        if (willDisable) {
            document.getElementById("disable-mfa-form").submit();
        }
    });
}
</script>
@endsection
