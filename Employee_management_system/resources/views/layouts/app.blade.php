<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body {
            padding-bottom: 60px; /* space for footer */
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: #212529; /* same as bg-dark */
            z-index: 1030; /* on top of content */
        }
    </style>
</head>
<body>

  
  <nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid d-flex justify-content-between">
      <a class="navbar-brand" href="#">Employee Management System</a>
      @auth
      @if(auth()->user()->username)
      <div class="row">
        <div class="col-md-6">
        <span class="text-white">{{ auth()->user()->username }}</span>
        </div>
        <div class="col-md-6">
      <form action="/logout" method="POST">
      @csrf
      <button class="btn btn-sm btn-outline-light">Logout</button>
      </form>
        </div>
      </div>
      @endif
      @endauth
    </div>
  </nav>


  <div class="container mx-auto mt-5">
      @if($message=Session::get('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <strong>Success</strong> {{$message}}
                    <button class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
                </div>
            @endif
      @yield('content')
  </div>

  <footer class="footer py-2">
      <div class="container d-flex flex-column align-items-center">
          <a class="navbar-brand text-white mb-1" href="#" style="font-size:12px;">
            Copyrights <i class="bi bi-r-circle"></i>
          </a>
          <p class="text-white mb-0" style="font-size:12px;">
            R Thuvarakan (BSc Hons Computer Science)
          </p>
      </div>
  </footer>

</body>
</html>
