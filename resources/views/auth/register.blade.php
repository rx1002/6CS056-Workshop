<h1>Register</h1>

<form action="{{ url('/register') }}" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Name">

    <input type="email" name="email" placeholder="Email">

    <input type="password" name="password" placeholder="Password">

    <input type="password" name="password_confirmation"
           placeholder="Confirm Password">

    @error('email')
        <p>{{ $message }}</p>
    @enderror

    @error('password')
        <p>{{ $message }}</p>
    @enderror

    <button type="submit">Register</button>
</form>

<a href="{{ route('login') }}">Already have an account?</a>
