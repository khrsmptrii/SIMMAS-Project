<!-- Tombol toggle sidebar (hanya muncul di HP) -->
<button class="btn btn-primary d-md-none m-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
    <i class="bi bi-list"></i>
</button>

<!-- Sidebar -->
<div class="offcanvas-md offcanvas-start bg-primary text-white p-3" tabindex="-1" id="sidebarMenu"
    style="width:220px; min-height:100vh;">
    <div class="offcanvas-header d-md-none">
        <h5 class="offcanvas-title">SIMMAS</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0 d-flex flex-column">
        <h4 class="mb-1 fw-bold">SIMMAS</h4>
        <small>Sistem Manajemen Magang Siswa</small>

        <ul class="nav flex-column mt-4 flex-grow-1">
            <li class="nav-item">
                <a href="/dashboard" class="nav-link text-white">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="/dudi/admin" class="nav-link text-white">
                    <i class="bi bi-buildings me-2"></i> DUDI
                </a>
            </li>
            <li class="nav-item">
                <a href="/users/admin" class="nav-link text-white">
                    <i class="bi bi-people me-2"></i> Pengguna
                </a>
            </li>
            <li class="nav-item">
                <a href="/settings" class="nav-link text-white">
                    <i class="bi bi-gear me-2"></i> Pengaturan
                </a>
            </li>
        </ul>

        <div class="mt-5">
            <a href="/logout" class="nav-link text-white fw-semibold">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </div>
    </div>
</div>