@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="login-container" style="max-width: 450px;">
    <h2>✨ Create Account</h2>
    
    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        
        <label>Full Name:</label>
        <input type="text" name="name" placeholder="Juan Dela Cruz" value="{{ old('name') }}" required>

        <label>Username:</label>
        <input type="text" name="username" placeholder="Choose a username" value="{{ old('username') }}" required>

        <label>Email:</label>
        <input type="email" name="email" placeholder="your@email.com" value="{{ old('email') }}" required>

        <label>Password:</label>
        <input type="password" name="password" placeholder="Minimum 6 characters" required>

        <label>Confirm Password:</label>
        <input type="password" name="password_confirmation" placeholder="Re-enter password" required>

        <button type="submit" class="btn btn-success" style="width: 100%; margin-top: 20px;">
            Create Account 🎉
        </button>
    </form>

    <p style="text-align: center; margin-top: 20px; color: #666;">
        Already have an account? 
        <a href="{{ route('login') }}" style="color: #4facfe; font-weight: bold; text-decoration: none;">
            Login here! 🚀
        </a>
    </p>
</div>
@endsection