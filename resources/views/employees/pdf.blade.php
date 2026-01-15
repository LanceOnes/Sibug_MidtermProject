<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Employees Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #152032;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #152032;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .filter-info {
            margin-bottom: 10px;
            color: #666;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Employees Report</h1>
        <p>Generated on {{ date('F d, Y H:i:s') }}</p>
        @if($department)
            <p>Filtered by: {{ $department->name }} Department</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Position</th>
                <th>Department</th>
                <th>Hire Date</th>
                <th>Salary</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $employee)
                <tr>
                    <td>{{ $employee->full_name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->phone ?? 'N/A' }}</td>
                    <td>
                        @if($employee->position_id && $employee->positionRelation)
                            {{ $employee->positionRelation->name }}
                        @else
                            {{ $employee->getAttributes()['position'] ?? 'N/A' }}
                        @endif
                    </td>
                    <td>{{ $employee->department ? $employee->department->name : 'N/A' }}</td>
                    <td>{{ $employee->hire_date->format('M d, Y') }}</td>
                    <td>{{ $employee->salary ? '$' . number_format($employee->salary, 2) : 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">No employees found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
