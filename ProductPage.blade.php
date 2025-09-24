@include('DashboardHeader')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Management</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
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
      background-color: #f8f9fc;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }
    
    /* Sidebar Styles */
 

    
    /* Main Content Styles */
    .content-area {
      flex-grow: 1;
      padding: 20px;
      background-color: #f8f9fc;
      margin-left:280px;
    }
    
    .page-header {
      display: flex;
      justify-content: space-between;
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
    
    /* Product Cards */
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .product-card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      border: 1px solid #e9ecef;
    }
    
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    
    .product-image {
      height: 200px;
      width: 100%;
      object-fit: cover;
    }
    
    .product-body {
      padding: 1.5rem;
    }
    
    .product-title {
      font-weight: 700;
      font-size: 1.2rem;
      margin-bottom: 0.5rem;
      color: #2d3748;
    }
    
    .product-category {
      color: #718096;
      font-size: 0.9rem;
      margin-bottom: 0.5rem;
    }
    
    .product-description {
      color: #4a5568;
      font-size: 0.95rem;
      margin-bottom: 1rem;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    
    .product-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 1rem;
    }
    
    .product-price {
      font-weight: 700;
      font-size: 1.3rem;
      color: var(--primary);
    }
    
    .product-actions {
      display: flex;
      gap: 0.5rem;
    }
    
    /* Modal Styles */
    .modal-content {
      border-radius: 12px;
      border: none;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }
    
    .modal-header {
      background-color: var(--primary);
      color: white;
      border-radius: 12px 12px 0 0;
      padding: 1.5rem;
    }
    
    .modal-title {
      font-weight: 700;
    }
    
    .btn-close {
      filter: invert(1);
    }
    
    .image-options {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    
    .image-option {
      border: 2px solid #e9ecef;
      border-radius: 8px;
      overflow: hidden;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    
    .image-option:hover {
      border-color: var(--primary);
      transform: scale(1.05);
    }
    
    .image-option.selected {
      border-color: var(--primary);
      box-shadow: 0 0 0 2px var(--primary);
    }
    
    .image-option img {
      width: 100%;
      height: 120px;
      object-fit: cover;
    }
    
    .image-label {
      padding: 0.5rem;
      text-align: center;
      font-size: 0.9rem;
      background: #f8f9fa;
    }
    
    /* Search and Filter */
    .search-filter {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      margin-bottom: 2rem;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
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
      
      .product-grid {
        grid-template-columns: 1fr;
      }
      
      .image-options {
        grid-template-columns: 1fr;
      }
      
      .page-header {
        flex-direction: column;
        align-items: flex-start;
      }
    }
    
    /* Status Badges */
    .status-badge {
      padding: 0.35rem 0.75rem;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
    }
    
    .status-available {
      background-color: rgba(28, 200, 138, 0.1);
      color: var(--success);
    }
    
    .status-out-of-stock {
      background-color: rgba(231, 74, 59, 0.1);
      color: var(--danger);
    }
    
    .status-low-stock {
      background-color: rgba(246, 194, 62, 0.1);
      color: var(--warning);
    }
  </style>
</head>
<body>

  <div class="d-flex">
    


    <!-- Main Content -->
    <div class="content-area">
      
      <!-- Page Header -->
      <div class="page-header">
        <div>
          <h1 class="page-title">🛒 Product Management</h1>
          <p class="page-subtitle">Manage your restaurant menu items and inventory</p>
        </div>
        <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addProductModal">
          <i class="fas fa-plus me-2"></i>Add New Product
        </button>
      </div>

      <!-- Search and Filter -->
      <div class="search-filter">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-search"></i></span>
              <input type="text" class="form-control" placeholder="Search products...">
            </div>
          </div>
          <div class="col-md-3">
            <select class="form-select">
              <option selected>All Categories</option>
              <option>Appetizers</option>
              <option>Main Course</option>
              <option>Desserts</option>
              <option>Beverages</option>
            </select>
          </div>
          <div class="col-md-3">
            <select class="form-select">
              <option selected>All Status</option>
              <option>Available</option>
              <option>Out of Stock</option>
              <option>Low Stock</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Products Grid -->
      <div class="product-grid">
        
        <!-- Product Card 1 -->
         @foreach($Products as $product)
        <div class="product-card">
         <img src="{{ asset($product->image) }}" class="product-image" alt="Product Image">
          <div class="product-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h3 class="product-title">
              {{$product->name}}
              </h3>
              <span class="status-badge status-available"> {{$product->Stock}}</span>
            </div>
            <div class="product-category"> {{$product->country_export}}</div>
            <p class="product-description"></p>
            <div class="product-footer">
              <div class="product-price">{{$product->price}}</div>
              <div class="product-actions">
                <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
              </div>
            </div>
          </div>
        </div>
        @endforeach

        
      </div>

     

    </div>
  </div>

  <!-- Add Product Modal -->
  <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
       <form id="addProductForm" enctype="multipart/form-data">
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="productName" class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" id="productName" placeholder="Enter product name" required>
              </div>
              <div class="col-md-6">
                <label for="productCategory" class="form-label">Category</label>
                <select class="form-select" name="Category" id="productCategory" required>
                  <option value="">Select Category</option>
                  <option value="appetizers">Appetizers</option>
                  <option value="main-course">Main Course</option>
                  <option value="desserts">Desserts</option>
                  <option value="beverages">Beverages</option>
                  <option value="specials">Specials</option>
                </select>
              </div>
            </div>
            
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="productPrice" class="form-label">Price ($)</label>
                <input type="number" name="price" class="form-control" id="productPrice" min="0" step="0.01" placeholder="0.00" required>
              </div>
              <div class="col-md-6">
                <label for="productStatus" class="form-label">Stoke</label>
                <select class="form-select" name="Stoke" id="productStatus" required>
                  <option value="available">Available</option>
                  <option value="unavailable">Out of Stock</option>
                  <option value="limited">Low Stock</option>
                </select>
              </div>
            </div>
            
            <div class="mb-3">
              <label for="productDescription" class="form-label">Description</label>
              <textarea class="form-control" name="descr" id="productDescription" rows="3" placeholder="Enter product description"></textarea>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Select Product Image</label>
              <input type="file" name="images" required>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
     <button type="button" class="btn btn-primary" id="saveProduct">Add Product</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
$('#saveProduct').on('click', function(){
    var form = $('#addProductForm')[0];
    var data = new FormData(form);
    var button = $(this);

    button.prop('disabled', true);

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        url: "{{ route('products.store') }}",
        type: "POST",
        data: data,
        contentType: false,
        processData: false,
        success: function(response){
            if(response.success){
              
                $('#addProductModal').modal('hide');

            
                $('#addProductForm')[0].reset();
                button.prop('disabled', false);

                // ✅ Product Append
                let newProductCard = `
                <div class="product-card">
                    <img src="${response.product.image ? "{{ asset('') }}" + response.product.image : 'https://via.placeholder.com/200'}" class="product-image" alt="Product Image">
                    <div class="product-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="product-title">${response.product.name}</h3>
                            <span class="status-badge status-available">${response.product.Stock}</span>
                        </div>
                        <div class="product-category"></div>
                        <p class="product-description">${response.product.descr ?? ''}</p>
                        <div class="product-footer">
                            <div class="product-price">${response.product.price}</div>
                            <div class="product-actions">
                                <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                `;

                $('.product-grid').prepend(newProductCard); // ← نئی product top پر آ جائے گی
            }
        },
        error: function(xhr){
            console.log(xhr.responseText);
            alert('Error occurred while adding product');
            button.prop('disabled', false);
        },
    });
});
  </script>


</body>
</html>