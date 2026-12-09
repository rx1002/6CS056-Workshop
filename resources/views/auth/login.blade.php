<h1>Login</h1>

<form action="{{ url('/login') }}" method="POST">
    @csrf

    <input type="email" name="email" placeholder="Email">

    <input type="password" name="password" placeholder="Password">

    @error('email')
        <p>{{ $message }}</p>
    @enderror

    <button type="submit">Login</button>
</form>

<a href="{{ route('register') }}">Create an account</a>
