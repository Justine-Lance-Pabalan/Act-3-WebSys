@extends('layouts.app')

@section('title', 'Public Resume - ' . ($user->full_name ?? $user->name))

@section('content')
<div class="container">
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
            <p><em>Skills information not available.</em></p>
        @endif
    </div>

    <div class="section">
        <h2>🎓 Education</h2>
        @if($user->education)
            <div class="edu-item">
                <p style="white-space: pre-line;">{{ $user->education }}</p>
            </div>
        @else
            <p><em>Education information not available.</em></p>
        @endif
    </div>

    <div class="section">
        <h2>💻 Experience</h2>
        @if($user->experience)
            <div class="exp-item">
                <p style="white-space: pre-line;">{{ $user->experience }}</p>
            </div>
        @else
            <p><em>Experience information not available.</em></p>
        @endif
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <p style="color: #764ba2; font-size: 1.2rem; font-weight: bold;">
            🌟 This is a public resume page
        </p>
    </div>
</div>
@endsection