<nav class="navbar bg-white border-bottom px-4">
    <h5 class="fw-bold text-primary ">Laundry Management System</h5>

    
        
    

<div class="dropdown">
    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
       data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-person-circle fs-4 me-2"></i>
        <strong>{{ auth()->user()->name }}</strong>
    </a>

    <ul class="dropdown-menu dropdown-menu-end text-small shadow">
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="dropdown-item text-danger" type="submit">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</div>

</div>
</nav>
