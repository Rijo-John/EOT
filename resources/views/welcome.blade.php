@extends('layouts.app')

@section('title', __('welcome.title') . ' - Login')

@section('content')
<div class="text-center">
    <div class="mb-4">
        <i class="fas fa-users-cog fa-4x text-primary mb-3"></i>
        <h2 class="mb-2">{{ __('welcome.title') }}</h2>
        <p class="text-muted">{{ __('welcome.subtitle') }}</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    @if(session('status'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
        </div>
    @endif

    <div class="mb-4">
        <h5 class="mb-3">{{ __('welcome.microsoft_login.title') }}</h5>
        <a href="{{ route('auth.microsoft') }}" class="btn btn-outline-primary w-100 mb-2">
            <i class="fab fa-microsoft me-2"></i>{{ __('welcome.microsoft_login.button_text') }}
        </a>
        <small class="text-muted">{{ __('welcome.microsoft_login.description') }}</small>
    </div>

    <hr class="my-4">

    <div class="mt-4">
        <h5 class="mb-3">{{ __('welcome.admin_login.title') }}</h5>
        <form method="POST" action="{{ route('login') }}" class="row g-3">
            @csrf
            <div class="col-12">
                <label class="form-label">{{ __('welcome.admin_login.username_label') }}</label>
                <input type="text" name="username" class="form-control" placeholder="{{ __('welcome.admin_login.username_placeholder') }}" required>
            </div>
            <div class="col-12">
                <label class="form-label">{{ __('welcome.admin_login.password_label') }}</label>
                <input type="password" name="password" class="form-control" placeholder="{{ __('welcome.admin_login.password_placeholder') }}" required>
            </div>
            <div class="col-12 d-grid">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-sign-in-alt me-2"></i>{{ __('welcome.admin_login.button_text') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection