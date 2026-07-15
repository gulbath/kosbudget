<div class="topbar rounded-bottom-4 shadow-sm mb-4">
    <div>
        <!-- Toggle button for mobile can go here later -->
        <h5 class="mb-0 fw-semibold text-dark">@yield('title', 'Dashboard')</h5>
    </div>
    
    <div class="d-flex align-items-center">
        <!-- Notification -->
        <a href="#" class="text-secondary me-4 position-relative">
            <i class="fa-regular fa-bell fs-5"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                3
            </span>
        </a>

        <!-- User Profile Dropdown -->
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://ui-avatars.com/api/?name=User&background=22C55E&color=fff" alt="User" width="35" height="35" class="rounded-circle me-2">
                <span class="text-dark fw-medium">John Doe</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2" aria-labelledby="dropdownUser">
                <li><a class="dropdown-item" href="#"><i class="fa-regular fa-user me-2"></i> Profil</a></li>
                <li><a class="dropdown-item" href="#"><i class="fa-solid fa-gear me-2"></i> Pengaturan</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="#"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</div>
