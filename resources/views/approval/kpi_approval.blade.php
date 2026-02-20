@extends('layouts.main')

@section('active-approval')
active font-weight-bold
@endsection

@section('content')
<div class=" d-sm-flex align-items-center justify-content-between">
    <div>
        <h1 class="h4 mb-2 font-weight-bold text-gray-800"><i class="fas fa-chart-line"></i> KPI Achievements Approval</h1>
        <p class="mb-4">Approval Page.</p>
    </div>
    <div>
        <select class="form-control" id="year" name="year" required onchange="redirectToPage()">
            @foreach (array_reverse($yearsBefore) as $year)
                <option value="{{ $year }}" @if ($year == $yearSelected) selected @endif>{{ $year }}</option>
            @endforeach
        </select>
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
        <h6 class="m-0 font-weight-bold">List Achievements</h6>
        <div class="text-right">
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered zoom90" id="listAchievements" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Indicator</th>
                        <th>Pencapaian</th>
                        <th>Quarter</th>
                        <th>Periode</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>@php $no = 1 @endphp
                    @foreach ($approvals as $approval)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $approval->user->name }}</td>
                        <td>{{ $approval->indicator->indicator }}</td>
                        <td>{{ $approval->pencapaian }}</td>
                        <td>{{ $approval->quarter->months }}</td>
                        <td>{{ $approval->indicator->periode }}</td>
                        <td class="action text-center">
                            <a class="btn btn-secondary btn-sm mr-2" href="{{ route('preview-kpi-approval', [$approval->indicator->id, $approval->quarter->id, $approval->indicator->periode, $approval->user->id, $approval->id]) }}">
                                <i class="fas fa-fw fa-eye fa-sm text-white-50"></i> Preview
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="card mb-4">
    <div class="card-header">
        <span class="text-danger font-weight-bold">Notes</span>
    </div>
    <div class="card-body" style="background-color: rgb(247, 247, 247);">
        <h6 class="h6 mb-2 font-weight-bold text-gray-800">KPI Achievement Approval Guidelines</h6>
        <ul class="ml-4">
            <li>This section is for reviewing and approving employee KPI achievements. Please ensure that each submission aligns with established performance criteria and company goals before approving.</li>
            <li>Verify the accuracy of the achievement details, including supporting evidence, to ensure the KPI scores reflect true performance.</li>
            <li>KPI records can be exported for tracking and reporting purposes, providing managers with an overview of achieved targets and facilitating performance evaluations.</li>
            <li>Respond to KPI achievement submissions promptly to support timely feedback and performance planning, avoiding delays in recognition or adjustments.</li>
            <li>Once a KPI achievement is approved, any adjustments or corrections should follow the appropriate approval process to maintain accurate records and fairness.</li>
        </ul>
    </div>
</div>
<style>
.action{
    width: 150px;
}
</style>
<script>
function redirectToPage() {
    var selectedOption = document.getElementById("year").value;
    var url = "{{ url('/approval-kpi') }}"; // Specify the base URL

    url += "/" + selectedOption;

    window.location.href = url; // Redirect to the desired page
}
</script>
@endsection
