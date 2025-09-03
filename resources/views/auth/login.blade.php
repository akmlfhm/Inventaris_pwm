<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventaris - Login</title>

  <link rel="icon" href="{{ asset('enno/assets/img/logo-muhammadiyah.png') }}">
  <link rel="stylesheet" href="{{ url('assets/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ url('assets/fontawesome/css/all.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body, html {
      height: 100%;
      margin: 0;
      padding: 0;
      overflow: hidden;
    }

    #particles-js {
      position: absolute;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #9be15d, #00e3ae);
      z-index: -1;
    }

    .login-wrapper {
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }

    .login-card {
      width: 100%;
      max-width: 400px;
      padding: 2.5rem;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(15px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      color: white;
      animation: fadeIn 1s ease;
    }

    .login-card h4 {
      font-weight: 700;
      margin-bottom: 1rem;
    }

    .form-control {
      background-color: rgba(255, 255, 255, 0.1);
      border: none;
      border-radius: 10px;
      padding: 0.75rem 1rem;
      color: white;
    }

    .form-control::placeholder {
      color: #263693;
    }

    .form-control:focus {
      background-color: rgba(255, 255, 255, 0.2);
      outline: none;
      box-shadow: 0 0 0 2px #a8dadc;
    }

    .btn-login {
      width: 100%;
      padding: 0.75rem;
      border-radius: 10px;
      border: none;
      background-color: rgba(255, 255, 255, 0.2);
      color: #263693;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    .btn-login:hover {
      background-color: rgb(0, 153, 76);
    }

    .footer-link {
      margin-top: 1rem;
      color: #263693;
      font-size: 0.9rem;
    }

    .footer-link a {
      color: #263693;
      text-decoration: none;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .logo-img {
      max-width: 100px;
      margin-bottom: 15px;
    }

    
  </style>
</head>

<body>
  <div id="particles-js"></div>

  <div class="login-wrapper">
    <div class="login-card text-center">
      <img src="{{ asset('enno/assets/img/logo-muhammadiyah.png') }}" alt="Logo" class="logo-img">
      <h4 style="color: #263693;">Selamat Datang</h4>

      @include('utilities.alert')

      <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf
        <div class="form-group text-left">
          <input id="email" type="email" name="email" value="{{ old('email') }}"
            class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan Email" required>
          @error('email')
          <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group text-left mt-3">
          <input id="password" type="password" name="password"
            class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan Password" required>
          @error('password')
          <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        <button type="submit" class="btn btn-login mt-4">Login</button>
      </form>

      <div class="footer-link">
        Kembali ke Beranda? <a href="{{ url('/') }}">Klik Disini</a>
      </div>
    </div>
  </div>

  {{-- Scripts --}}
  <script src="{{ url('assets/js/jquery-3.5.1.min.js') }}"></script>
  <script src="{{ url('assets/bootstrap/js/bootstrap.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
  <script>
  particlesJS("particles-js", {
  particles: {
    number: {
      value: 30,
      density: {
        enable: true,
        value_area: 800
      }
    },
    shape: {
      type: "image",
      image: {
        src: "enno/assets/img/logo-muhammadiyah.png",  
        width: 30,
        height: 30
      }
    },
    opacity: {
      value: 0.6,
      random: false
    },
    size: {
      value: 15,
      random: true
    },
    move: {
      enable: true,
      speed: 2,
      direction: "none",
      straight: false
    }
  },
  interactivity: {
    detect_on: "canvas",
    events: {
      onhover: {
        enable: true,
        mode: "grab"
      }
    }
  },
  retina_detect: true
});

  </script>
</body>

</html>
