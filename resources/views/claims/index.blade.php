<!DOCTYPE html>
<html>
<head>
    <title>Claims Management</title>
</head>
<body>

    <h1>Claims Management</h1>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('claims.create') }}">Submit New Claim</a>

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Claim ID</th>
                <th>User</th>
                <th>Item Report</th>
                <th>Description</th>
                <th>Status</th>
                <th>Date Submitted</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($claims as $claim)
                <tr>
                    <td>{{ $claim->id }}</td>
                    <td>{{ $claim->user->name ?? 'N/A' }}</td>
                    <td>{{ $claim->item_report_id }}</td>
                    <td>{{ $claim->claim_description }}</td>
                    <td>{{ $claim->status }}</td>
                    <td>{{ $claim->created_at }}</td>

                    <td>
                        <a href="{{ route('claims.edit', $claim->id) }}">
                            Edit
                        </a>

                        <form action="{{ route('claims.destroy', $claim->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this claim?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No claims found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
