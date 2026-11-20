
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Report Details</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            margin-top: 0;
        }

        .details {
            margin-top: 25px;
        }

        .details p {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .details strong {
            display: inline-block;
            width: 160px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .edit {
            background: #2563eb;
        }

        .delete {
            background: #dc2626;
        }

        .back {
            background: #6b7280;
        }

        form {
            margin: 0;
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Item Report Details</h1>
        <p>View information about the lost or found item.</p>

        <div class="details">
            <p><strong>Report ID:</strong> {{ $itemReport->id }}</p>
            <p><strong>Item Name:</strong> {{ $itemReport->item_name }}</p>
            <p><strong>Category:</strong> {{ $itemReport->category->category_name ?? 'N/A' }}</p>
            <p><strong>Description:</strong> {{ $itemReport->description }}</p>
            <p><strong>Report Type:</strong> {{ $itemReport->report_type }}</p>
            <p><strong>Location:</strong> {{ $itemReport->location }}</p>
            <p><strong>Date Reported:</strong> {{ $itemReport->date_reported }}</p>
            <p><strong>Status:</strong> {{ $itemReport->status }}</p>
            <p><strong>Reported By:</strong> {{ $itemReport->user->name ?? 'N/A' }}</p>
        </div>

        <div class="actions">

            <a href="/item-reports/{{ $itemReport->id }}/edit" class="btn edit">
                Edit Report
            </a>

            <form action="/item-reports/{{ $itemReport->id }}"
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this report?');">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn delete">
                    Delete Report
                </button>
            </form>

            <a href="/item-reports" class="btn back">
                Back to Reports
            </a>

        </div>

    </div>
</body>
</html>
