@extends('layouts.app')

@section('title', 'My Resume')

@section('content')
<div class="container">
    @if(session('success'))
        <div class="alert alert-success">
            ✨ {{ session('success') }}
        </div>
    @endif

    <div class="header">
        <h1>{{ $user->full_name ?? $user->name }}</h1>
        <h3>{{ $user->title ?? 'Professional' }}</h3>
        <p>📧 Email: {{ $user->email }} | 📱 Phone: {{ $user->phone ?? 'N/A' }}</p>
    </div>

    <div class="section">
        <h2>💼 Skills</h2>
        @if($user->skills)
            <div class="skills">
                @foreach(explode(',', $user->skills) as $skill)
                    <span class="skill-tag">{{ trim($skill) }}</span>
                @endforeach
            </div>
        @else
            <p><em>No skills added yet. Update your resume to add skills!</em></p>
        @endif
    </div>

    <div class="section">
        <h2>🎓 Education</h2>
        @if($user->education)
            <div class="edu-item">
                <p style="white-space: pre-line;">{{ $user->education }}</p>
            </div>
        @else
            <p><em>No education information yet.</em></p>
        @endif
    </div>

    <div class="section">
        <h2>💻 Experience</h2>
        @if($user->experience)
            <div class="exp-item">
                <p style="white-space: pre-line;">{{ $user->experience }}</p>
            </div>
        @else
            <p><em>No work experience yet, but actively building projects!</em></p>
        @endif
    </div>

    <div class="button-group">
        <a href="{{ route('resume.edit') }}" class="btn">✏️ Edit Resume</a>
        <a href="{{ route('public.resume', $user->id) }}" target="_blank" class="btn btn-success">🌐 View Public Resume</a>
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-secondary">🚪 Logout</button>
        </form>
    </div>
</div>
@endsection
