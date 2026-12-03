<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users | Lost &amp; Found System</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; color: #333; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { margin-top: 0; }
        p { color: #666; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input { display: block; width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 5px; }
        button, .btn { display: inline-block; padding: 11px 18px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 14px; }
        button:hover, .btn:hover { background: #1d4ed8; }
        .back { display: inline-block; margin-top: 20px; margin-left: 12px; color: #2563eb; text-decoration: none; }
        .error { color: #dc2626; font-size: 14px; }
        .success { color: green; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 14px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #eef2f7; }
        .actions a { margin-right: 12px; color: blue; text-decoration: none; }
        .delete-btn { background: #dc2626; padding: 6px 12px; }
        form.inline { display: inline; }
        .search { display: flex; gap: 8px; margin-top: 15px; }
        .search input { margin-top: 0; max-width: 300px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Users</h1>
        <p>Manage all users of the system.</p>

        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        <a href="{{ route('users.create') }}" class="btn">+ Add New User</a>

        <form action="{{ route('users.index') }}" method="GET" class="search">
            <input type="text" name="search" placeholder="Search name or email" value="{{ request('search') }}">
            <button type="submit">Search</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone_num ?? '-' }}</td>
                        <td class="actions">
                            <a href="{{ route('users.edit', $user) }}">Edit</a>
                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this user?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
