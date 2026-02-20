@extends('review.layout')

@section('button-up')
<a class="btn btn-success btn-sm shadow-sm mr-2" href="/timesheet/review/manage-fares"><i class="fas fa-solid fa-dollar-sign fa-sm text-white-50"></i> Roles & Location Fare</a>
@endsection

@section('buttons')
<a type="button" href="/timesheet/review/fm/export-allowance/{{ $Month }}/{{ $Year }}/"></a>
<button class="d-none d-sm-inline-block btn btn-outline-secondary btn-sm shadow-sm" onclick="authenticateAndExportAllowance('{{ $Month }}', '{{ $Year }}')"><i class="fas fa-fw fa-file-export fa-sm"></i> Export Allowances</button>
<button onclick="authenticateAndExport('{{ $Month }}', '{{ $Year }}')" class="d-none d-sm-inline-block btn btn-secondary btn-sm shadow-sm ml-2"><i class="fas fa-fw fa-file-export fa-sm text-white-50"></i> Export as Excel</button>
@endsection

@section('body')

<form method="GET" action="/timesheet/review/fm">
    @csrf
    <div class="row zoom90">
        <div class="col-md-3">
            <div class="form-group">
                <label for="email">Select Employee :</label>
                <select class="form-control" name="showOpt" required>
                    <option value="1">All</option>
                    @foreach ($employees as $emp)
                        <option value="{{ $emp->id }}" @if ($emp->id == $userSelected) selected @endif>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-5">
            <div class="form-group">
                @if ($notify)
                    <label for="password">Year<span class="position-absolute top-0 start-100 translate-middle badge bg-danger text-white">!</span> :</label>
                @else
                    <label for="password">Year :</label>
                @endif
                <select class="form-control" name="yearOpt" required>
                    @foreach (array_reverse($yearsBefore) as $year)
                        <option value="{{ $year }}" @if ($year == $Year) selected @endif>{{ $year }}
                            @if(in_array($year, $notifyYear))
                                &#x2757; <!-- Display the warning icon if $month is in $notifyMonth -->
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                @if ($notify)
                    <label for="password">Month<span class="position-absolute top-0 start-100 translate-middle badge bg-danger text-white">!</span> :</label>
                @else
                    <label for="password">Month :</label>
                @endif
                <select class="form-control" name="monthOpt" required>
                    @foreach (range(1, 12) as $month)
                        <option value="{{ $month }}" @if ($month == $Month) selected @endif>
                            {{ date("F", mktime(0, 0, 0, $month, 1)) }} @if ($notifyMonth == $month) &#x2757; @endif
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-1 d-flex justify-content-center align-items-end">
            <div class="form-group">
                @if ($notify)
                    <button type="submit" class="btn btn-primary position-relative">
                        Display
                        <span class="position-absolute top-0 start-100 translate-middle badge bg-danger">!</span>
                    </button>
                @else
                    <input type="submit" class="btn btn-primary" value="Display">
                @endif
            </div>
        </div>
        <div class="col-md-12"><br>
            <div class="table-responsive">
                <table class="table table-bordered zoom90" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Emp ID</th>
                            <th>Name</th>
                            <th>Project</th>
                            <th>Location</th>
                            <th>Role</th>
                            <th>Mandays</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($approvals->isEmpty())
                            <tr style="border-bottom: 1px solid #dee2e6;">
                                <td colspan="7" class="text-center"><a><i>No Data Available</i></a></td>
                            </tr>
                        @else
                            @foreach($approvals as $index => $approval)
                            <tr>
                                @if ($index > 0 && $approval->user->name === $approvals[$index-1]->user->name)
                                <td style="border-bottom: none; border-top: none;"></td>
                                <td style="border-bottom: none; border-top: none;"></td>
                                <td style="border-bottom: none; border-top: none;">{{ $approval->ts_task }}</td>
                                <td style="border-bottom: none; border-top: none;">{{ $approval->ts_location }}</td>
                                <td style="border-bottom: none; border-top: none;">{{ $approval->roleAs }}</td>
                                <td style="border-bottom: none; border-top: none;">{{ $approval->ts_mandays }}</td>
                                <td style="border-bottom: none; border-top: none;"></td>
                                @else
                                <td style="border-bottom: none; border-top: none;">{{ $approval->user->users_detail->employee_id }}</td>
                                <td style="border-bottom: none; border-top: none;">{{ $approval->user->name }}</td>
                                <td style="border-bottom: none; border-top: none;">{{ $approval->ts_task }}</td>
                                <td style="border-bottom: none; border-top: none;">{{ $approval->ts_location }}</td>
                                <td style="border-bottom: none; border-top: none;">{{ $approval->roleAs }}</td>
                                <td style="border-bottom: none; border-top: none;">{{ $approval->ts_mandays }}</td>
                                <td style="border-bottom: none; border-top: none;" class="action text-center">
                                    <a href="/timesheet/review/fm/review/{{ Crypt::encrypt($approval->user_timesheet) }}/{{ Crypt::encrypt($Year) }}/{{ Crypt::encrypt($Month) }}" class="btn btn-primary btn-sm"><i class="fas fa-fw fa-eye fa-sm text-white-50"></i> View</a>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        @endif
                        <tr style="border-bottom: 1px solid #dee2e6;">
                            <td colspan="7" class="text-center">Copyright @ Author of ESS Perdana Consulting</td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</form>

<script>
function authenticateAndExport(month, year) {
    var password = prompt("Please enter your password:");

    if (password !== null && password !== "") {
        $.ajax({
            url: '/authenticate-user',
            type: 'POST',
            data: {
                password: password,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.authenticated) {
                    window.location.href = `/timesheet/review/fm/export/${month}/${year}`;
                } else {
                    alert("Authentication failed. Please try again.");
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                alert("Wrong Password or unauthorized access!");
            }
        });
    } else {
        alert("Password is required to proceed.");
    }
}
function authenticateAndExportAllowance(month, year) {
    var password = prompt("Please enter your password:");

    if (password !== null && password !== "") {
        $.ajax({
            url: '/authenticate-user',
            type: 'POST',
            data: {
                password: password,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.authenticated) {
                    window.location.href = `/timesheet/review/fm/export-allowance/${month}/${year}`;
                } else {
                    alert("Authentication failed. Please try again.");
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                alert("Wrong Password or unauthorized access!");
            }
        });
    } else {
        alert("Password is required to proceed.");
    }
}
</script>
@endsection
