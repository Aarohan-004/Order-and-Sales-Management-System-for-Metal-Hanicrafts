<?php
// admin/products.php
require_once '../includes/functions.php';
requireAdmin();

$success = '';
$error = '';

$conn = getDb();

// Helper to handle image upload
function handleImageUpload($file) {
    if (!isset($file['name']) || !$file['name']) {
        return null;
    }
    
    $targetDir = "../assets/images/products/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    
    if (!in_array($fileType, $allowedTypes)) {
        return ['error' => "Only JPG, JPEG, PNG, WEBP & GIF files are allowed."];
    }
    
    // Generate unique filename
    $fileName = uniqid() . '.' . $fileType;
    $targetFile = $targetDir . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        // Return public path (relative to root, or absolute web path)
        // Since admin is in /admin/, and images in /assets/, we need to store 
        // path relative to domain root typically, e.g. "assets/images/products/..."
        return ['path' => 'assets/images/products/' . $fileName];
    } else {
        return ['error' => "Sorry, there was an error uploading your file."];
    }
}

// Handle Add Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    
    $name = $_POST['name'];
    $price = (float)$_POST['price'];
    $category = $_POST['category'];
    $stock = (int)$_POST['stock'];
    $desc = $_POST['description'] ?? '';
    // Get size and weight from form, with defaults
    $metal = 'Mixed';
    $size = $_POST['size'] ?? 'Standard';
    $weight = $_POST['weight'] ?? '1kg';
    $weight = $_POST['weight'] ?? '1kg';
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    if($name && $price && $category) {
        $imagePath = 'https://placehold.co/600x600?text=' . urlencode($name);
        
        // Check for file upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handleImageUpload($_FILES['image']);
            if (isset($uploadResult['error'])) {
                $error = $uploadResult['error'];
            } elseif (isset($uploadResult['path'])) {
                $imagePath = $uploadResult['path'];
            }
        }

        if (!$error) {
            $images = json_encode([$imagePath]);
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, category, metal_type, size, weight, stock, images, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdssssisi", $name, $desc, $price, $category, $metal, $size, $weight, $stock, $images, $featured);
            
            if ($stmt->execute()) {
                $success = "Product added successfully.";
            } else {
                $error = "Error adding product: " . $conn->error;
            }
        }
    } else {
        $error = "Name, Price and Category are required.";
    }
}

// Handle Edit Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = (int)$_POST['id'];
    $name = $_POST['name'];
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category = $_POST['category'];
    $desc = $_POST['description'] ?? '';
    $size = $_POST['size'] ?? 'Standard';
    $weight = $_POST['weight'] ?? '1kg';
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    if (!$error) {
        // Prepare SQL... we might update images if new one uploaded
        $sql = "UPDATE products SET name=?, description=?, price=?, category=?, stock=?, size=?, weight=?, featured=?";
        
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handleImageUpload($_FILES['image']);
            if (isset($uploadResult['error'])) {
                $error = $uploadResult['error'];
            } elseif (isset($uploadResult['path'])) {
                $imagePath = $uploadResult['path'];
                $sql .= ", images=?";
            }
        }
        
        $sql .= " WHERE id=?";
        
        if (!$error) {
            $stmt = $conn->prepare($sql);
            if ($imagePath) {
                // If updating image, we overwrite the array with the new single image for now
                // or we could append. Let's overwrite index 0 effectively/replace.
                $images = json_encode([$imagePath]);
                $stmt->bind_param("ssdsissssi", $name, $desc, $price, $category, $stock, $size, $weight, $featured, $images, $id);
            } else {
                $stmt->bind_param("ssdsisssi", $name, $desc, $price, $category, $stock, $size, $weight, $featured, $id);
            }
            
            if ($stmt->execute()) {
                $success = "Product updated successfully.";
            } else {
                $error = "Error updating product: " . $conn->error;
            }
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    try {
        if ($stmt->execute()) {
             header("Location: products.php");
             exit;
        } else {
             $error = "Could not delete product. It may be part of an existing order.";
        }
    } catch (mysqli_sql_exception $e) {
        $error = "Cannot delete product. It is likely part of an existing order.";
    }
}

