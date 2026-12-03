@if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label>Name</label>
<input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required>

<label>Email</label>
<input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>

<label>Phone Number</label>
<input type="text" name="phone_num" value="{{ old('phone_num', $user->phone_num ?? '') }}">

<label>Password @isset($user)(leave blank to keep current)@endisset</label>
<input type="password" name="password" @empty($user) required @endempty>

<label>Confirm Password</label>
<input type="password" name="password_confirmation">
