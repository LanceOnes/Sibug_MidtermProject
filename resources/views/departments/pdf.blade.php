<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Departments Report</title>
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
    </style>
</head>
<body>
    <div class="header">
        <h1>Departments Report</h1>
        <p>Generated on {{ date('F d, Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Positions</th>
                <th>Employees</th>
            </tr>
        </thead>
        <tbody>
            @forelse($departments as $department)
                <tr>
                    <td>{{ $department->name }}</td>
                    <td>{{ $department->description ?? 'N/A' }}</td>
                    <td>{{ $department->positions_count }}</td>
                    <td>{{ $department->employees_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">No departments found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
