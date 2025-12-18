@extends('layouts.app')

@section('title', __('messages.login'))

@section('content')
<style>
    .login-container {
        max-width: 400px;
        margin: 50px auto;
    }

    .login-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .login-header h2 {
        color: #667eea;
        margin-bottom: 10px;
    }

    .lang-switch-login {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
    }
</style>

<div class="login-container">
    <div class="login-header">
        <h2>{{ __('messages.app_title') }}</h2>
    </div>

    <div class="lang-switch-login">
        <a href="{{ route('language.switch', 'fr') }}" 
           class="lang-btn {{ app()->getLocale() == 'fr' ? 'active' : '' }}">FR</a>
        <a href="{{ route('language.switch', 'en') }}" 
           class="lang-btn {{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        
        <div class="form-group">
            <label for="username">{{ __('messages.username') }}</label>
            <input type="text" 
                   id="username" 
                   name="username" 
                   class="form-control" 
                   value="{{ old('username') }}" 
                   required 
                   autofocus>
            @error('username')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">{{ __('messages.password') }}</label>
            <input type="password" 
                   id="password" 
                   name="password" 
                   class="form-control" 
                   required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">
            {{ __('messages.login') }}
        </button>
    </form>
</div>
@endsection
