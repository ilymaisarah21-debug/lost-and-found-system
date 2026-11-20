
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item Report</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        button {
            margin-top: 20px;
            padding: 11px 18px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            margin-left: 12px;
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Edit Item Report</h1>
        <p>Update the details of this item report.</p>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="https://didactic-couscous-4qj7gg7xwgqph7rpw-8000.app.github.dev/item-reports/{{ $itemReport->id }}" method="POST">
            @csrf
            @method('PUT')

            <label>Item Name</label>
            <input type="text" name="item_name"
                value="{{ old('item_name', $itemReport->item_name) }}" required>

            <label>Category</label>
            <select name="category_id" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $itemReport->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->category_name }}
                    </option>
                @endforeach
            </select>

            <label>Description</label>
            <textarea name="description" required>{{ old('description', $itemReport->description) }}</textarea>

            <label>Report Type</label>
            <select name="report_type" required>
                <option value="Lost" {{ old('report_type', $itemReport->report_type) == 'Lost' ? 'selected' : '' }}>Lost</option>
                <option value="Found" {{ old('report_type', $itemReport->report_type) == 'Found' ? 'selected' : '' }}>Found</option>
            </select>

            <label>Location</label>
            <input type="text" name="location"
                value="{{ old('location', $itemReport->location) }}" required>

            <label>Date Reported</label>
            <input type="date" name="date_reported"
                value="{{ old('date_reported', $itemReport->date_reported) }}" required>

            <label>Image Path (Optional)</label>
            <input type="text" name="image"
                value="{{ old('image', $itemReport->image) }}">

            <label>Status</label>
            <input type="text" name="status"
                value="{{ old('status', $itemReport->status) }}" required>

            <button type="submit">Update Report</button>
        </form>

        <a href="{{ route('item-reports.index') }}">
            ← Back to Item Reports
        </a>

    </div>
</body>
</html>
