@extends('layouts.app')

@section('title', 'Browse Resumes')

@section('content')
<div class="container">
    <div class="header">
        <h1>📚 Resume Catalog</h1>
        <p style="margin-top: 10px;">Browse through our community of professionals</p>
        
        <div style="margin-top: 20px;">
            @auth
                <a href="{{ route('resume.show') }}" class="btn">My Resume</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn">Login</a>
                <a href="{{ route('register') }}" class="btn btn-success">Register</a>
            @endauth
        </div>
    </div>

    @if($users->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 30px;">
            @foreach($users as $user)
                <a href="{{ route('public.resume', $user->id) }}" style="text-decoration: none;">
                    <div class="resume-card">
                        <div class="resume-card-header">
                            <div class="avatar">{{ strtoupper(substr($user->full_name ?? $user->name, 0, 2)) }}</div>
                            <h3>{{ $user->full_name ?? $user->name }}</h3>
                        </div>
                        
                        <p class="resume-card-title">{{ $user->title ?? 'Professional' }}</p>
                        
                        @if($user->skills)
                            <div class="skills" style="margin-top: 15px;">
                                @foreach(array_slice(explode(',', $user->skills), 0, 3) as $skill)
                                    <span class="skill-tag" style="font-size: 0.85rem; padding: 6px 12px;">
                                        {{ trim($skill) }}
                                    </span>
                                @endforeach
                                @if(count(explode(',', $user->skills)) > 3)
                                    <span style="color: #666; font-size: 0.9rem;">
                                        +{{ count(explode(',', $user->skills)) - 3 }} more
                                    </span>
                                @endif
                            </div>
                        @endif
                        
                        <div class="view-resume-btn">
                            View Resume →
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="section" style="text-align: center; padding: 60px 20px;">
            <h2 style="margin-bottom: 20px;">📭 No Resumes Yet</h2>
            <p style="font-size: 1.1rem; color: #666; margin-bottom: 30px;">
                Be the first to create your resume and showcase your skills!
            </p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-success">Get Started 🚀</a>
            @endguest
        </div>
    @endif
</div>

<style>
    .resume-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        border: 4px solid #4facfe;
        box-shadow: 5px 5px 0px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .resume-card:hover {
        transform: translateY(-5px) rotate(-1deg);
        box-shadow: 8px 8px 0px rgba(102, 126, 234, 0.4);
    }

    .resume-card-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
    }

    .avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: bold;
        box-shadow: 3px 3px 0px rgba(0,0,0,0.2);
    }

    .resume-card h3 {
        margin: 0;
        color: #333;
        font-size: 1.3rem;
    }

    .resume-card-title {
        color: #764ba2;
        font-weight: bold;
        font-size: 1rem;
        margin: 10px 0;
    }

    .view-resume-btn {
        margin-top: 20px;
        padding: 10px;
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        text-align: center;
        border-radius: 15px;
        font-weight: bold;
        box-shadow: 3px 3px 0px rgba(0,0,0,0.2);
    }
</style>
@endsection