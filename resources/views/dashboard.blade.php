@extends('layouts.main')

@section('active-dashboard')
active font-weight-bold
@endsection

@section('content')
@if ($message = Session::get('quotes'))
<div class="alert alert-success alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{!! $message !!}</strong>
</div>
@endif

@if ($message = Session::get('warning-upload'))
<div class="alert alert-danger alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{!! $message !!}</strong>
</div>
@endif

@if ($message = Session::get('warning-upload-picture'))
<div class="alert alert-warning alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>
    <strong>{!! $message !!}</strong>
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
<div class="d-sm-flex align-items-center zoom90 justify-content-between">
    <div>
        <h1 class="h3 mb-2 font-weight-bold">Welcome to Dashboard : PT Konsulindo Informatika Perdana</h1>
        <p class="mb-4">We're glad to have you as part of our team. Explore your dashboard to get started!</a></p>
    </div>
    <div class="d-sm-flex"> <!-- Add this div to wrap the buttons -->
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-secondary shadow-sm text-white"><i class="fa fa-backward"></i> &nbsp;Back to Home</a>
    </div>
</div>

<div class="row">
    <div class="col-md-9">
        <div class="row">
            <div class="col-lg-4 col-md-6 animateBox">
                <a href="" class="clickable-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-1">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text" id="totalEmployees"><span> 0</span></div>
                                        <div class="stat-heading">Total Employees</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 animateBox">
                <a href="" class="clickable-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-2">
                                    <i class="fas fa-id-card"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text" id="totalDepartment"><span> 0</span></div>
                                        <div class="stat-heading">Total Department</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 animateBox">
                <a href="" class="clickable-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-3">
                                    <i class="fas fa-snowman"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text" id="totalHolidayThisMonth"><span> 0</span></div>
                                        <div class="stat-heading">Total Holiday <span class="monthName font-weight-bold"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 animateBox">
                <a href="" class="clickable-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-1">
                                    <i class="fas fa-plane-departure"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text" id="totalEmployeesOnLeaveToday"><span> 0</span></div>
                                        <div class="stat-heading">On Leave Today</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 animateBox">
                <a href="" class="clickable-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-2">
                                    <i class="fas fa-user-times"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text" id="totalEmployeesProbation"><span> 0</span></div>
                                        <div class="stat-heading">Total Probation Employees</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 animateBox">
                <a href="" class="clickable-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-3">
                                    <i class="fas fa-paper-plane"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text" id="totalPendingLeaveRequestApproval"><span> 0</span></div>
                                        <div class="stat-heading">Pending Leave Request</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 animateBox">
                <a href="" class="clickable-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-1">
                                    <i class="fas fa-user-clock"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text" id="totalEmployeesCheckedInToday"><span> 0</span></div>
                                        <div class="stat-heading">Total Check In Today</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 animateBox">
                <a href="" class="clickable-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-2">
                                    <i class="fas fa-project-diagram"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text" id="totalProjectActive"><span> 0</span></div>
                                        <div class="stat-heading">Total Project Active <span class="monthName font-weight-bold"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 animateBox">
                <a href="" class="clickable-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-3">
                                    <i class="fas fa-users-slash"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text" id="totalEmployeesExit"><span> 0</span></div>
                                        <div class="stat-heading">Total Employees Exit</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 animateBox">
                <a href="" class="clickable-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-1">
                                    <i class="fas fa-money-check-alt"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text" id="totalReimbursementFormThisMonth"><span> 0</span></div>
                                        <div class="stat-heading">Total Reimbursement Form <span class="monthName font-weight-bold"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 animateBox">
                <a href="" class="clickable-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-2">
                                    <i class="fas fa-hand-holding-usd"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text" id="totalDisbursementAmount"><span> 0</span></div>
                                        <div class="stat-heading">Total Reimbursement Amount <span class="monthName font-weight-bold"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 animateBox">
                <a href="" class="clickable-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-3">
                                    <i class="fas fa-people-carry"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text" id="totalAssignmentActive"><span> 0</span></div>
                                        <div class="stat-heading">Employees Assignment Active <span class="monthName font-weight-bold"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="row align-items-center p-4">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="stcw">Month :</label>
                        <select class="form-control" id="month" name="month">
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}" {{ $m == date('n') ? 'selected' : '' }}>
                                    {{ date("F", mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="type">Year :</label>
                        <select class="form-control" id="year" name="year">
                            @foreach(range(date('Y'), date('Y') - 5) as $y)
                                <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <canvas id="canvas" width="400" height="400" style="background-color: transparent;"></canvas>
                <div id="digital-clock" style="text-align: center; font-size: 24px; font-weight: bold; margin-top: 10px;"></div>
                <div id="date-display" style="text-align: center; font-size: 18px; margin-top: 5px;"></div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-6">
                <div class="card2 shadow">
                    <div class="card-header2 d-flex align-items-center">
                        <h4 class="mb-0">Employees Check In Time</h4>
                    </div>
                    <div class="card-block2 bg-white">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card-body d-flex justify-content-center align-items-center">
                                    <div id="barChart" style="height: 1000px; width: 100%;"></div>
                                </div>
                            </div>
                        </div> <!-- /.row -->
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card2 shadow">
                    <div class="card-header2 d-flex align-items-center">
                        <h4 class="mb-0">Project Assignment Allocation</h4>
                    </div>
                    <div class="card-block2 bg-white">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card-body d-flex justify-content-center align-items-center">
                                    <div id="projectAllocationChart" style="height: 370px; width: 100%;"></div>
                                </div>
                            </div>
                        </div> <!-- /.row -->
                    </div>
                </div>

                <div class="card2 shadow">
                    <div class="card-header2 d-flex align-items-center">
                        <h4 class="mb-0">Monthly Disbursement Amount</h4>
                    </div>
                    <div class="card-block2 bg-white">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card-body d-flex justify-content-center align-items-center">
                                    <div id="disbursementAmountChart" style="height: 370px; width: 100%;"></div>
                                </div>
                            </div>
                        </div> <!-- /.row -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
#revenue-tag {
    font-weight: inherit !important;
    border-radius: 0px !important;
}

#header2 {
    border-bottom: 5px solid rgb(109, 109, 109);
    color: rgb(109, 109, 109);
    margin-bottom: 1.5rem;
    padding: 1rem 0;
}
.card2 {
    border: 0rem;
    border-radius: 0rem;
}

.card-header2 {
    background-color: rgb(76, 132, 206);
    border-radius: 0 !important;
    color:	white;
    margin-bottom: 0;
    padding:	1rem;
}

.card-block2 {
    border: 1px solid #cccccc;
    margin-bottom: 30px;
}
#revenue-column-chart, #products-revenue-pie-chart, #orders-spline-chart {
    height: 300px;
    width: 100%;
}
</style>
<script>
document.addEventListener("DOMContentLoaded", function() {
    function fetchDataAndRenderChart() {
        let month = document.getElementById("month").value;
        let year = document.getElementById("year").value;

        $.ajax({
            url: `/api/check-in-data/${month}/${year}`,
            method: "GET",
            dataType: "json",
            success: function(data) {
                let dateLabels = [];
                let timeSlots = {};

                let daysInMonth = new Date(year, month, 0).getDate();
                let availableTimeRanges = [
                    "08:00-09:00", "09:00-10:00", "10:00-11:00",
                    "11:00-12:00", "12:00-13:00", "13:00-14:00",
                    "14:00-15:00", "15:00-16:00", "16:00-17:00",
                    "17:00-18:00", "18:00-19:00"
                ];

                for (let i = 1; i <= daysInMonth; i++) {
                    let dateLabel = `${i} ${new Date(year, month - 1, i).toLocaleString('en-US', { month: 'long' })}`;
                    dateLabels.push(dateLabel);
                    timeSlots[dateLabel] = {};

                    availableTimeRanges.forEach(range => {
                        timeSlots[dateLabel][range] = 0;
                    });
                }

                // Map API response
                data.forEach(item => {
                    let day = parseInt(item.day);
                    let timeRange = item.check_in_range;
                    let count = item.employee_count;

                    let formattedDate = `${day} ${new Date(year, month - 1, day).toLocaleString('en-US', { month: 'long' })}`;

                    if (timeSlots[formattedDate][timeRange] === undefined) {
                        timeSlots[formattedDate][timeRange] = 0;
                    }
                    timeSlots[formattedDate][timeRange] += count;
                });

                let datasets = [];
                let colors = ["#4F81BC", "#C0504D", "#9BBB59", "#8064A2", "#4BACC6", "#F79646"];

                availableTimeRanges.forEach((range, index) => {
                    datasets.push({
                        type: "stackedBar",
                        name: range,
                        showInLegend: true,
                        dataPoints: dateLabels.map(date => ({
                            label: date,
                            y: timeSlots[date][range] || 0,
                            toolTipContent: `${date}<br><strong>${range}</strong>: {y} Employees`
                        })),
                        color: colors[index % colors.length]
                    });
                });

                let chart = new CanvasJS.Chart("barChart", {
                    animationEnabled: true,
                    theme: "light2",
                    axisX: {
                        interval: 1
                    },
                    axisY: {
                        title: "Number of Employees"
                    },
                    toolTip: {
                        shared: true
                    },
                    legend: {
                        cursor: "pointer"
                    },
                    data: datasets
                });

                chart.render();
            },
            error: function(err) {
                console.error("Error fetching data:", err);
            }
        });
    }

    $("#month, #year").on("change", fetchDataAndRenderChart);
    fetchDataAndRenderChart();

    function fetchPieChart() {
        let month = document.getElementById("month").value;
        let year = document.getElementById("year").value;

        $.ajax({
            url: `/api/project-allocation/${month}/${year}`,
            method: "GET",
            dataType: "json",
            success: function(data) {
                let dataPoints = [];

                data.forEach(item => {
                    dataPoints.push({
                        y: item.employee_count,
                        label: item.company_project ? item.company_project.project_name : "Unknown Project",
                        toolTipContent: "<strong>{label}</strong><br>Employees: {y}"
                    });
                });

                let chart = new CanvasJS.Chart("projectAllocationChart", {
                    animationEnabled: true,
                    theme: "light2",
                    data: [{
                        type: "pie",
                        showInLegend: true,
                        legendText: "{label}",
                        dataPoints: dataPoints
                    }]
                });

                chart.render();
            },
            error: function(err) {
                console.error("Error fetching data:", err);
            }
        });
    }

    $("#month, #year").on("change", fetchPieChart);
    fetchPieChart();

    function fetchDisbursementAmount() {
        let year = document.getElementById("year").value;

        $.ajax({
            url: `/api/disbursement/${year}`,
            method: "GET",
            dataType: "json",
            success: function(data) {
                let dataPoints = [];

                data.forEach(item => {
                    dataPoints.push({
                        y: item.amount,
                        label: item.month,
                        toolTipContent: "<strong>{label}</strong><br>Total Amount: {y} IDR"
                    });
                });

                let chart = new CanvasJS.Chart("disbursementAmountChart", {
                    animationEnabled: true,
                    theme: "light2",
                    axisY: {
                        title: "Amount (IDR)",
                        valueFormatString: "#,##0",
                    },
                    axisX: {
                        title: "Month",
                        interval: 1
                    },
                    data: [{
                        type: "column",
                        showInLegend: false,
                        dataPoints: dataPoints
                    }]
                });

                chart.render();
            },
            error: function(err) {
                console.error("Error fetching data:", err);
            }
        });
    }

    $("#year").on("change", fetchDisbursementAmount);
    fetchDisbursementAmount();
});

