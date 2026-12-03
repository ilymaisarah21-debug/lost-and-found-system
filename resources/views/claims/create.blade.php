
<!DOCTYPE html>
<html>
<head>
    <title>Submit Claim</title>
</head>
<body>

    <h1>Submit a Claim</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('claims.store') }}" method="POST">
        @csrf

        <label>Select Item Report:</label>
        <br>

        <select name="item_report_id" required>
            <option value="">-- Select an Item --</option>

            @foreach ($itemReports as $item)
                <option value="{{ $item->id }}"
                    {{ old('item_report_id') == $item->id ? 'selected' : '' }}>
                    Item Report #{{ $item->id }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Claim Description:</label>
        <br>

        <textarea name="claim_description"
                  rows="5"
                  cols="40"
                  required>{{ old('claim_description') }}</textarea>

        <br><br>

        <button type="submit">Submit Claim</button>

    </form>

    <br>

    <a href="{{ route('claims.index') }}">Back to Claims</a>

</body>
</html>
