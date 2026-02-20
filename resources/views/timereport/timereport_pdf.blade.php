<!DOCTYPE html>
<html>
<head>
	<title>Timesheet</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>
<body>
	<style type="text/css">
		table tr td,
		table tr th{
			font-size: 9pt;
		}
		.company-header {
			width: 100%;
			margin-bottom: 20px;
		}
		.company-header table {
			width: 100%;
			border: none;
		}
		.company-header td {
			border: none;
			vertical-align: middle;
		}
		.company-logo {
			width: 120px;
			padding-right: 20px;
		}
		.company-logo img {
			height: 60px;
			width: 120px;
		}
		.company-info {
			text-align: right;
			vertical-align: middle;
		}
		.company-name {
			font-weight: bold;
			font-size: 14pt;
			margin-bottom: 5px;
		}
		.company-address {
			font-size: 9pt;
			margin-bottom: 3px;
		}
		.overtime-row {
			background-color: #ffff99 !important;
		}
		.overtime-label {
			background-color: #ffff00;
			padding: 2px 6px;
			border-radius: 3px;
			font-size: 8pt;
			font-weight: bold;
			margin-left: 5px;
		}
	</style>

	<!-- Kop Surat -->
	<div class="company-header">
		<table cellpadding="0" cellspacing="0">
			<tr>
				<td class="company-logo">
					<img src="{{ public_path('img/PC-01.png') }}" alt="Company Logo" />
				</td>
				<td class="company-info">
					<div class="company-name">PT REZEKI UTAMI SEJAHTERA</div>
					<div class="company-address">Gedung Masindo Lantai 3, Jl. Mampang Prapatan Raya</div>
					<div class="company-address">No. 73A // 021-7989671</div>
				</td>
			</tr>
		</table>
	</div>

	<table class='table table-bordered table-sm'>
		<thead>
			<tr>
				<th>Period</th>
				<th>Year</th>
				<th>Name</th>
				<th>NIK</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td style="width: 50px;">{{date("F", mktime(0, 0, 0, $month, 1))}}</td>
				<td style="width: 50px;">{{$year}}</td>
				<td style="width: 300px;">{{$user_info->name}}</td>
				<td style="width: 50px;">{{$user_info_emp_id}}</td>
			</tr>
		</tbody>
	</table>

	<table class="table table-bordered table-sm">
		<thead style="text-center">
			<tr>
				<th style="width: 10px;">Day</th>
				<th>Date</th>
				<th>Task</th>
				<th style="width: 20px;">Location</th>
				<th>Activity</th>
				<th>From</th>
				<th>To</th>
				<th>Hours</th>
			</tr>
		</thead>
		<tbody>
			<?php $total_work_hours = 0; ?>
			@php $prev_date = null; $row_span = 0; @endphp
			@foreach($timesheet as $key => $timesheets)
				@php
					// Hitung jam kerja untuk menentukan lembur
					$start_time = strtotime($timesheets->ts_from_time);
					$end_time = strtotime($timesheets->ts_to_time);
					$time_diff_seconds = $end_time - $start_time;
					
					if($time_diff_seconds > $getRestHour->amount){
						$time_diff_seconds -= $getRestHour->amount;
					} else {
						$time_diff_seconds -= $time_diff_seconds;
					}
					
					$work_hours = $time_diff_seconds / 3600;
					$is_overtime = $work_hours > 9; // Lembur jika lebih dari 9 jam
				@endphp
				
				@if($prev_date != $timesheets->ts_date)
					@php $row_span = 1; @endphp
					<tr class="{{ $is_overtime ? 'overtime-row' : '' }}">
						<td rowspan="{{ $row_span }}">{{ \Carbon\Carbon::parse($timesheets->ts_date)->format('D') }}</td>
						<td rowspan="{{ $row_span }}">{{ \Carbon\Carbon::parse($timesheets->ts_date)->format('d-M-Y') }}</td>
						<td>{{ $timesheets->ts_task }}</td>
						<td>{{ $timesheets->ts_location }}</td>
						<td>{{ $timesheets->ts_activity }}</td>
						<td>{{ $timesheets->ts_from_time }}</td>
						<td>{{ $timesheets->ts_to_time }}</td>
						<td>
							<?php
							$start_time = strtotime($timesheets->ts_from_time);
							$end_time = strtotime($timesheets->ts_to_time);
							if ($end_time > $start_time) {
								$time_diff_seconds = $end_time - $start_time;
								if($time_diff_seconds > $getRestHour->amount){
									$time_diff_seconds -= $getRestHour->amount;
								} else {
									$time_diff_seconds -= $time_diff_seconds;
								}
								$time_diff_hours = gmdate('H', $time_diff_seconds);
								$time_diff_minutes = substr(gmdate('i', $time_diff_seconds), 0, 2);
								$total_work_hours += ($time_diff_hours + ($time_diff_minutes / 60));
								echo $time_diff_hours.':'.$time_diff_minutes." Hours";
								
								// Tampilkan label lembur
								$work_hours_decimal = $time_diff_hours + ($time_diff_minutes / 60);
								if($work_hours_decimal > 9) {
									echo '<span class="overtime-label">LEMBUR</span>';
								}
							}
							?>
						</td>
					</tr>
				@else
					@php $row_span++; @endphp
					<tr class="{{ $is_overtime ? 'overtime-row' : '' }}">
						<td></td>
						<td></td>
						<td>{{ $timesheets->ts_task }}</td>
						<td>{{ $timesheets->ts_location }}</td>
						<td>{{ $timesheets->ts_activity }}</td>
						<td>{{ $timesheets->ts_from_time }}</td>
						<td>{{ $timesheets->ts_to_time }}</td>
						<td>
							<?php
							$start_time = strtotime($timesheets->ts_from_time);
							$end_time = strtotime($timesheets->ts_to_time);
							if ($end_time > $start_time) {
								$time_diff_seconds = $end_time - $start_time;
								if($time_diff_seconds > $getRestHour->amount){
									$time_diff_seconds -= $getRestHour->amount;
								} else {
									$time_diff_seconds -= $time_diff_seconds;
								}
								$time_diff_hours = gmdate('H', $time_diff_seconds);
								$time_diff_minutes = substr(gmdate('i', $time_diff_seconds), 0, 2);
								$total_work_hours += ($time_diff_hours + ($time_diff_minutes / 60));
								echo $time_diff_hours.':'.$time_diff_minutes." Hours";
								
								// Tampilkan label lembur
								$work_hours_decimal = $time_diff_hours + ($time_diff_minutes / 60);
								if($work_hours_decimal > 9) {
									echo '<span class="overtime-label">LEMBUR</span>';
								}
							}
							?>
						</td>
					</tr>
				@endif
				@php $prev_date = $timesheets->ts_date; @endphp
			@endforeach
		</tbody>
	</table>
	
	<table class="table table-borderless">
		<tbody>
			<tr class="table-sm">
				<td class="m-0 font-weight-bold" width="270px">
					<div>Total Workhours (Include Break Time)</div>
					<div>Total Mandays</div>
					<div>Summary</div>
				</td>
				<td>
					<div>: <?php echo intval($total_work_hours); ?> Hours</div>
					@foreach($results as $result)
						@php
							$array[] = $result->total_rows;
						@endphp
					@endforeach
					@php
						$sum = array_sum($array);
						echo ': '.$sum.' Days';
					@endphp
					@foreach($results as $result)
						<div>: {{ $result->ts_task }} : {{ $result->total_rows }} Days</div>
						@php
							$array[] = $result->total_rows;
						@endphp
					@endforeach
				</td>
			</tr>
		</tbody>
	</table>
	
	<div style="margin-top: 10px; font-size: 8pt;">
		<span class="overtime-label">*Highlight kuning: Lembur</span>
	</div>

</body>
</html>