function fetchDashboardData(month, year) {
    $.ajax({
        url: `/api/card-values/${month}/${year}`,
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            $('#totalEmployees span').text(response.totalEmployees);
            $('#totalDepartment span').text(response.totalDepartment);
            $('#totalHolidayThisMonth span').text(response.totalHolidayThisMonth);
            $('#totalEmployeesOnLeaveToday span').text(response.totalEmployeesOnLeaveToday);
            $('#totalEmployeesProbation span').text(response.totalEmployeesProbation);
            $('#totalPendingLeaveRequestApproval span').text(response.totalPendingLeaveRequestApproval);
            $('#totalEmployeesCheckedInToday span').text(response.totalEmployeesCheckedInToday);
            $('#totalProjectActive span').text(response.totalProjectActive);
            $('#totalEmployeesExit span').text(response.totalEmployeesExited);
            $('#totalReimbursementFormThisMonth span').text(response.totalReimbursementFormThisMonth);
            $('#totalAssignmentActive span').text(response.totalAssignmentActive);
            $('#totalDisbursementAmount span').text(response.totalDisbursementAmount);
        },
        error: function(xhr, status, error) {
            console.error('Error fetching dashboard data:', error);
        }
    });
}

$(document).ready(function() {
    // Get the current month (01-12) and year dynamically
    let currentMonth = String(new Date().getMonth() + 1).padStart(2, '0'); // Ensure two digits
    let currentYear = new Date().getFullYear();

    // Fetch data initially with the current month and year
    fetchDashboardData(currentMonth, currentYear);

    // Fetch data when #month or #year changes
    $("#month, #year").on("change", function() {
        let selectedMonth = $("#month").val() || currentMonth; // Default to current month if empty
        let selectedYear = $("#year").val() || currentYear; // Default to current year if empty

        fetchDashboardData(selectedMonth, selectedYear);
    });

    function updateMonthName() {
        let monthName = "on " + $("#month option:selected").text(); // Add 'on' prefix
        $(".monthName").text(monthName); // Update all spans with class 'monthName'
    }

    // Run on page load
    updateMonthName();

    // Run when month dropdown changes
    $("#month").on("change", updateMonthName);
});

