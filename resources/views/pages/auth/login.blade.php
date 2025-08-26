<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login::SIPS</title>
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
                                {{-- <img src="_voler/dist/assets/images/logoecv.png" height="48" class=''> --}}
                                <h4>SIPS</h4>
                                <p>Please sign-in to your account</p>
                                
                                {{-- Session Status (Success Message) --}}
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

                            <form action="{{ route('login') }}" method="post">
                                @csrf
                                
                                {{-- username Field --}}
                                <div class="form-group position-relative has-icon-left">
                                    <label for="username">username</label>
                                    <div class="position-relative">
                                        <input type="text" 
                                               class="form-control @error('username') is-invalid @enderror" 
                                               id="username" 
                                               name="username" 
                                               value="{{ old('username') }}"
                                               placeholder="username"
                                               required 
                                               autofocus 
                                               autocomplete="username">
                                        <div class="form-control-icon">
                                            <i data-feather="mail"></i>
                                        </div>
                                    </div>
                                    @error('username')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Password Field --}}
                                <div class="form-group position-relative has-icon-left">
                                    <div class="clearfix">
                                        <label for="password">Password</label>
                                        @if (Route::has('password.request'))
                                            <a href="{{ route('password.request') }}" class='float-end'>
                                                <small>Forgot password?</small>
                                            </a>
                                        @endif
                                    </div>
                                    <div class="position-relative">
                                        <input type="password" 
                                               name="password" 
                                               id="password"
                                               class="form-control @error('password') is-invalid @enderror" 
                                               placeholder="Password"
                                               required 
                                               autocomplete="current-password">
                                        <div class="form-control-icon">
                                            <i data-feather="lock"></i>
                                        </div>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Remember Me Checkbox --}}
                                <div class='form-check clearfix my-4'>
                                    <div class="checkbox float-start">
                                        <input type="checkbox" id="remember_me" name="remember" class='form-check-input'>
                                        <label for="remember_me">{{ __('Remember me') }}</label>
                                    </div>
                                </div>

                                {{-- Submit Button --}}
                                <div class="clearfix">
                                    <button type="submit" class="btn btn-primary float-end">
                                        {{ __('Log in') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('_voler/dist/assets/js/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('_voler/dist/assets/js/app.js') }}"></script>
    <script src="{{ asset('_voler/dist/assets/js/main.js') }}"></script>
</body>

</html>