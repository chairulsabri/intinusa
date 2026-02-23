<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List - CI3 CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-add {
            border-radius: 8px;
            font-weight: 600;
            padding: 10px 20px;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
        }

        .badge-category {
            background-color: #e9ecef;
            color: #495057;
            font-weight: 500;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark">Product Management</h2>
            <a href="<?= site_url('products/create') ?>" class="btn btn-primary btn-add">Add New Product</a>
        </div>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="table-container shadow-sm">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $index => $product): ?>
                            <tr>
                                <td class="ps-3">
                                    <?= $index + 1 ?>
                                </td>
                                <td class="fw-semibold">
                                    <?= html_escape($product->name) ?>
                                </td>
                                <td>Rp
                                    <?= number_format($product->price, 0, ',', '.') ?>
                                </td>
                                <td><span class="badge badge-category">
                                        <?= html_escape($product->category) ?>
                                    </span></td>
                                <td class="text-end pe-3">
                                    <a href="<?= site_url('products/edit/' . $product->id) ?>"
                                        class="btn btn-sm btn-outline-info me-1">Edit</a>
                                    <a href="<?= site_url('products/delete/' . $product->id) ?>"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No products found. Add some!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>