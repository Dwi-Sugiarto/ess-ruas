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
<div class="d-sm-flex align-items-center zoom90 justify-content-between">
    <div>
        <h1 class="h4 mb-2 font-weight-bold text-gray-800"><i class="fas fa-users"></i> Manage Users</h1>
        <p class="mb-3">Manage Users Account.</p>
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
<div class="card shadow mb-4 zoom90">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold" id="judul">Users Accounts</h6>
        <div class="text-right">
            <a class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm ml-2" href="/manage/users/new-user-registration" ><i class="fas fa-plus fa-sm text-white-50"></i> Add New User</a>
        </div>
    </div>
    <ul class="nav nav-tabs" id="pageTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="page1-tab" data-toggle="tab" href="#page1" role="tab" aria-controls="page1" aria-selected="true"><i class="fas fa-calendar-day"></i> Internal</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="page2-tab" data-toggle="tab" href="#page2" role="tab" aria-controls="page2" aria-selected="false"><i class="fas fa-plane-departure"></i> Non-Internal</a>
        </li>
    </ul>
    <div class="card-body">
        <div class="tab-content" id="pageTabContent">
            <div class="tab-pane fade show active" id="page1" role="tabpanel" aria-labelledby="page1-tab">
                <div class="table-responsive">
                    <table class="table table-bordered zoom90 table-hover" width="100%" id="dataTableUser" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Emp ID</th>
                                <th>Nama</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>Employement Status</th>
                                <th>Roles</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $p)
                            <tr>
                                <td class="text-primary font-weight-bold">{{$p->users_detail->employee_id}}</td>
                                <td>{{$p->name}}</td>
                                <td>@if($p->users_detail->position_id){{ $p->users_detail->position->position_name }}@endif</td>
                                <td>@if($p->users_detail->department_id){{ $p->users_detail->department->department_name }}@endif</td>
                                <td>{{$p->users_detail->employee_status}}</td>
                                <td class="zoom90">
                                    @php
                                        $badgeColors = ['bg-success', 'bg-danger', 'bg-warning', 'bg-info', 'bg-primary', 'bg-secondary'];
                                    @endphp
                                    @foreach ($p->role_id as $index => $usrRole)
                                        @if ($usrRole->role)
                                            <span class="badge text-white {{ $badgeColors[$index % count($badgeColors)] }}">{{ $usrRole->role->description }}</span>
                                        @endif
                                    @endforeach
                                </td>
                                <td class="text-center">
                                    @if ($p->users_detail->status_active == "Active")
                                        <i class="fas fa-user-check" style="color: #0053fa;"></i>
                                    @else
                                        <i class="fas fa-user-times" style="color: #ff0000;"></i>
                                    @endif
                                </td>
                                <td class="text-center" style="width: 10%;">
                                    <a href="{{ route('users.preview', $p->id) }}" class="btn btn-secondary btn-sm mr-2" >
                                        <i class="fas fa-fw fa-eye justify-content-center"></i> Preview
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
                    <table class="table table-bordered zoom90 table-hover" width="100%" id="dataTable" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Emp ID</th>
                                <th>User ID</th>
                                <th>Nama</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>Employement Status</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dataFreelancer as $fl)
                            <tr>
                                <td class="text-primary font-weight-bold">{{$fl->users_detail->employee_id}}</td>
                                <td class="text-secondary font-weight-bold">{{$fl->id }}</td>
                                <td>{{$fl->name}}</td>
                                <td>@if($fl->users_detail->position_id){{ $fl->users_detail->position->position_name }}@endif</td>
                                <td>@if($fl->users_detail->department_id){{ $fl->users_detail->department->department_name }}@endif</td>
                                <td>{{$fl->users_detail->employee_status}}</td>
                                <td class="text-center">
                                    @if ($fl->users_detail->status_active == "Active")
                                        <i class="fas fa-user-check" style="color: #0053fa;"></i>
                                    @else
                                        <i class="fas fa-user-times" style="color: #ff0000;"></i>
                                    @endif
                                </td>
                                <td class="text-center" style="width: 10%;">
                                    <a href="/users/edit/{{ Crypt::encrypt($fl->id) }}" title="Edit" class="btn btn-primary btn-sm mr-2" >
                                        <i class="fas fa-fw fa-edit justify-content-center"></i> Edit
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
@endsection
