<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register::SIPS</title>
    <link rel="stylesheet" href="{{ asset('_voler/dist/assets/css/bootstrap.css') }}">
    <link rel="shortcut icon" href="{{ asset('_voler/dist/assets/images/favicon.svg') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('_voler/dist/assets/css/app.css') }}">
</head>

<body>
    <div id="auth">  
        <div class="container">
            <div class="row">
                <div class="col-md-5 col-sm-12 mx-auto">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="text-center mb-5">
                                <h4>SIPS</h4>
                                <p>Create your account</p>

                                {{-- Session Status --}}
                                @if (session('status'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session('status') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif

                                {{-- General Error Messages --}}
                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif
                            </div>

                            {{-- Register Form --}}
                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                {{-- Name --}}
                                <div class="form-group position-relative has-icon-left mb-3">
                                    <label for="name">Name</label>
                                    <input type="text" 
                                           id="name" 
                                           name="name" 
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name') }}" 
                                           required autofocus autocomplete="name" />
                                    <div class="form-control-icon">
                                        <i data-feather="user"></i>
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Username --}}
                                <div class="form-group position-relative has-icon-left mb-3">
                                    <label for="username">Username</label>
                                    <input type="text" 
                                           id="username" 
                                           name="username" 
                                           class="form-control @error('username') is-invalid @enderror"
                                           value="{{ old('username') }}" 
                                           required autofocus autocomplete="username" />
                                    <div class="form-control-icon">
                                        <i data-feather="user"></i>
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="form-group position-relative has-icon-left mb-3">
                                    <label for="email">Email</label>
                                    <input type="email" 
                                           id="email" 
                                           name="email" 
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email') }}" 
                                           required autocomplete="username" />
                                    <div class="form-control-icon">
                                        <i data-feather="mail"></i>
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Password --}}
                                <div class="form-group position-relative has-icon-left mb-3">
                                    <label for="password">Password</label>
                                    <input type="password" 
                                           id="password" 
                                           name="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           required autocomplete="new-password" />
                                    <div class="form-control-icon">
                                        <i data-feather="lock"></i>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Confirm Password --}}
                                <div class="form-group position-relative has-icon-left mb-4">
                                    <label for="password_confirmation">Confirm Password</label>
                                    <input type="password" 
                                           id="password_confirmation" 
                                           name="password_confirmation" 
                                           class="form-control @error('password_confirmation') is-invalid @enderror" 
                                           required autocomplete="new-password" />
                                    <div class="form-control-icon">
                                        <i data-feather="check-square"></i>
                                    </div>
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Submit --}}
                                <div class="clearfix mb-3">
                                    <button type="submit" class="btn btn-primary float-end">
                                        {{ __('Register') }}
                                    </button>
                                </div>

                                {{-- Redirect to Login --}}
                                <div class="text-center">
                                    <p class="text-muted">
                                        {{ __('Already registered?') }}
                                        <a href="{{ route('login') }}">{{ __('Login here') }}</a>
                                    </p>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('_voler/dist/assets/js/feather-icons/feather.min.js') }}"></script>
    <script>
        feather.replace()
    </script>
    <script src="{{ asset('_voler/dist/assets/js/app.js') }}"></script>
    <script src="{{ asset('_voler/dist/assets/js/main.js') }}"></script>
</body>

</html>
