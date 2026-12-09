
<nav style="display: flex; width: 100%; justify-content: space-between; padding: 15px; background-color: lightgray;">

    <a href="/">
        Student Course App
    </a>

    @auth
        <a href="/courses">
            Courses
        </a>

        <a href="/students">
            Students
        </a>

        <form action="/logout" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth

    @guest
        <a href="/login">
            Login
        </a>

        <a href="/register">
            Register
        </a>
    @endguest

</nav>
