<h1>Edit Claim</h1>

<form action="{{ route('claims.update', $claim->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Select Item Report:</label>
    <select name="item_report_id" required>
        @foreach ($itemReports as $item)
            <option value="{{ $item->id }}"
                {{ $claim->item_report_id == $item->id ? 'selected' : '' }}>
                Item Report #{{ $item->id }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Claim Description:</label>
    <textarea name="claim_description" required>{{ $claim->claim_description }}</textarea>

    <br><br>

    <button type="submit">Update Claim</button>
</form>

<a href="{{ route('claims.index') }}">Back to Claims</a>
