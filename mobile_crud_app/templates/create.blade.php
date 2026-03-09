<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  </head>
  <body>
    <nav class="navbar navbar-expand bg-black">
        <div class="container-fluid">
            <a href="#" class="navbar-brand text-light">Laravel CRUD</a>
        </div>
    </nav>
    <div class="Container mt-5">
        <div class="row mb-3">
            <div class="ml-10 mt-10" style="margin: 20px">
            <h5><i class="bi bi-plus-square-fill"></i> Add new product</h5>
            <hr>

            <nav class="my-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Add New Product</li>
                </ol>
            </nav>
            <div class="col-md-8">
                <form action="" method="post">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="name" class="form-label">Name:</label>
                            <input type="text" name="name" id="name" placeholder="Enter Product Name" class="form-control">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="mrp" class="form-label">M.R.P</label>
                            <input type="text" name="mrp" id="mrp" class="form-control" placeholder="Enter MRP">
                        </div>
                        <div class="col-md-6">
                            <label for="selling" class="form-label">Selling Price</label>
                            <input type="text" name="selling" id="selling" class="form-control" placeholder="Enter Selling Price">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="desc">Description</label>
                            <textarea name="desc" id="desc" style="resize: : none; height: 150px;" class="form-control" placeholder="Enter description"></textarea>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="image" class="form-label">Product image</label>
                            <input type="file" name="image" id="image" class="form-control" />
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Product</button>
                    <button type="reset" class="btn btn-danger">Clear All</button>
                    
                </form>
            </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>