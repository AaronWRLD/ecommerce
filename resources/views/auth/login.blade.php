{{-- 🚨 THE FIX: Point this to your WORKING layout 🚨 --}}
@extends('components.mylayouts.layout-default')

@section('content')
{{-- Hero Header to match your Shop/Home style --}}
<div class="hero-wrap hero-bread" style="background: var(--luxury-teal); padding: 4em 0;">
    <div class="container text-center">
        <h1 style="color: white !important; font-weight: 800;">Member Login</h1>
    </div>
</div>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6 ftco-animate"> {{-- Added animation to match your theme --}}
            <div class="card shadow-lg border-0" style="border-radius: 15px;">
                <div class="card-header text-white text-center py-3" style="background-color: var(--luxury-teal); border-radius: 15px 15px 0 0;">
                    <h4 class="mb-0">{{ __('ElderEaseTT Login') }}</h4>
                </div>

                <div class="card-body p-5">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="Email_Address" class="form-label fw-bold" style="color: var(--luxury-teal);">{{ __('Email Address') }}</label>
                            <input id="Email_Address" type="email" class="form-control @error('Email_Address') is-invalid @enderror" name="Email_Address" value="{{ old('Email_Address') }}" required autocomplete="email" autofocus placeholder="Enter your email" style="height: 50px; border-radius: 8px;">

                            @error('Email_Address')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold" style="color: var(--luxury-teal);">{{ __('Password') }}</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••" style="height: 50px; border-radius: 8px;">

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label text-muted" for="remember">
                                {{ __('Keep me logged in') }}
                            </label>
                        </div>

                        <div class="d-grid gap-2">
                            {{-- Using your Luxury Teal for the button --}}
                            <button type="submit" class="btn btn-lg text-white btn-primary" style="background-color: var(--luxury-teal) !important; border-radius: 8px; py: 12px;">
                                {{ __('Sign In') }}
                            </button>

                            @if (Route::has('password.request'))
                                <a class="btn btn-link text-decoration-none text-muted small" href="{{ route('password.request') }}">
                                    {{ __('Forgot Password?') }}
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
