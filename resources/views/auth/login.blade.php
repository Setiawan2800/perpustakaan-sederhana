<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Log in</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition login-page">
  <div class="login-box">
    <div class="login-logo">
      <a href="#"><b>Login Dulu Bro</b></a>
    </div>
    <!-- /.login-logo -->
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Sign in to start your session</p>
        <div id="error-message" class="alert alert-danger" style="display: none;">
          Username atau password salah.
        </div>
        @if(Session::has('error'))
            <div id="pesan" class="alert alert-danger" role="alert">
                {{ Session::get('error') }}
            </div>
        @endif
        {{-- @if($errors->any())
    <div class="alert alert-danger" role="alert" id="pesan">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif --}}
<form action="{{ route('postlogin') }}" method="post">
  @csrf
  <div class="input-group mb-3">
      <input type="text" class="form-control @error('username') is-invalid @enderror" name="username" placeholder="Username" value="{{ old('username') }}">
      <div class="input-group-append">
          <div class="input-group-text">
              <span class="fas fa-user"></span>
          </div>
      </div>
      @error('username')
          <div class="invalid-feedback">
              {{ $message }}
          </div>
      @enderror
  </div>
  <div class="input-group mb-3">
      <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Password">
      <div class="input-group-append">
          <div class="input-group-text">
              <span class="fas fa-lock"></span>
          </div>
      </div>
      @error('password')
          <div class="invalid-feedback">
              {{ $message }}
          </div>
      @enderror
  </div>
  <div class="row">
      <div class="col-8">
          <div class="icheck-primary">
              <input type="checkbox" id="remember">
              <label for="remember">Remember Me</label>
          </div>
      </div>
      <div class="col-4">
          <button type="submit" class="btn btn-primary btn-block">Sign In</button>
      </div>
  </div>
</form>

        {{-- @if(Session::has('success'))
    <div class="alert alert-success" role="alert" id="success-alert">
        {{ Session::get('success') }}
    </div>
@endif --}}
{{-- <script>
  // Tampilkan alert selama 5 detik lalu sembunyikan
  setTimeout(function() {
      var alertElement = document.getElementById('success-alert');
      if (alertElement) {
          alertElement.style.display = 'none';
      }
  }, 5000);

  // Mengarahkan ke halaman login setelah beberapa detik
  setTimeout(function() {
      window.location.href = "{{ route('login') }}";
  }, 5000); // Redirect setelah 5 detik
</script> --}}
  
        <div class="social-auth-links text-center mb-3">
          <p>- OR -</p>
          <a href="#" class="btn btn-block btn-primary">
            <i class="fab fa-facebook mr-2"></i> Sign in using Facebook
          </a>
          <a href="#" class="btn btn-block btn-danger">
            <i class="fab fa-google-plus mr-2"></i> Sign in using Google+
          </a>
        </div>
        <!-- /.social-auth-links -->
  
        <p class="mb-1">
          <a href="forgot-password.html">I forgot my password</a>
        </p>
        <p class="mb-0">
          <a href="register" class="text-center">Register a new membership</a>
        </p>
      </div>
      <!-- /.login-card-body -->
    </div>
  </div>
  <!-- /.login-box -->
  
  <!-- jQuery -->
  <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

  {{-- <script>
    // Mengatur timeout untuk menyembunyikan pesan setelah 5 detik
    const myTimeout = setTimeout(hideAlert, 3000);
    
    function hideAlert() {
        // Menyembunyikan elemen dengan ID 'pesan'
        const alertElement = document.getElementById("pesan");
        if (alertElement) {
            alertElement.style.display = "none";
        }
    }
</script> --}}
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
