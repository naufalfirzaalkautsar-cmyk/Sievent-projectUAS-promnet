  <!-- ==========================================
         START: Sidebar Component
         Highly polished, dark-green sticky navigation
         ========================================== -->
  <div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
      <i class="bi bi-asterisk"></i>
      <span>Admin SiEvent</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">
      <!-- Group: Menu -->
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Menu</div>
        <!-- dashboard -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" id="menu-overview" title="Overview">
              <i class="bi bi-grid-fill"></i>
              <span>Dashboard</span>
            </a>
          </li>
        </ul>
        <!-- event -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.event.index') }}"
              class="sidebar-menu-link {{ request()->routeIs('admin.event.*') ? 'active' : '' }}"
              id="menu-event" title="Event">
                <i class="bi bi-calendar-event"></i>
                <span>Event</span>
            </a>
          </li>
        </ul>

        <!-- pendaftaran -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.pendaftaran.index') }}"
              class="sidebar-menu-link {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}"
              id="menu-pendaftaran" title="Pendaftaran">
                <i class="bi bi-journal-check"></i>
                <span>Pendaftaran</span>
            </a>
          </li>
        </ul>

        <!-- kategori -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.kategori.index') }}"
              class="sidebar-menu-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"
              id="menu-kategori" title="Kategori">
                <i class="bi bi-tags"></i>
                <span>Kategori</span>
            </a>
          </li>
        </ul>

      </div>
    </div>

    <!-- profil -->
    <ul class="sidebar-menu-list">
      <li class="sidebar-menu-item">
        <a href="{{ route('profile.edit') }}"
          class="sidebar-menu-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
          id="menu-profil" title="Profil">
            <i class="bi bi-person-circle"></i>
            <span>Profil</span>
        </a>
      </li>
    </ul>

    <!-- Sidebar Profile Card (Dynamic Footer) -->
    <div class="sidebar-profile">
      <img src="{{ asset('assetsAdmin/images/avatar.png') }}" alt="Administrator" class="sidebar-profile-img"
        onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop'">
      <div class="sidebar-profile-info">
        <div class="sidebar-profile-name">{{ Auth::user()->name }}</div>
        <div class="sidebar-profile-email">{{ Auth::user()->email }}</div>
      </div>

    </div>
  </div>
  <!-- ==========================================
         END: Sidebar Component
         ========================================== -->
