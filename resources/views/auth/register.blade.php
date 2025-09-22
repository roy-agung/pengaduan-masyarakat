@extends('templates.app', ['title' => 'Register | Pengaduan Masyarakat'])

@section('content-dinamis')
    <link href="{{ asset('assets/CSS/login.css') }}" rel="stylesheet">

    <body>
        <section class="container">
            <div class="login-container">
                <div class="circle circle-one"></div>
                <div class="form-container">
                    <img src="https://raw.githubusercontent.com/hicodersofficial/glassmorphism-login-form/master/assets/illustration.png"
                        alt="illustration" class="illustration" />
                    <h1 class="opacity">REGISTER</h1>
                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf
                        @if (session('success'))
                            <div class="alert alert-success">{{ Session::get('success') }}</div>
                        @endif
                        @if (session('failed'))
                            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
                        @endif
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}"
                            placeholder="NAME">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}"
                            placeholder="EMAIL">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <input type="password" name="password" id="password" class="form-control text.dark" placeholder="PASSWORD">
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                            placeholder="CONFIRM PASSWORD">
                            <button type="submit" class="opacity">Register</button>
                        </form>
                    </div>
            </div>
        </section>
    </body>
@endsection
<script src="{{ asset('assets/js/login.js') }}"></script>
