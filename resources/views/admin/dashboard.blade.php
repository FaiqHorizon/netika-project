<form method="POST" action="{{ route('logout') }}">
    @csrf
    <h1> Welcome, Admin </h1>
    <button type="submit" class="btn btn-danger">Logout</button>
</form>