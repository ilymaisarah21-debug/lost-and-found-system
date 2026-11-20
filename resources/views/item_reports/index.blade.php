
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Reports | Lost & Found System</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 35px;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
        }

        h1 {
            margin-top: 0;
            font-size: 32px;
        }

        p {
            color: #666;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 25px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #eef2f7;
        }

        .actions a {
            margin-right: 12px;
            color: blue;
            text-decoration: none;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        .success {
            color: green;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Item Reports</h1>
        <p>Manage all lost and found item reports.</p>

        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        <a href="/item-reports/create" class="btn">
            + Add New Report
        </a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Report Type</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($itemReports as $report)
                    <tr>
                        <td>{{ $report->id }}</td>
                        <td>{{ $report->item_name }}</td>
                        <td>{{ $report->category->category_name ?? 'N/A' }}</td>
                        <td>{{ $report->report_type }}</td>
                        <td>{{ $report->location }}</td>
                        <td>{{ $report->status }}</td>

                        <td class="actions">
                            <a href="/item-reports/{{ $report->id }}">
                                View
                            </a>

                            <a href="/item-reports/{{ $report->id }}/edit">
                                Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;">
                            No item reports found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</body>
</html>
