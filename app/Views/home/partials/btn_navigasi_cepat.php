<button @click="openMenu = !openMenu" class="btn btn-sm btn-light text-primary fw-semibold px-2 py-1 rounded-pill shadow-sm d-flex align-items-center gap-1">
    <span>Menu Lainnya</span>
    <i class="bi" :class="openMenu ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
</button>