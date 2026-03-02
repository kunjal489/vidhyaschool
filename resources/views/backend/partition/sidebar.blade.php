    <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
   href="{{ route('admin.dashboard') }}">
    <i class="fas fa-fw fa-chart-area"></i>
    <span>Dashboard</span>
</a>

            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            
           
            

           
           

            

            <!-- Nav Item - Contact -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.show.contacts') ? 'active' : '' }}"
       href="{{ route('admin.show.contacts') }}">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Contact</span></a>
            </li>

             <!-- Nav Item - Contact -->
            <li class="nav-item">              <!--admin=folder name, applier=function variable in controller name, applyadmin=modelname-->
                <a class="nav-link {{ request()->routeIs('admin.applier.applyadmin') ? 'active' : '' }}"
       href="{{ route('admin.applier.applyadmin') }}">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Applier</span></a>
            </li>

             <!-- Nav Item - Blog -->
            <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.blog') ? 'active' : '' }}"
       href="{{ route('admin.blog') }}">
        <i class="fas fa-fw fa-chart-area"></i>
        <span>Blog</span>
    </a>
</li>
                       <!-- Nav Item - Student -->
            <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.students.create') ? 'active' : '' }}"
       href="{{ route('admin.students.create')
 }}">
        <i class="fas fa-fw fa-chart-area"></i>
        <span>Admission</span>
    </a>
</li>

          <!-- Nav Item - Student -->
            <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.courses.index') ? 'active' : '' }}"
       href="{{ route('admin.courses.index')
 }}">
        <i class="fas fa-fw fa-chart-area"></i>
        <span>Courses</span>
    </a>
</li>
      
          <!-- Nav Item - Staff -->
            <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.staff.index') ? 'active' : '' }}"
       href="{{ route('admin.staff.index')
 }}">
        <i class="fas fa-fw fa-chart-area"></i>
        <span>Staff</span>
    </a>
</li>

 <!-- Nav Item - login -->
            <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.user.create') ? 'active' : '' }}"
       href="{{ route('admin.user.create')
 }}">
        <i class="fas fa-fw fa-chart-area"></i>
        <span>Login</span>
    </a>
</li>


<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.income.index') }}">
        <i class="fas fa-money-bill"></i>
        <span>Income</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.expense.index') }}">
        <i class="fas fa-credit-card"></i>
        <span>Expense</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.income.category') }}">
        <span>Income Categories</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.expense.category') }}">
        <span>Expense Categories</span>
    </a>
</li>
      
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            
           
        </ul>
        <!-- End of Sidebar -->