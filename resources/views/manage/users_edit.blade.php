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
<!-- Page Heading -->
<form method="POST" action="/users/update/{{ $user->id }}" enctype="multipart/form-data">
@csrf
@method('PUT')
<div class="d-sm-flex align-items-center zoom90 justify-content-between mb-4">
    <h4 class="h4 mb-0 font-weight-bold text-gray-800"><i class="fas fa-user-edit"></i>&nbsp; {{ $user->name }} #{{ $user->users_detail->employee_id }}</h4>
    <div class="d-sm-flex justify-content-end ">
        <a href="{{ route('users.preview', $user->id) }}" class="btn btn-secondary mr-3" id="manButton"><i class="fas fa-backward"></i>&nbsp; Back</a>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save" style="color: #ffffff;"></i> Update
        </button>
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

<style>
.img-thumbnail.no-image {
  position: relative;
  background-color: #f5f5f5;
  border: 1px solid #ddd;
  border-radius: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100px;
  height: 100px;
}

.no-image-text {
  text-align: center;
}
</style>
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
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="text-center">
                                            @if($user->users_detail->profile_pic)
                                                <img class="img-profile rounded-circle" height="150px"width="150px" style="object-fit:fill;" src="{{ url('/images_storage/'.$user->users_detail->profile_pic) }}" data-toggle="modal" data-target="#profileModal">
                                            @else
                                                <div class="img-profile rounded-circle no-image"><i class="no-image-text">No Image Available</i></div>
                                            @endif
                                            <div class="mt-2"><span>JPG or PNG no larger than 5 MB</span></div>
                                            </div>
                                            <div class="form-group mt-3 text-center">
                                                <div class="custom-file">
                                                    <label for="profile" class="btn btn-primary">
                                                        Upload New Image
                                                        <input type="file" class="custom-file-input" id="profile" name="profile" style="display: none;" onchange="changeFileName('profile', 'profile-label')">
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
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
                                                <label>CV:</label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="cv" name="cv" value="" onchange="changeFileName('cv', 'cv-label')">
                                                    <label class="custom-file-label" for="cv" id="cv-label">Choose file</label>
                                                </div>
                                            </div>
                                            @if($user->users_detail->cv)
                                            <a data-toggle="modal" data-target="#CVModal">
                                                    <img class="img-thumbnail" width="110px" src="https://img.icons8.com/cute-clipart/64/pdf.png" alt="CV Image">
                                                </a>
                                            @else
                                                <div class="img-thumbnail no-image"><i class="no-image-text">No CV Available</i></div>
                                            @endif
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
                            <span class="text-danger font-weight-bold">User Biodata Update</span>
                        </div>
                        <div class="card-body" style="background-color: rgb(247, 247, 247);">
                            <h6 class="h6 mb-2 font-weight-bold text-gray-800">Guidelines for Biodata Update</h6>
                            <ul class="ml-4">
                                <li>Ensure accurate and updated user biodata per company policies.</li>
                                <li>Verify and validate user information for data integrity.</li>
                                <li>Prohibit unauthorized changes to user records.</li>
                                <li>Review user details for completeness and correctness before saving.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="card mb-4 shadow">
                        <div class="card-header">
                            <span class="text-danger font-weight-bold">Delete Account</span>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <span>Deleting your account is a permanent action and cannot be undone. If you are sure you want to delete your account, select the button below.</span>
                            </div>
                            <div>
                                <a class="btn btn-outline-danger" id="deleteAccount" href="javascript:void(0)">I Understand, delete the account</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-8 col-lg-8">
            <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-dark">Employee Details</h6>
                </div>
                <ul class="nav nav-tabs zoom90" id="pageTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="page1-tab" data-toggle="tab" href="#page1" role="tab" aria-controls="page1" aria-selected="true"><i class="fas fa-user-circle"></i> Account & Profile Details</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="page3-tab" data-toggle="tab" href="#page3" role="tab" aria-controls="page3" aria-selected="false"><i class="fas fa-university" style="color: #00d55c;"></i> Identity Card & Bank Account Details</a>
                    </li>
                </ul>
                <!-- Card Body -->
                <div class="card-body">
                    <div class="tab-content" id="pageTabContent">
                        <div class="tab-pane fade show active" id="page1" role="tabpanel" aria-labelledby="page1-tab">
                            <div class="row form-group">
                                <div class="col col-md-3"><label class=" form-control-label">Emp. ID <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="number" id="employee_id" name="employee_id" placeholder="Employment Number" value="{{ $user->users_detail->employee_id }}" class="form-control" required></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3">
                                    <label class="form-control-label">User ID <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-12 col-md-9">
                                    <input type="text" id="usr_id" name="usr_id" placeholder="User ID" class="form-control" oninput="validateUserId()" value="{{ $user->id }}" required autocomplete="off"/>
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
                                <div class="col-12 col-md-9"><input type="text" id="name" name="name" placeholder="Full Name" class="form-control" value="{{ $user->name }}" required></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="email" class=" form-control-label">E-Mail Address <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="email" id="email" name="email" placeholder="Enter Email" class="form-control" value="{{ $user->email }}" required></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_dob" class=" form-control-label">Birth Date <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="date" id="usr_dob" name="usr_dob" class="form-control" value="{{ $user->users_detail->usr_dob }}" required></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_birth_place" class=" form-control-label">Birth Place <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="usr_birth_place" name="usr_birth_place" class="form-control" value="{{ $user->users_detail->usr_birth_place }}" required></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="gender" class=" form-control-label">Gender <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9">
                                    <select class="form-control" id="gender" name="usr_gender">
                                        <option selected disabled>Choose...</option>
                                        <option value="M" @if($user->users_detail->usr_gender == 'M') selected @endif>Male</option>
                                        <option value="F" @if($user->users_detail->usr_gender == 'F') selected @endif>Female</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="religion" class=" form-control-label">Religion <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9">
                                    <select class="form-control" id="religion" name="usr_religion">
                                        <option selected disabled>Choose...</option>
                                        <option value="Islam" @if($user->users_detail->usr_religion == 'Islam') selected @endif>Islam</option>
                                        <option value="Kristen" @if($user->users_detail->usr_religion == 'Kristen') selected @endif>Kristen Protestan</option>
                                        <option value="Katholik" @if($user->users_detail->usr_religion == 'Katholik') selected @endif>Kristen Katholik</option>
                                        <option value="Konghucu" @if($user->users_detail->usr_religion == 'Konghucu') selected @endif>Konghucu</option>
                                        <option value="Hindu" @if($user->users_detail->usr_religion == 'Hindu') selected @endif>Hindu</option>
                                        <option value="Buddha" @if($user->users_detail->usr_religion == 'Buddha') selected @endif>Buddha</option>
                                        <option value="O" @if($user->users_detail->usr_religion == 'O') selected @endif>Others</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="merital" class=" form-control-label">Merital Status <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9">
                                    <select class="form-control" id="merital" name="usr_merital_status">
                                        <option selected disabled>Choose...</option>
                                        <option value="S" @if($user->users_detail->usr_merital_status == 'S') selected @endif>Single</option>
                                        <option value="M" @if($user->users_detail->usr_merital_status == 'M') selected @endif>Married</option>
                                        <option value="Widow" @if($user->users_detail->usr_merital_status == 'Widow') selected @endif>Widow (Janda)</option>
                                        <option value="Widower" @if($user->users_detail->usr_merital_status == 'Widower') selected @endif>Widower (Duda)</option>
                                        <option value="Divorced" @if($user->users_detail->usr_merital_status == 'Divorced') selected @endif>Divorced (Cerai)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_children" class=" form-control-label">Num. of Childrens <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="number" id="usr_children" name="usr_children" class="form-control" value="{{ $user->users_detail->usr_children }}" required></div>
                            </div>
                            <h6 class="h6 m-0 font-weight-bold mt-4 mb-4"><i class="fas fa-map-marker"></i> Contact Information</h6>
                            <hr class="sidebar-divider mb-4">
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_phone_home" class=" form-control-label">Home Number <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="usr_phone_home" name="usr_phone_home" class="form-control" value="{{ $user->users_detail->usr_phone_home }}" required></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_phone_mobile" class=" form-control-label">Phone Number <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="usr_phone_mobile" name="usr_phone_mobile" class="form-control" value="{{ $user->users_detail->usr_phone_mobile }}" required></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_address_city" class=" form-control-label">City <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="usr_address_city" name="usr_address_city" class="form-control" value="{{ $user->users_detail->usr_address_city }}" required></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_address_postal" class=" form-control-label">Postal Code <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="usr_address_postal" name="usr_address_postal" class="form-control" value="{{ $user->users_detail->usr_address_postal}}" required></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_address" class=" form-control-label">Address <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><textarea type="text" id="usr_address" name="usr_address" class="form-control" required>{{ $user->users_detail->usr_address }}</textarea></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="current_address" class=" form-control-label">Current Address <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><textarea type="text" id="current_address" name="current_address" class="form-control" required>{{ $user->users_detail->current_address }}</textarea></div>
                            </div>
                            <h6 class="h6 m-0 font-weight-bold mt-4 mb-4"><i class="fa fa-user"></i> Users Department & Position</h6>
                            <hr class="sidebar-divider mb-4">
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="department" class=" form-control-label">Department <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9">
                                    <select class="form-control" id="department" name="department">
                                        <option selected disabled>Choose...</option>
                                        @foreach($dep_data as $depart)
                                        <option value="{{ $depart ->id }}" @if($depart ->id == $user->users_detail->department_id) selected @endif>{{ $depart ->department_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="position" class=" form-control-label">Position <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9">
                                    <select class="form-control" id="position" name="position">
                                        <option selected disabled>Choose...</option>
                                        @foreach($pos_data as $pos)
                                        <option value="{{ $pos->id }}" @if($pos->id == $user->users_detail->position_id) selected @endif>{{ $pos->position_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="user_status" class=" form-control-label">Employment Status <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9">
                                    <select class="form-control " name="employee_status">
                                        <option selected disabled>Choose...</option>
                                        <option value="Freelance" @if($user->users_detail->employee_status == 'Freelance') selected @endif>Freelance</option>
                                        <option value="Probation" @if($user->users_detail->employee_status == 'Probation') selected @endif>Probation</option>
                                        <option value="MT" @if($user->users_detail->employee_status == 'MT') selected @endif>Management Trainee</option>
                                        <option value="Contract" @if($user->users_detail->employee_status == 'Contract') selected @endif>Contract</option>
                                        <option value="Permanent"@if($user->users_detail->employee_status == 'Permanent') selected @endif>Permanent</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="user_status" class=" form-control-label">Account Status <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9">
                                    <select class="form-control" name="status">
                                        <option selected disabled>Choose...</option>
                                        <option value="Active" @if($user->users_detail->status_active == 'Active') selected @endif>Active</option>
                                        <option value="nonActive" @if($user->users_detail->status_active == 'nonActive') selected @endif>Non Active</option>
                                    </select>
                                </div>
                            </div>
                            <h6 class="h6 m-0 font-weight-bold mt-4 mb-4"><i class="fa fa-user"></i> Contract Status</h6>
                            <hr class="sidebar-divider mb-4">
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="hired_date" class=" form-control-label">Hired Date <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="date" id="hired_date" name="hired_date" class="form-control" value="{{ $user->users_detail->hired_date }}" required/></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="resignation_date" class=" form-control-label">End of Contract</label></div>
                                <div class="col-12 col-md-9"><input type="date" id="resignation_date" name="resignation_date" class="form-control" value="{{ $user->users_detail->resignation_date }}"/></div>
                            </div>
                            <h6 class="h6 m-0 font-weight-bold mt-4 mb-4"><i class="fa fa-user"></i> Assign Roles</h6>
                            <hr class="sidebar-divider mb-4">
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="roles" class="form-control-label">Set as</label></div>
                                <div class="col-12 col-md-9">
                                    <select data-placeholder="Assign roles..." multiple class="standardSelect form-control" id="roles" name="roles[]">
                                        @foreach ($roles as $item)
                                        <option value="{{ $item->id }}" {{ in_array($item->id, $user->role_id->pluck('role_id')->toArray()) ? 'selected' : '' }}>{{ $item->description }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="page3" role="tabpanel" aria-labelledby="page3-tab">
                            <h6 class="h6 m-0 font-weight-bold mb-4"><i class="fa fa-user"></i> Identity Card</h6>
                            <hr class="sidebar-divider mb-4">
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_id_type" class=" form-control-label">Identity Type <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9">
                                    <select class="form-control" name="usr_id_type">
                                        <option selected disabled>Choose...</option>
                                        <option value="KTP" @if($user->users_detail->usr_id_type == 'KTP') selected @endif>KTP</option>
                                        <option value="SIM" @if($user->users_detail->usr_id_type == 'SIM') selected @endif>SIM</option>
                                        <option value="Passport" @if($user->users_detail->usr_id_type == 'Passport') selected @endif>Passport</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_id_no" class=" form-control-label">Identity Number <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="usr_id_no" name="usr_id_no" class="form-control" value="{{ $user->users_detail->usr_id_no }}" required/></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_id_expiration" class=" form-control-label">Identity Expiration <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="date" id="usr_id_expiration" name="usr_id_expiration" class="form-control" value="{{ $user->users_detail->usr_id_expiration }}" required/></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_npwp" class=" form-control-label">NPWP <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="usr_npwp" name="usr_npwp" class="form-control" value="{{ $user->users_detail->usr_npwp }}" required/></div>
                            </div>
                            <h6 class="h6 m-0 font-weight-bold mt-4 mb-4"><i class="fa fa-user"></i> Bank Account</h6>
                            <hr class="sidebar-divider mb-4">
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="banks" class=" form-control-label">Bank Name <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9">
                                    <select class="form-control" name="usr_bank_name" id="banks">
                                        <option value="">Choose Bank</option>
                                        @foreach ($bankNames as $bank)
                                            <option value="{{ $bank }}" @if($user->users_detail->usr_bank_name == $bank) selected @endif>{{ $bank }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_bank_branch" class=" form-control-label">Bank Branch <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="usr_bank_branch" name="usr_bank_branch" class="form-control" value="{{ $user->users_detail->usr_bank_branch }}" required/></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_bank_account" class=" form-control-label">Bank Account Number <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="usr_bank_account" name="usr_bank_account" class="form-control" value="{{ $user->users_detail->usr_bank_account }}" required/></div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="usr_bank_account_name" class=" form-control-label">Bank Account Name <span class="text-danger">*</span></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="usr_bank_account_name" name="usr_bank_account_name" class="form-control" value="{{ $user->users_detail->usr_bank_account_name }}" required/></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<!-- Modal Foto -->
<div class="modal fade" id="profileModal" tabindex="-1" role="dialog" aria-labelledby="profileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Picture</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <img src="{{ url('/images_storage/'.$user->users_detail->profile_pic) }}" class="img-fluid" alt="Profile Picture">
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="CVModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">CV</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
        <iframe height="600px" src="{{ url('/cv_storage/'.$user->users_detail->cv )}}"></iframe>
    </div>
  </div>
</div>

<div class="modal fade" id="changePass" tabindex="-1" role="dialog" aria-labelledby="modalSign" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header border-bottom-1">
				<h5 class="modal-title m-0 font-weight-bold text-secondary" id="exampleModalLabel">Change Password</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form method="POST" action="{{ route('reset.user.password', ['id' => $user->id]) }}">
                @csrf
                <div class="modal-body">
                    <div class="col-md-12 zoom90">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password_reset">{{ __('Password :') }}</label>
                                    <input id="password_reset" type="text" class="form-control @error('password_reset') is-invalid @enderror" name="password_reset"
                                    value="{{ old('password_reset') }}" required autocomplete="password_reset" autofocus>
                                    @error('password_reset')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="generatePassword()">Generate Password</button>
				    </div>
                </div>
			    <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			        <button type="submit" class="btn btn-primary">
                        {{ __('Reset Password') }}
                    </button>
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
</style>
<script>
document.getElementById('deleteAccount').addEventListener('click', function () {
    swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this account!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
    .then((willDelete) => {
        if (willDelete) {
            window.location.href = "/users/delete/{{ Crypt::encrypt($user->id) }}";
        } else {
            swal("Your account is safe!");
        }
    });
});
function changeFileName(inputId, labelId) {
  var input = document.getElementById(inputId);
  var label = document.getElementById(labelId);
  label.textContent = input.files[0].name;
}
</script>
@endsection