include 'admin_header.php';
$products = getProducts();
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">Products Management</h1>
    <button class="btn-admin btn-admin-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="bi bi-plus-lg"></i> Add Product
    </button>
</div>

<?php if($success): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert" style="background: var(--admin-success-light); border: 1px solid var(--admin-success); color: var(--admin-success);">
    <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if($error): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert" style="background: var(--admin-danger-light); border: 1px solid var(--admin-danger); color: var(--admin-danger);">
    <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Search and Filter Bar -->
<div class="search-filter-bar">
    <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" id="searchProducts" placeholder="Search products..." onkeyup="filterProducts()">
    </div>
    <select id="categoryFilter" class="form-control-admin" style="width: 200px;" onchange="filterProducts()">
        <option value="">All Categories</option>
        <option value="Statues">Statues</option>
        <option value="Decorative Items">Decorative Items</option>
        <option value="Ritual and Offering">Ritual and Offering</option>
        <option value="Singha">Singha</option>
    </select>
</div>

<!-- Products Table -->
<div class="admin-table-wrapper">
    <table class="admin-table" id="productsTable">
        <thead>
            <tr>
                <th width="60">Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
            <tr>
                <td>
                    <?php 
                    $img = isset($p['images'][0]) ? $p['images'][0] : 'https://placehold.co/50';
                    // If it's a relative path (starts with 'assets/'), add '../' prefix for admin panel
                    if (strpos($img, 'assets/') === 0) {
                        $img = '../' . $img;
                    }
                    ?>
                    <img src="<?php echo $img; ?>" width="50" height="50" class="rounded" style="object-fit: cover; border: 1px solid var(--admin-border);">
                </td>
                <td>
                    <div style="color: var(--admin-text); font-weight: 600;">
                        <?php echo $p['name']; ?>
                        <?php if(isset($p['featured']) && $p['featured']): ?>
                            <span class="badge bg-gold text-dark ms-1" style="font-size: 0.65rem; vertical-align: middle;">FEATURED</span>
                        <?php endif; ?>
                    </div>
                    <?php if($p['description']): ?>
                    <small class="text-muted-admin"><?php echo substr($p['description'], 0, 50) . (strlen($p['description']) > 50 ? '...' : ''); ?></small>
                    <?php endif; ?>
                </td>
                <td><?php echo $p['category']; ?></td>
                <td style="color: var(--admin-text); font-weight: 600;"><?php echo CURRENCY_SYMBOL . number_format($p['price']); ?></td>
                <td>
                    <?php 
                    $stockClass = $p['stock'] > 10 ? 'badge-success' : ($p['stock'] > 0 ? 'badge-warning' : 'badge-danger');
                    ?>
                    <span class="badge-admin <?php echo $stockClass; ?>">
                        <?php echo $p['stock']; ?> units
                    </span>
                </td>
                <td class="text-end">
                    <button class="btn-admin btn-admin-outline btn-admin-icon btn-admin-sm me-1" 
                        onclick='viewProduct(<?php echo json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' title="View">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn-admin btn-admin-outline btn-admin-icon btn-admin-sm me-1" 
                        onclick='editProduct(<?php echo json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <a href="products.php?delete=<?php echo $p['id']; ?>" 
                       class="btn-admin btn-admin-outline btn-admin-icon btn-admin-sm" 
                       style="border-color: var(--admin-danger); color: var(--admin-danger);"
                       onclick="return confirm('Delete this product?');" title="Delete">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Product Modal -->
