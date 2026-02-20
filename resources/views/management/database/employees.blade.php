@extends('layouts.main')

@section('active-administration')
active font-weight-bold
@endsection

@section('show-administration')
show
@endsection

@section('emp-database')
font-weight-bold
@endsection

@section('content')
<div class="d-sm-flex align-items-center justify-content-between">
    <div>
        <h1 class="h4 font-weight-bold mb-2 text-gray-800"><i class="fas fa-database"></i> Employees Database</h1>
        <p class="mb-4">Export & Download Employees Data as Excel.</p>
    </div>
    <div class="d-sm-flex">
        <a href="/manage/list/export-users" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Download Master Data</a>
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
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold" id="judul">Database</h6>
        <div class="text-right">
            {{-- <button class="btn @role('freelancer') btn-primary @else btn-success @endrole btn-sm" type="button" id="manButton"><i class="fas fa-download fa-sm text-white-50"></i> Export Selected</button> --}}
        </div>
    </div>
    <form action="/manage/list/employees/" method="GET">
        @csrf
        <div class="card-body">
            <div class="row d-flex justify-content-start">
                {{-- <div class="col-md-12">
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="position_id">Filter by Position:</label>
                                <select name="position_id" class="form-control" id="position_id">
                                    <option value="">All Positions</option>
                                    <option value="4,18,19" {{ request('position_id') == '4,18,19' ? 'selected' : '' }}>Consultant</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status:</label>
                                <select name="status" class="form-control" id="status">
                                    <option value="">All</option>
                                    <option value="Active" @if(request('status') == 'Active') selected @endif>Active</option>
                                    <option value="nonActive" @if(request('status') == 'nonActive') selected @endif>Non Active</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1 d-flex align-self-end justify-content-start">
                            <div class="form-group">
                                <div class="align-self-center">
                                    <input type="submit" class="btn btn-primary" value="Filter"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table table-bordered zoom90" id="empDatabase" width="100%" cellspacing="0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Preferred Role</th>
                                    <th>Experiences</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>@php $no = 1; @endphp
                                @foreach ($users as $user)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->resume->preferred_role }}</td>
                                    <td>{{ $user->resume->years_of_experiences }}</td>
                                    <td class="text-center"><a class="btn btn-sm btn-primary" href="{{ route('emp.cv.preview', ['id' => $user->id]) }}"><i class="fas fa-eye"></i> Preview</a></td>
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
@endsection
