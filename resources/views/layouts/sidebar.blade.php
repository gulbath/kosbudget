<nav id="sidebar">
    <div class="sidebar-header d-flex align-items-center">
        <i class="fa-solid fa-wallet text-primary-custom fs-3 me-2"></i>
        <h4 class="mb-0 fw-bold">KosBudget</h4>
    </div>

    <ul class="list-unstyled components">
        <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        </li>
        <li class="{{ request()->routeIs('incomes.*') ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-arrow-trend-up"></i> Pemasukan</a>
        </li>
        <li class="{{ request()->routeIs('expenses.*') ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-arrow-trend-down"></i> Pengeluaran</a>
        </li>
        <li class="{{ request()->routeIs('budgets.*') ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-scale-balanced"></i> Budget Bulanan</a>
        </li>
        <li class="{{ request()->routeIs('savings.*') ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-piggy-bank"></i> Target Tabungan</a>
        </li>
        <li class="{{ request()->routeIs('bills.*') ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-file-invoice-dollar"></i> Tagihan</a>
        </li>
        <li class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-file-contract"></i> Laporan</a>
        </li>
    </ul>
</nav>