const canvas = document.getElementById("canvas");
const ctx = canvas.getContext("2d");
let radius = canvas.height / 2;
ctx.translate(radius, radius);
radius = radius * 0.90;

setInterval(drawClock, 1000);

function drawClock() {
    drawFace(ctx, radius);
    drawNumbers(ctx, radius);
    drawTime(ctx, radius);
    updateDigitalClock();
}

function drawFace(ctx, radius) {
    const grad = ctx.createRadialGradient(0, 0, radius * 0.95, 0, 0, radius * 1.05);
    grad.addColorStop(0, '#333');
    grad.addColorStop(0.5, 'white');
    grad.addColorStop(1, '#333');
    ctx.beginPath();
    ctx.arc(0, 0, radius, 0, 2 * Math.PI);
    ctx.fillStyle = 'white';
    ctx.fill();
    ctx.strokeStyle = grad;
    ctx.lineWidth = radius * 0.1;
    ctx.stroke();
    ctx.beginPath();
    ctx.arc(0, 0, radius * 0.1, 0, 2 * Math.PI);
    ctx.fillStyle = '#333';
    ctx.fill();
}

function drawNumbers(ctx, radius) {
    ctx.font = radius * 0.15 + "px arial";
    ctx.textBaseline = "middle";
    ctx.textAlign = "center";
    for (let num = 1; num < 13; num++) {
        let ang = num * Math.PI / 6;
        ctx.rotate(ang);
        ctx.translate(0, -radius * 0.85);
        ctx.rotate(-ang);
        ctx.fillText(num.toString(), 0, 0);
        ctx.rotate(ang);
        ctx.translate(0, radius * 0.85);
        ctx.rotate(-ang);
    }
}

