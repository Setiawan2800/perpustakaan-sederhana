{{-- <!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{('login_style/fonts/icomoon/style.css')}}">

    <link rel="stylesheet" href="{{'login_style/css/owl.carousel.min.css'}}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{'login_style/css/bootstrap.min.css'}}">
    
    <!-- Style -->
    <link rel="stylesheet" href="{{'login_style/css/style.css'}}">
    
    <title>Login #6</title>
  </head>
  <body>

    <section class="vh-100" style="background-color: rgb(243,243,243)">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col col-xl-10">
            <div class="card" style="border-radius: 1rem;  box-shadow: rgba(0, 0, 0, 0.16) 3px 6px 8px, rgba(0, 0, 0, 0.23) 3px 6px 8px;">
            <div class="row g-0">
                <div class="col-md-6 col-lg-6 d-flex align-items-center">
                    <div class="card-body p-4 p-lg-5 text-black">
                        
                    <div class="d-flex align-items-center mb-3 pb-1">
                        <i class="fa-solid fa-book-open fa-2xl"></i>
                        <p class="h1 fw-bold mb-0">トップ文学</p>
                    </div>
                    @if(Session::has('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ Session::get('error') }}
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Sign Up your account</h5>
                            <div class="form-outline mb-4">
                                <input type="text"  class="form-control form-control-lg" name="username" placeholder="Username"/>
                            </div>
                            <div class="form-outline mb-4">
                                <input type="password"  class="form-control form-control-lg" name="password" placeholder="Password"/>
                            </div>
                            
                            <div class="pt-1 mb-4">
                                <button class="btn btn-dark btn-lg btn-block" type="submit">Sign Up</button>
                            </div>
                            
                            <p class="mb-5 pb-lg-2" style="color: #393f81;">Already have a account? <a href="/"
                            style="color: #099EF4;">Login here</a></p>
                        </form>
                        
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 d-none d-md-block">
                <img src="{{ ('login_style/images/bg_2.jpg')}}"
                    alt="login form" class="img-fluid" style="border-radius: 0 1rem 1rem 0;" />
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
    </section>

    <script>
        const myTimeout = setTimeout(myGreeting, 3000);
        function myGreeting() {
            document.getElementById("pesan").style.display = "none";
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
  
    
    
    <script src="https://kit.fontawesome.com/5b6a9f73a7.js" crossorigin="anonymous"></script>
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html> --}}

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Registration Page</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
</head>
<body class="hold-transition register-page">
<div class="register-box">
  <div class="register-logo">
    <a href="../../index2.html"><b>Admin</b>LTE</a>
  </div>

  <div class="card">
    <div class="card-body register-card-body">
      <p class="login-box-msg">Register a new membership</p>
      @if($errors->any())
    <div class="alert alert-danger" role="alert" id="pesan">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@if(Session::has('success'))
    <script>
        // Tampilkan pesan konfirmasi dengan pilihan untuk login
        if (confirm("{{ Session::get('success') }}")) {
            // Jika pengguna memilih "OK", arahkan ke halaman login
            window.location.href = "{{ route('login') }}";
        }
    </script>
@endif


      {{-- @if(Session::has('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ Session::get('error') }}
                        </div>
                    @endif --}}
      <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="input-group mb-3">
          <input type="text" class="form-control" name='username' placeholder="Username" value="{{ old('username') }}">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="email" class="form-control" name='email' placeholder="Email" value="{{ old('email') }}">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" name='password' placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="agreeTerms" name="terms" value="agree">
              <label for="agreeTerms">
               I agree to the <a href="#">terms</a>
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Register</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
    
      <div class="social-auth-links text-center">
        <p>- OR -</p>
        <a href="#" class="btn btn-block btn-primary">
          <i class="fab fa-facebook mr-2"></i>
          Sign up using Facebook
        </a>
        <a href="#" class="btn btn-block btn-danger">
          <i class="fab fa-google-plus mr-2"></i>
          Sign up using Google+
        </a>
      </div>

      <a href="/" class="text-center">I already have a membership</a>
    </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
</div>
<!-- /.register-box -->

<!-- jQuery -->
<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('dist/js/adminlte.min.js')}}"></script>
<script>
  // Menyembunyikan pesan error setelah 5 detik
  const myTimeout = setTimeout(hideAlert, 5000);
  
  function hideAlert() {
      const alertElement = document.getElementById("pesan");
      if (alertElement) {
          alertElement.style.display = "none";
      }
  }
</script>
</body>
</html>