<div class="modal fade modal-admin" id="addProductModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content" enctype="multipart/form-data">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                
                <div class="form-group-admin">
                    <label class="form-label-admin">Product Name *</label>
                    <input type="text" name="name" class="form-control-admin" required placeholder="Enter product name">
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group-admin">
                            <label class="form-label-admin">Price *</label>
                            <input type="number" name="price" step="0.01" class="form-control-admin" required placeholder="0.00">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group-admin">
                            <label class="form-label-admin">Stock *</label>
                            <input type="number" name="stock" class="form-control-admin" value="10" required placeholder="10">
                        </div>
                    </div>
                </div>
                
                <div class="form-group-admin">
                    <label class="form-label-admin">Category *</label>
                    <select name="category" class="form-control-admin" required>
                        <option value="">Select category</option>
                        <option value="Statues">Statues</option>
                        <option value="Decorative Items">Decorative Items</option>
                        <option value="Ritual and Offering">Ritual and Offering</option>
                        <option value="Singha">Singha</option>
                    </select>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group-admin">
                            <label class="form-label-admin">Size</label>
                            <input type="text" name="size" class="form-control-admin" placeholder="e.g., 12 inches">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group-admin">
                            <label class="form-label-admin">Weight</label>
                            <input type="text" name="weight" class="form-control-admin" placeholder="e.g., 2.5 kg">
                        </div>
                    </div>
                </div>
                
                <div class="form-group-admin">
                    <label class="form-label-admin">Product Image</label>
                    <input type="file" name="image" class="form-control-admin" accept="image/*">
                    <small class="text-muted-admin">Allowed: jpg, jpeg, png, webp</small>
                </div>

                <div class="form-group-admin">
                    <label class="form-label-admin">Description</label>
                    <textarea name="description" class="form-control-admin" rows="3" placeholder="Enter product description"></textarea>
                </div>

                <div class="form-check form-switch mt-3">
                    <input class="form-check-input" type="checkbox" name="featured" id="add_featured" value="1">
                    <label class="form-check-label" for="add_featured">Featured Masterpiece</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-admin btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn-admin btn-admin-primary">
                    <i class="bi bi-check-lg"></i> Save Product
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade modal-admin" id="editProductModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content" enctype="multipart/form-data">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-group-admin">
                    <label class="form-label-admin">Product Name *</label>
                    <input type="text" name="name" id="edit_name" class="form-control-admin" required>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group-admin">
                            <label class="form-label-admin">Price *</label>
                            <input type="number" name="price" id="edit_price" step="0.01" class="form-control-admin" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group-admin">
                            <label class="form-label-admin">Stock *</label>
                            <input type="number" name="stock" id="edit_stock" class="form-control-admin" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group-admin">
                    <label class="form-label-admin">Category *</label>
                    <select name="category" id="edit_category" class="form-control-admin" required>
                        <option value="Statues">Statues</option>
                        <option value="Decorative Items">Decorative Items</option>
                        <option value="Ritual and Offering">Ritual and Offering</option>
                        <option value="Singha">Singha</option>
                    </select>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group-admin">
                            <label class="form-label-admin">Size</label>
                            <input type="text" name="size" id="edit_size" class="form-control-admin" placeholder="e.g., 12 inches">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group-admin">
                            <label class="form-label-admin">Weight</label>
                            <input type="text" name="weight" id="edit_weight" class="form-control-admin" placeholder="e.g., 2.5 kg">
                        </div>
                    </div>
                </div>
                
                <div class="form-group-admin">
                    <label class="form-label-admin">Change Image (Optional)</label>
                    <input type="file" name="image" class="form-control-admin" accept="image/*">
                    <small class="text-muted-admin">Leave uploading empty to keep current image</small>
                </div>
                
                <div class="form-group-admin">
                    <label class="form-label-admin">Description</label>
                    <textarea name="description" id="edit_description" class="form-control-admin" rows="3"></textarea>
                </div>

                <div class="form-check form-switch mt-3">
                    <input class="form-check-input" type="checkbox" name="featured" id="edit_featured" value="1">
                    <label class="form-check-label" for="edit_featured">Featured Masterpiece</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-admin btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn-admin btn-admin-success">
                    <i class="bi bi-check-lg"></i> Update Product
                </button>
            </div>
        </form>
    </div>
</div>

