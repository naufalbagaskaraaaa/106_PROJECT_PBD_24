<nav>
    Halo Mas, <b>{{ request()->cookie('username') }}</b> 
    <span class="badge bg-primary">
        {{ request()->cookie('role') }}
    </span> 
    <a href="{{ url('/logout') }}">Logout</a>
</nav>