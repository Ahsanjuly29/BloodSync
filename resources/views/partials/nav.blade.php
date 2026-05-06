<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-red fs-4" href="{{ route('home') }}">
            <i class="fas fa-tint me-1"></i> ঐক্য ব্লাড ইউনিট
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="target"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link fw-medium {{ request()->routeIs('home') ? 'text-red' : '' }}"
                        href="{{ route('home') }}">হোম</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium {{ request()->routeIs('search.index') ? 'text-red' : '' }}"
                        href="{{ route('search.index') }}">ডোনার খুঁজুন</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium {{ request()->routeIs('donation.create') ? 'text-red' : '' }}"
                        href="{{ route('donation.create') }}">অনুদান</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium {{ request()->routeIs('contact') ? 'text-red' : '' }}"
                        href="{{ route('contact') }}">যোগাযোগ</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-3">
                    <select class="form-select form-select-sm border-0 shadow-none fw-medium text-muted">
                        <option value="bn">BN</option>
                        <option value="en">EN</option>
                    </select>
                </li>
                @guest
                    <li class="nav-item">
                        <a class="btn-rounded-red text-decoration-none d-inline-block" href="{{ route('login') }}">সাইন
                            ইন</a>
                    </li>
                @else
                    @can('admin')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle fw-medium" href="#" id="adminDropdown" role="button"
                                data-bs-toggle="dropdown">
                                Admin
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.reports') }}">Reports</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.payments') }}">Donations</a></li>
                            </ul>
                        </li>
                    @endcan

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-medium" href="#" id="userDropdown" role="button"
                            data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('user.dashboard') }}">ড্যাশবোর্ড</a></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item" type="submit">লগআউট</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
