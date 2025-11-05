@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="login-container">
    <h2>🎨 Login</h2>
    
    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        
        <label>Username:</label>
        <input type="text" name="username" placeholder="Enter your username" value="{{ old('username') }}" required>

        <label>Password:</label>
        <input type="password" name="password" placeholder="Enter password" required>

        <button type="submit" class="btn btn-success" style="width: 100%; margin-top: 20px;">
            Login 🚀
        </button>
    </form>

    <p style="text-align: center; margin-top: 20px; color: #666;">
        Don't have an account? 
        <a href="{{ route('register') }}" style="color: #4facfe; font-weight: bold; text-decoration: none;">
            Register here! ✨
        </a>
    </p>

    <p style="text-align: center; margin-top: 10px;">
        <a href="{{ route('home') }}" style="color: #764ba2; font-weight: bold; text-decoration: none;">
            ← Browse Public Resumes
        </a>
    </p>
</div>
@endsection