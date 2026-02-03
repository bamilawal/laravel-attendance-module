<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Attendance Report</title>
<style>
body { font-family: sans-serif; font-size: 12px; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border: 1px solid #000; padding: 5px; text-align: center; }
th { background: #f0f0f0; }
</style>
</head>
<body>
<h3>Attendance Report</h3>
<table>
<thead>
<tr>
<th>Date</th>
<th>Period</th>
<th>Status</th>
<th>Remarks</th>
</tr>
</thead>
<tbody>
@foreach($records as $record)
<tr>
<td>{{ $record['date'] }}</td>
<td>{{ ucfirst($record['period']) }}</td>
<td>{{ ucfirst($record['status']) }}</td>
<td>{{ $record['remarks'] ?? '-' }}</td>
</tr>
@endforeach
</tbody>
</table>
</body>
</html>
