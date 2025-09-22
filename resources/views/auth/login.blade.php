@extends('templates.app', ['title' => 'Login | Pengaduan Masyarakat'])


@section('content-dinamis')
    <link href="{{ asset('assets/CSS/login.css') }}" rel="stylesheet">

    <body>
        <section class="container">
            <div class="login-container">
                <div class="circle circle-one"></div>
                <div class="form-container">
                    <img src="https://raw.githubusercontent.com/hicodersofficial/glassmorphism-login-form/master/assets/illustration.png"
                        alt="illustration" class="illustration" />
                    <h1 class="opacity">LOGIN</h1>
                    <form action="{{ Route('login.auth') }}" method="POST">
                        @csrf
                        @if (session('success'))
                            <div class="alert alert-success">{{ Session::get('success') }}</div>
                        @endif
                        @if (session('failed'))
                            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
                        @endif
                        <input type="email" id="email" name="email" class="form-control" placeholder="EMAIL" />
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <input type="password" id="password" name="password" class="form-control" placeholder="PASSWORD" />
                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <button type="submit" class="opacity">SUBMIT</button>
                    </form>
                    <div class="register-forget opacity">
                        <a href="{{ route('register')}}">REGISTER</a>
                    </div>
                </div>
                <div class="circle circle-two"></div>
            </div>
            <div class="theme-btn-container"></div>
        </section>
    </body>
@endsection
<script src="{{ asset('assets/js/login.js') }}"></script>
