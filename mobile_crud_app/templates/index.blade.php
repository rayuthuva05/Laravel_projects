
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mobile CRUD</title>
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
        <div class="row">
            <div style="margin: 10px" class="d-flex justify-content-between">
                <h5><i class="bi bi-journal-richtext"></i>Product details</h5>
                <a href="/create" class="btn btn-primary"><i class="bi bi-plus-circle"></i> New Product</a>
            </div>
            <div class="col-md-12 table-responsive mt-3">
                <table class="table table-boardered">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Image</th>
                            <th>Product</th>
                            <th>MRP</th>
                            <th>Selling Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for ($i=0;$i<5;$i++)
                            <tr>
                            <td>1.</td>
                            <td><img src="{{ asset('images/image.jpg') }}" alt="Product1" style="width: 50px; height: 50px; object-fit: contain"/></td>
                            <td><a href="#show">Samsung</a></td>
                            <td>25600</td>
                            <td>24000</td>
                            <td>
                                <a href="" class="bi bi-pencil-square btn btn-dark btn-sm"></a>
                                <a href="" class="bi bi-trash btn btn-danger btn-sm"></a>
                            </td>
                        </tr>
                        @endfor
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>