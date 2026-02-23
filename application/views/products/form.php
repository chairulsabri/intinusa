<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= isset($product) ? 'Edit' : 'Add' ?> Product - CI3 CRUD
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .form-label {
            font-weight: 600;
            color: #495057;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
            border-color: #0d6efd;
        }

        .btn-submit {
            border-radius: 8px;
            font-weight: 600;
            padding: 12px;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="mb-4">
                    <a href="<?= site_url('products') ?>" class="text-decoration-none text-muted small">&larr; Back to
                        List</a>
                </div>

                <div class="card p-4">
                    <h3 class="fw-bold text-dark mb-4">
                        <?= isset($product) ? 'Edit Product' : 'Add New Product' ?>
                    </h3>

                    <?= form_open(current_url()) ?>
                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter product name"
                            value="<?= isset($product) ? html_escape($product->name) : '' ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Price (IDR)</label>
                        <input type="number" name="price" id="price" class="form-control" placeholder="0"
                            value="<?= isset($product) ? html_escape($product->price) : '' ?>" required>
                    </div>

                    <div class="mb-4">
                        <label for="category" class="form-label">Category</label>
                        <select name="category" id="category" class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="Electronics" <?= (isset($product) && $product->category == 'Electronics') ? 'selected' : '' ?>>Electronics</option>
                            <option value="Fashion" <?= (isset($product) && $product->category == 'Fashion') ? 'selected' : '' ?>>Fashion</option>
                            <option value="Groceries" <?= (isset($product) && $product->category == 'Groceries') ? 'selected' : '' ?>>Groceries</option>
                            <option value="Others" <?= (isset($product) && $product->category == 'Others') ? 'selected' : '' ?>>Others</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-submit">
                        <?= isset($product) ? 'Update Product' : 'Save Product' ?>
                    </button>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>