function drawTime(ctx, radius) {
    const now = new Date();
    let hour = now.getHours();
    let minute = now.getMinutes();
    let second = now.getSeconds();

    hour = hour % 12;
    hour = (hour * Math.PI / 6) + (minute * Math.PI / (6 * 60)) + (second * Math.PI / (360 * 60));
    drawHand(ctx, hour, radius * 0.5, radius * 0.07);

    minute = (minute * Math.PI / 30) + (second * Math.PI / (30 * 60));
    drawHand(ctx, minute, radius * 0.8, radius * 0.07);

    second = (second * Math.PI / 30);
    drawHand(ctx, second, radius * 0.9, radius * 0.02);
}

function drawHand(ctx, pos, length, width) {
    ctx.beginPath();
    ctx.lineWidth = width;
    ctx.lineCap = "round";
    ctx.moveTo(0, 0);
    ctx.rotate(pos);
    ctx.lineTo(0, -length);
    ctx.stroke();
    ctx.rotate(-pos);
}

// Function to update digital clock and date
function updateDigitalClock() {
    const now = new Date();

    // Format time (HH:mm)
    let hours = now.getHours();
    let minutes = now.getMinutes();
    hours = hours < 10 ? "0" + hours : hours;
    minutes = minutes < 10 ? "0" + minutes : minutes;
    document.getElementById("digital-clock").innerText = `${hours}:${minutes}`;

    // Format date (Day, DD Month YYYY)
    const days = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
    const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    let dayName = days[now.getDay()];
    let day = now.getDate();
    let month = months[now.getMonth()];
    let year = now.getFullYear();
    document.getElementById("date-display").innerText = `${dayName}, ${day} ${month} ${year}`;
}
</script>
@endsection
