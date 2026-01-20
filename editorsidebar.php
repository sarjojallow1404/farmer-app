<!-- Sidebar Start -->
<aside class="left-sidebar">
  <!-- Sidebar scroll-->
  <div>
    <div class="brand-logo d-flex align-items-center justify-content-between">
      <a href="editor.php" class="text-nowrap logo-img">
        <img src="assets/images/logos/mylogo.jpg" alt="Logo" class="img-fluid w-27" />
      </a>
      <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
        <i class="ti ti-x fs-5"></i> <!-- Increased from fs-6 to fs-5 -->
      </div>
    </div>

    <!-- Sidebar navigation-->
    <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
      <ul id="sidebarnav">
        <!-- Farmers Menu -->
        <li class="sidebar-item">
          <a class="sidebar-link justify-content-between has-arrow" 
             href="#farmersSubmenu" 
             data-bs-toggle="collapse" 
             aria-expanded="false">
            <div class="d-flex align-items-center gap-3">
              <span class="d-flex">
                <i class="ti ti-users fs-4 me-3"></i> <!-- Increased from fs-5 to fs-4 and added me-3 -->
              </span>
              <span class="hide-menu fs-5">Farmers</span> <!-- Added fs-5 class -->
            </div>
          </a>
          <ul class="collapse submenu list-unstyled" id="farmersSubmenu" data-bs-parent="#sidebarnav">
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between" href="editorfarmerslist.php">
                <div class="d-flex align-items-center gap-3">
                  <div class="round-16 d-flex align-items-center justify-content-center">
                    <i class="ti ti-eye fs-4"></i> <!-- Increased from fs-5 to fs-4 -->
                  </div>
                  <span class="hide-menu fs-5">View Farmers</span> <!-- Added fs-5 class -->
                </div>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </nav>
    <!-- End Sidebar navigation -->
  </div>
  <!-- End Sidebar scroll-->
</aside>