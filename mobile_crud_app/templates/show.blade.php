<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mobile CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
            <div class="ml-10 mt-10" style="margin: 20px">
            <h5><i class="bi bi-folder2-open"></i> Product Details</h5>
            <hr>

            <nav class="my-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active"> Product Details</li>
                </ol>
            </nav> 
            
            <div class="card">
                <img src="{{ asset('images/image.jpg') }}" alt="Samsung" class="card-img-top"/>
                <div class="card-body">
                <h5 class="card-title fw-bold">Samsung Phone</h5>
                <p class="card-text fw-bold">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Veritatis ipsam unde ut adipisci! Voluptas ad fugit possimus perferendis animi libero facilis dolore dicta harum, iure vero asperiores! Labore, nisi iure.</p>
                <p class="fw-bold">MRP: <small class="text-danger text-decoration-line-through">Rs. 25000</small></p>
                <p class="fw-bold">Selling Price: <small class="text-success">Rs. 18500</small></p>
                </div>
            </div>
            
        </div>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>