<!-- View Product Modal -->
<div class="modal fade modal-admin" id="viewProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-eye me-2"></i>Product Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-5">
                        <img id="view_image" src="" class="img-fluid rounded" alt="Product Image" style="width: 100%; border: 1px solid var(--admin-border);">
                    </div>
                    <div class="col-md-7">
                        <h4 id="view_name" class="mb-3" style="color: var(--admin-text);"></h4>
                        
                        <div class="mb-3">
                            <span class="badge-admin badge-primary" id="view_category"></span>
                        </div>
                        
                        <div class="mb-3">
                            <h5 style="color: var(--admin-primary);" id="view_price"></h5>
                        </div>
                        
                        <div class="mb-3">
                            <strong style="color: var(--admin-text);">Description:</strong>
                            <p id="view_description" class="text-muted-admin mt-2"></p>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6">
                                <strong style="color: var(--admin-text);">Metal Type:</strong>
                                <span id="view_metal" class="text-muted-admin"></span>
                            </div>
                            <div class="col-6">
                                <strong style="color: var(--admin-text);">Size:</strong>
                                <span id="view_size" class="text-muted-admin"></span>
                            </div>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6">
                                <strong style="color: var(--admin-text);">Weight:</strong>
                                <span id="view_weight" class="text-muted-admin"></span>
                            </div>
                            <div class="col-6">
                                <strong style="color: var(--admin-text);">Stock:</strong>
                                <span id="view_stock"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-admin btn-admin-outline" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewProduct(product) {
    document.getElementById('view_name').textContent = product.name;
    document.getElementById('view_category').textContent = product.category;
    document.getElementById('view_price').textContent = '<?php echo CURRENCY_SYMBOL; ?> ' + parseFloat(product.price).toLocaleString();
    document.getElementById('view_description').textContent = product.description || 'No description available';
    document.getElementById('view_metal').textContent = product.metal_type || 'N/A';
    document.getElementById('view_size').textContent = product.size || 'N/A';
    document.getElementById('view_weight').textContent = product.weight || 'N/A';
    
    // Stock badge
    const stock = parseInt(product.stock);
    const stockClass = stock > 10 ? 'badge-success' : (stock > 0 ? 'badge-warning' : 'badge-danger');
    document.getElementById('view_stock').innerHTML = '<span class="badge-admin ' + stockClass + '">' + stock + ' units</span>';
    

    
    // Image
    let img = product.images && product.images[0] ? product.images[0] : 'https://placehold.co/400x400?text=No+Image';
    // If it's a relative path (starts with 'assets/'), add '../' prefix for admin panel
    if (img.indexOf('assets/') === 0) {
        img = '../' + img;
    }
    document.getElementById('view_image').src = img;
    
    new bootstrap.Modal(document.getElementById('viewProductModal')).show();
}

function editProduct(product) {
    document.getElementById('edit_id').value = product.id;
    document.getElementById('edit_name').value = product.name;
    document.getElementById('edit_price').value = product.price;
    document.getElementById('edit_stock').value = product.stock;
    document.getElementById('edit_category').value = product.category;
    document.getElementById('edit_description').value = product.description;
    document.getElementById('edit_size').value = product.size || '';
    document.getElementById('edit_weight').value = product.weight || '';
    document.getElementById('edit_featured').checked = parseInt(product.featured) === 1;
    
    new bootstrap.Modal(document.getElementById('editProductModal')).show();
}

function filterProducts() {
    const searchValue = document.getElementById('searchProducts').value.toLowerCase();
    const categoryValue = document.getElementById('categoryFilter').value.toLowerCase();
    const table = document.getElementById('productsTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    
    for (let i = 0; i < rows.length; i++) {
        const row = rows[i];
        const name = row.cells[1].textContent.toLowerCase();
        const category = row.cells[2].textContent.toLowerCase();
        
        const matchesSearch = name.includes(searchValue);
        const matchesCategory = categoryValue === '' || category === categoryValue;
        
        if (matchesSearch && matchesCategory) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
}
</script>

<?php include '../includes/footer.php'; ?>
