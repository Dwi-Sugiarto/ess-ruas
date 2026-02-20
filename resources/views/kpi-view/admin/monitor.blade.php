@extends('layouts.main')

@section('active-kpi')
active font-weight-bold
@endsection

@section('show-kpi')
show
@endsection

@section('monitor-kpi')
font-weight-bold
@endsection

@section('content')
<style>
    /* Form Labels */
    .modal-body label {
        font-weight: bold;
    }

    /* Form Inputs */
    .modal-body input[type="text"],
    .modal-body input[type="date"] {
        margin-bottom: 10px;
    }

    /* Radio Buttons */
    .radio-inline {
        margin-right: 50px;
    }
</style>
<div class="d-sm-flex align-items-center zoom90 justify-content-between">
    <div>
        <h1 class="h3 mb-2 font-weight-bold text-secondary"><i class="fas fa-chart-line"></i> Monitor KPI</h1>
        <p class="mb-4">Surveillance Performance Metrics & Target Dashboard.</a></p>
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

<div class="animated fadeIn zoom90">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-secondary" id="judul">Search Report</h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="/encrypt-params-monitor">
                        @csrf
                        <div class="row d-flex justify-content-start mb-3">
                            <div class="col-md-12">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="userSelected">Employee :</label>
                                            <select class="form-control" id="userSelected" name="user" required>
                                                <option disabled selected>Select Employees...</option>
                                                @foreach($users as $employees)
                                                    <option value="{{ $employees->id }}" {{ $employees->id == $userSelected ? 'selected' : '' }}>{{ $employees->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="quarterSelected">Quarter :</label>
                                            <select class="form-control" id="quarterSelected" name="quarter" required>
                                                @foreach ($quarters as $quarter)
                                                    <option value="{{ $quarter->id }}" {{ $quarter->id == $selectedQuarter ? 'selected' : '' }}>
                                                        {{ $quarter->months }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="yearSelected">Periode :</label>
                                            <select class="form-control" id="yearSelected" name="year" required>
                                                @foreach (array_reverse($yearsBefore) as $year)
                                                    <option value="{{ $year }}" {{ $year == $yearSelected ? 'selected' : '' }}>
                                                        {{ $year }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-1 d-flex align-self-end justify-content-start">
                                        <div class="form-group">
                                            <div class="align-self-center">
                                                <input type="submit" class="btn btn-primary" value="Show"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="pb-2 mb-3 border-bottom">
    Available Achievements
</div>
@if($kpis->isNotEmpty())
<section>
    <div class="indicators">
        @foreach ($kpis as $kpi)
        <a href="{{ route('monitor-pencapaian-kpi', [$kpi->id, $selectedQuarter, $yearSelected]) }}">
            <div class="indicator" style="border-radius: 5%;">
                <div class="indicator__name bg-dark text-white">{{ Str::limit($kpi->indicator, 20, '...') }}</div>
                <div class="indicator__data">
                    @php
                        if($kpi->isPercentage){
                            // Percentage-based KPI
                            $kpiTarget = $kpi->target; // Cap the target at 100%
                            $averageScore = $kpi->pencapaian->count() > 0
                                            ? $kpi->pencapaian->sum('score') / $kpi->pencapaian->count()
                                            : 0;
                            $achieved = ($kpiTarget > 0) ? min(($averageScore / $kpiTarget) * 100, 100) : 0;
                        }else{
                            $achieved = $kpi->pencapaian->sum('score');
                        }
                    @endphp
                    <div class="data__entry">
                        <div class="mb-1 @if(($kpi->isPercentage == true ? $kpi->target : $kpi->target / 4) <= $achieved) text-success @else text-danger @endif">Target :</div>
                        <div class="data__description">{{ Str::limit($kpi->goal, 20, '...') }}</div>
                        <div class="data__amount">{{ Str::limit(number_format($kpi->isPercentage == true ? $kpi->target : $kpi->target / 4, 0, ',', '.'), 14, '...') }} {{ $kpi->isPercentage == true ? '%' : '' }}</div>
                    </div>
                    <div class="data__entry">
                        <div class="data__description">Tercapai :</div>
                        <div class="data__spend">{{ Str::limit(number_format($achieved, 0, ',', '.'), 20, '...') }} {{ $kpi->isPercentage == true ? '%' : '' }}</div>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</section>
@else
<div class="alert alert-warning alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>
        <h5 class="mb-2">No Data Available</h5>
    </strong>
</div>
@endif
<div class="animated fadeIn mt-2">
    <div class="row">
        <div class="col-md-12">
            <div class="pb-2 mb-2 mt-4 border-bottom">
                Overall Realization
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4 mt-2">
                <div class="card-header">
                    <span class="text-secondary font-weight-bold">Quarterly KPI Realization</span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 d-flex justify-content-center">
                            <a class="progress-circle-wrapper animateBox">
                                <div class="progress-circle p{{ round($overallProgress, 0) }}
                                @if(round($overallProgress, 2) >= 50) over50 @endif
                                @if($overallProgress <= 33) low
                                @elseif($overallProgress <= 66) medium
                                @else high
                                @endif">
                                    <span>{{ round($overallProgress, 2) }}%</span>
                                    <div class="left-half-clipper">
                                        <div class="first50-bar"></div>
                                        <div class="value-bar"></div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-8">
                            <div class="d-flex flex-column justify-content-center h-100">
                                <p class="text-secondary font-weight-bold mb-2">
                                    This is your KPI Realization for the period: {{ $quarterRow->months }}.
                                </p>
                                <p>
                                    Keep up the excellent work! Your current progress shows your dedication, and there’s always room to excel further. Let’s aim higher and achieve even more in the next phase.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4 mt-2">
                <div class="card-header">
                    <span class="text-secondary font-weight-bold">Yearly KPI Realization</span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 d-flex justify-content-center">
                            <a class="progress-circle-wrapper animateBox">
                                <div class="progress-circle p{{ round($overallProgressYearly, 0) }}
                                @if(round($overallProgressYearly, 2) >= 50) over50 @endif
                                @if($overallProgressYearly <= 33) low
                                @elseif($overallProgressYearly <= 66) medium
                                @else high
                                @endif">
                                    <span>{{ round($overallProgressYearly, 2) }}%</span>
                                    <div class="left-half-clipper">
                                        <div class="first50-bar"></div>
                                        <div class="value-bar"></div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-8">
                            <div class="d-flex flex-column justify-content-center h-100">
                                <p class="text-secondary font-weight-bold mb-2">
                                    This is your KPI Realization for the period: {{ $yearSelected }}.
                                </p>
                                <p>
                                    Keep up the excellent work! Your current progress shows your dedication, and there’s always room to excel further. Let’s aim higher and achieve even more in the next phase.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="inputDataModal" tabindex="-1" role="dialog" aria-labelledby="inputDataModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex flex-row align-items-center justify-content-between">
                <h5 class="modal-title" id="inputDataModalLabel">Input Data</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" enctype="multipart/form-data" action="{{ route('kpis.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="col-md-12 zoom90">
                        <div class="form-group">
                            <label for="kpi">KPI</label>
                            <input type="text" class="form-control" id="kpi" name="kpi" placeholder="Yearly Revenue..." required>
                        </div>
                        <div class="form-group">
                            <label for="target">Goal</label>
                            <input type="text" class="form-control" id="target" name="target" placeholder="Gain new subscribers..." required>
                        </div>
                        <div class="form-group">
                            <label for="target">Target</label>
                            <input type="text" class="form-control" id="target" name="target" placeholder="1000" required>
                        </div>
                        <div class="form-group">
                            <label for="periode">Periode</label>
                            <select class="form-control" id="periode" name="periode" required>
                                @foreach (array_reverse($yearsBefore) as $year)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endforeach
                            </select>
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

<script>
    function confirmDelete(itemId) {
        event.preventDefault();
        swal({
            title: "Are you sure?",
            text: "Once deleted, you will not be able to recover this KPI!",
            Logo: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                document.getElementById('delete-kpi-' + itemId).submit();
            }
        });
    }
</script>
<script type="text/javascript">
function confirmDuplicate() {
    swal({
        title: "Are you sure?",
        text: "Do you want to duplicate the KPIs for {{ $yearSelected }}?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
    .then((willDuplicate) => {
        if (willDuplicate) {
            document.getElementById('duplicateKpisForm').submit();
        } else {
            swal("Your KPIs were not duplicated.");
        }
    });
}
</script>
@endsection
