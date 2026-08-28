<nav class="topbar">

    <div class="d-flex align-items-center">

        <!-- Sidebar Toggle -->

        <button class="btn btn-sm btn-primary toggle-sidebar me-3">

            <i class="bi bi-list fs-5"></i>

        </button>

        <!-- Page Title -->

        <h4 class="mb-0 fw-semibold text-white">

            @yield('page-title', 'Dashboard')

        </h4>

    </div>

    <form action="{{ route('admin.admin.logout') }}" method="POST" style="display:inline;">
    @csrf

    <button type="submit" class="btn btn-danger">
        Logout
    </button>
</form>

    <div class="d-flex align-items-center gap-3">

        <!-- Search -->

        <div class="d-none d-lg-block">

            <div class="input-group">

                <span class="input-group-text bg-dark border-secondary text-white">

                    <i class="bi bi-search"></i>

                </span>

                <input type="text"
                    class="form-control border-secondary"
                    placeholder="Search...">

            </div>

        </div>

        <!-- Notification -->

        <div class="dropdown">

            <button class="btn btn-dark position-relative"
                data-bs-toggle="dropdown">

                <i class="bi bi-bell fs-5"></i>

                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

                    3

                </span>

            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow">

                <li>

                    <h6 class="dropdown-header">

                        Notifications

                    </h6>

                </li>

                <li>

                    <a class="dropdown-item" href="#">

                        New Booking Received

                    </a>

                </li>

                <li>

                    <a class="dropdown-item" href="#">

                        New Enquiry

                    </a>

                </li>

                <li>

                    <a class="dropdown-item" href="#">

                        Payment Completed

                    </a>

                </li>

            </ul>

        </div>

        <!-- Profile -->

        <div class="dropdown">

            <button class="btn btn-dark d-flex align-items-center"
                data-bs-toggle="dropdown">



                <span class="text-white">

                    Admin

                </span>

                <i class="bi bi-chevron-down ms-2"></i>

            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow">

                <li>

                    <a class="dropdown-item" href="#">

                        <i class="bi bi-person-circle me-2"></i>

                        My Profile

                    </a>

                </li>

                <li>

                    <a class="dropdown-item" href="#">

                        <i class="bi bi-gear me-2"></i>

                        Settings

                    </a>

                </li>

                <li><hr class="dropdown-divider"></li>

                <li>

                    <a class="dropdown-item text-danger" href="#">

                        <i class="bi bi-box-arrow-right me-2"></i>

                        Logout

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>