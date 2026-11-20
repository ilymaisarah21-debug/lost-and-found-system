<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Item Report</title>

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
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h1 {
            margin-top: 0;
        }

        p {
            color: #666;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select, textarea {
            display: block;
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-family: Arial, sans-serif;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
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

        button:hover {
            background: #1d4ed8;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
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

        <h1>Create Item Report</h1>
        <p>Enter the details of the lost or found item.</p>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/item-reports" method="POST">
            @csrf

            <label>Item Name</label>
            <input type="text" name="item_name"
                   value="{{ old('item_name') }}" required>

            <label>Category</label>
            <select name="category_id" required>
                <option value="">Select Category</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->category_name }}
                    </option>
                @endforeach
            </select>

            <label>Description</label>
            <textarea name="description" required>{{ old('description') }}</textarea>

            <label>Report Type</label>
            <select name="report_type" required>
                <option value="">Select Type</option>
                <option value="Lost" {{ old('report_type') == 'Lost' ? 'selected' : '' }}>Lost</option>
                <option value="Found" {{ old('report_type') == 'Found' ? 'selected' : '' }}>Found</option>
            </select>

            <label>Location</label>
            <input type="text" name="location"
                   value="{{ old('location') }}" required>

            <label>Date Reported</label>
            <input type="date" name="date_reported"
                   value="{{ old('date_reported') }}" required>

            <label>Image Path (Optional)</label>
            <input type="text" name="image"
                   value="{{ old('image') }}">

            <button type="submit">Submit Report</button>
        </form>

        <a href="/item-reports" class="back">
            ← Back to Item Reports
        </a>

    </div>
</body>
</html>


