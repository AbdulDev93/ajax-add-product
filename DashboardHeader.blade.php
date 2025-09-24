 <aside class="admin-sidebar">
      <div class="sidebar-header">
        <a href="" class="sidebar-brand">
          <i class="fas fa-utensils"></i>
          <span>Restaurant Admin</span>
        </a>
      </div>
      
      <nav class="sidebar-nav">
        <ul class="nav flex-column">
          <li class="nav-item">
            <a href="{{route('Dashboard')}}" class="nav-link active">
              <span class="nav-icon"><i class="fas fa-tachometer-alt"></i></span>
              <span>Dashboard</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{route('productsiad')}}" class="nav-link">
              <span class="nav-icon"><i class="fas fa-box-open"></i></span>
              <span>Products</span>
              <span class="nav-badge">42</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="orders.html" class="nav-link">
              <span class="nav-icon"><i class="fas fa-shopping-cart"></i></span>
              <span>Orders</span>
              <span class="nav-badge">18</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="payments.html" class="nav-link">
              <span class="nav-icon"><i class="fas fa-credit-card"></i></span>
              <span>Payments</span>
              <span class="nav-badge">$5,240</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="completed-orders.html" class="nav-link">
              <span class="nav-icon"><i class="fas fa-check-circle"></i></span>
              <span>Completed Orders</span>
              <span class="nav-badge">156</span>
            </a>
          </li>
        </ul>
      </nav>
      
      <div class="sidebar-footer">
        <div class="user-info">
          <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80" alt="Admin" class="user-avatar">
          <div class="user-details">
            <p class="user-name">Admin User</p>
            <p class="user-role">Administrator</p>
          </div>
          <div class="dropdown">
            <button class="btn btn-link text-white p-0" type="button" data-bs-toggle="dropdown">
              <i class="fas fa-ellipsis-v"></i>
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="profile.html"><i class="fas fa-user me-2"></i>Profile</a></li>
              <li><a class="dropdown-item" href="settings.html"><i class="fas fa-cog me-2"></i>Settings</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.html"><i class="fas fa-sign-out-alt me-2"></i>Sign out</a></li>
            </ul>
          </div>
        </div>
      </div>
    </aside>


    <style>
      .sidebar-nav {
  flex: 1;
  padding: 1rem 0;
}
      /* Sidebar Styles */
    .admin-sidebar {
      background: linear-gradient(180deg, #1a1d29 0%, #151821 100%);
      color: #e9ecef !important;
      width: 280px;
      height: 100vh;
      display: flex;
      flex-direction: column;
      box-shadow: 3px 0 15px rgba(0, 0, 0, 0.1);
      border-right: 1px solid #343a40;
      position:fixed;
    }
    
    .sidebar-header {
      padding: 1.5rem 1.25rem;
      border-bottom: 1px solid #343a40;
      background-color: rgba(0, 0, 0, 0.2);
    }
    
    .sidebar-brand {
      display: flex;
      align-items: center;
      text-decoration: none;
      color: #e9ecef;
      font-weight: 700;
      font-size: 1.4rem;
    }
    
    .sidebar-brand i {
      font-size: 1.8rem;
      margin-right: 12px;
      color: #4e73df;
    }
    
    .sidebar-nav {
      flex: 1;
      padding: 1rem 0;
    }
    
    .nav-item {
      margin: 0.25rem 0.75rem;
    }
    
    .nav-link {
      color: #e9ecef;
      padding: 0.85rem 1rem;
      border-radius: 10px;
      display: flex;
      align-items: center;
      transition: all 0.2s ease;
      font-weight: 500;
      position: relative;
      overflow: hidden;
    }
    
    .nav-link::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 4px;
      background: var(--primary);
      transform: scaleY(0);
      transition: transform 0.2s ease;
    }
    
    .nav-link:hover {
      background-color: #2a2f3b;
      color: white;
      transform: translateX(5px);
    }
    
    .nav-link:hover::before {
      transform: scaleY(1);
    }
    
    .nav-link.active {
      background-color: var(--primary);
      color: white;
      box-shadow: 0 4px 12px rgba(78, 115, 223, 0.3);
    }
    
    .nav-link.active::before {
      transform: scaleY(1);
    }
    
    .nav-icon {
      width: 24px;
      text-align: center;
      margin-right: 12px;
      font-size: 1.1rem;
    }
    
    .nav-badge {
      margin-left: auto;
      background: rgba(255, 255, 255, 0.15);
      border-radius: 12px;
      padding: 0.25rem 0.5rem;
      font-size: 0.75rem;
      font-weight: 600;
    }
    
    .sidebar-footer {
      padding: 1rem 1.25rem;
      border-top: 1px solid #343a40;
      background-color: rgba(0, 0, 0, 0.2);
    }
    
    .user-info {
      display: flex;
      align-items: center;
    }
    
    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--primary);
      margin-right: 12px;
    }
    
    .user-details {
      flex: 1;
    }
    
    .user-name {
      font-weight: 600;
      margin-bottom: 0;
      font-size: 0.95rem;
    }
    
    .user-role {
      font-size: 0.8rem;
      opacity: 0.7;
      margin-bottom: 0;
    }
    </style>