<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; color: #333; }
        .container { max-width: 650px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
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
        <h1>Edit User</h1>
        <p>Update the details of this user.</p>

        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            @include('users._form')
            <br><br>
            <button type="submit">Update</button>
            <a href="{{ route('users.index') }}" class="back">← Back to Users</a>
        </form>
    </div>
</body>
</html>
