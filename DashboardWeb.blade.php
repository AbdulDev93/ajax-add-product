<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
    :root {
      --primary: #4e73df;
      --primary-dark: #2e59d9;
      --secondary: #858796;
      --success: #1cc88a;
      --info: #36b9cc;
      --warning: #f6c23e;
      --danger: #e74a3b;
      --light: #f8f9fc;
      --dark: #5a5c69;
    }
    
    body {
      background-color: #f8f9fa;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      
    }
    

    
    /* Main Content Styles */
    .content-area {
      flex-grow: 1;
      padding: 20px;
      background-color: #f8f9fc;
      margin-left:280px;
    }
    
    .dashboard-header {
      display: flex;
      justify-content: between;
      align-items: center;
      margin-bottom: 2rem;
      flex-wrap: wrap;
      gap: 1rem;
    }
    
    .page-title {
      color: #2d3748;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }
    
    .page-subtitle {
      color: #718096;
      font-size: 1.1rem;
    }
    
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .stat-card {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
      border-left: 4px solid var(--primary);
      transition: transform 0.2s ease;
    }
    
    .stat-card:hover {
      transform: translateY(-5px);
    }
    
    .stat-card.orange {
      border-left-color: #fd7e14;
    }
    
    .stat-card.green {
      border-left-color: var(--success);
    }
    
    .stat-card.purple {
      border-left-color: #6f42c1;
    }
    
    .stat-value {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }
    
    .stat-label {
      color: #718096;
      font-size: 0.9rem;
      text-transform: uppercase;
      font-weight: 600;
      letter-spacing: 0.5px;
    }
    
    .card {
      border-radius: 12px;
      border: none;
      box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
      margin-bottom: 1.5rem;
    }
    
    .card-header {
      background-color: white;
      border-bottom: 1px solid #e3e6f0;
      font-weight: 700;
      color: var(--dark);
      border-radius: 12px 12px 0 0 !important;
      padding: 1rem 1.5rem;
    }
    
    .table th {
      background-color: var(--primary);
      color: white;
      border: none;
      padding: 1rem;
    }
    
    .table td {
      padding: 1rem;
      vertical-align: middle;
    }
    
    .badge {
      font-size: 0.8rem;
      padding: 0.4em 0.6em;
    }
    
    .quick-actions {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      margin-bottom: 2rem;
    }
    
    .action-btn {
      display: flex;
      align-items: center;
      padding: 1rem;
      background: white;
      border-radius: 10px;
      text-decoration: none;
      color: var(--dark);
      transition: all 0.3s;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
    
    .action-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      color: var(--primary);
    }
    
    .action-icon {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 12px;
      background: var(--primary);
      color: white;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .d-flex {
        flex-direction: column;
      }
      
      .admin-sidebar {
        width: 100%;
        min-height: auto;
      }
      
      .sidebar-nav {
        display: flex;
        overflow-x: auto;
        padding: 0.5rem;
      }
      
      .nav-item {
        flex-shrink: 0;
      }
      
      .content-area {
        padding: 1rem;
      }
      
      .stats-grid {
        grid-template-columns: 1fr;
      }
    }
.page-title{
  width: 1000px;
  text-align: center;
}
  </style>
</head>
<body>

  <div class="d-flex">
    
    <!-- Sidebar -->

    @include('DashboardHeader')
    <!-- Main Content -->
    <div class="content-area">
      
      <!-- Dashboard Header -->
      <div class="dashboard-header">
        <div>
          <h1 class="page-title"> Dashboard Overview</h1>
        </div>
        <div class="d-flex gap-2">
        
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-value">$12,489</div>
          <div class="stat-label">Today's Revenue</div>
        </div>
        <div class="stat-card orange">
          <div class="stat-value">42</div>
          <div class="stat-label">New Orders</div>
        </div>
        <div class="stat-card green">
          <div class="stat-value">128</div>
          <div class="stat-label">Products Sold</div>
        </div>
        <div class="stat-card purple">
          <div class="stat-value">89%</div>
          <div class="stat-label">Customer Satisfaction</div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="quick-actions">
        <a href="products.html" class="action-btn">
          <div class="action-icon">
            <i class="fas fa-plus"></i>
          </div>
          <div>
            <div class="fw-bold">Add Product</div>
            <small>Create new menu item</small>
          </div>
        </a>
        <a href="orders.html" class="action-btn">
          <div class="action-icon" style="background: var(--success);">
            <i class="fas fa-clipboard-list"></i>
          </div>
          <div>
            <div class="fw-bold">Manage Orders</div>
            <small>View all orders</small>
          </div>
        </a>
        <a href="analytics.html" class="action-btn">
          <div class="action-icon" style="background: var(--purple);">
            <i class="fas fa-chart-bar"></i>
          </div>
          <div>
            <div class="fw-bold">View Analytics</div>
            <small>Performance reports</small>
          </div>
        </a>
        <a href="settings.html" class="action-btn">
          <div class="action-icon" style="background: var(--warning);">
            <i class="fas fa-cog"></i>
          </div>
          <div>
            <div class="fw-bold">Settings</div>
            <small>System configuration</small>
          </div>
        </a>
      </div>

      <!-- Orders Table -->
      <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Recent Orders</h5>
          <a href="orders.html" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-dark">
                <tr>
                  <th>Order ID</th>
                  <th>Customer</th>
                  <th>Items</th>
                  <th>Status</th>
                  <th>Total</th>
                  <th>Date</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="fw-bold">#1001</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://ui-avatars.com/api/?name=Ali+Khan&background=4e73df&color=fff" alt="Ali Khan" class="rounded-circle me-2" width="32" height="32">
                      <span>Ali Khan</span>
                    </div>
                  </td>
                  <td>3 items</td>
                  <td><span class="badge bg-warning">Pending</span></td>
                  <td class="fw-bold">$120</td>
                  <td>23 Sep 2025</td>
                  <td>
                    <button class="btn btn-sm btn-outline-primary">View</button>
                  </td>
                </tr>
                <tr>
                  <td class="fw-bold">#1002</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://ui-avatars.com/api/?name=Sara+Ahmed&background=1cc88a&color=fff" alt="Sara Ahmed" class="rounded-circle me-2" width="32" height="32">
                      <span>Sara Ahmed</span>
                    </div>
                  </td>
                  <td>2 items</td>
                  <td><span class="badge bg-success">Completed</span></td>
                  <td class="fw-bold">$85</td>
                  <td>22 Sep 2025</td>
                  <td>
                    <button class="btn btn-sm btn-outline-primary">View</button>
                  </td>
                </tr>
                <tr>
                  <td class="fw-bold">#1003</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://ui-avatars.com/api/?name=Usman+Tariq&background=6f42c1&color=fff" alt="Usman Tariq" class="rounded-circle me-2" width="32" height="32">
                      <span>Usman Tariq</span>
                    </div>
                  </td>
                  <td>1 item</td>
                  <td><span class="badge bg-danger">Cancelled</span></td>
                  <td class="fw-bold">$60</td>
                  <td>22 Sep 2025</td>
                  <td>
                    <button class="btn btn-sm btn-outline-primary">View</button>
                  </td>
                </tr>
                <tr>
                  <td class="fw-bold">#1004</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="https://ui-avatars.com/api/?name=Fatima+Ali&background=fd7e14&color=fff" alt="Fatima Ali" class="rounded-circle me-2" width="32" height="32">
                      <span>Fatima Ali</span>
                    </div>
                  </td>
                  <td>4 items</td>
                  <td><span class="badge bg-info">Processing</span></td>
                  <td class="fw-bold">$150</td>
                  <td>21 Sep 2025</td>
                  <td>
                    <button class="btn btn-sm btn-outline-primary">View</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Add active state to nav items
    document.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', function() {
        document.querySelectorAll('.nav-link').forEach(item => {
          item.classList.remove('active');
        });
        this.classList.add('active');
      });
    });
    
    // Simple animation for stat cards on load
    document.addEventListener('DOMContentLoaded', function() {
      const statCards = document.querySelectorAll('.stat-card');
      statCards.forEach((card, index) => {
        setTimeout(() => {
          card.style.opacity = '1';
          card.style.transform = 'translateY(0)';
        }, index * 100);
      });
    });
  </script>

</body>
</html>