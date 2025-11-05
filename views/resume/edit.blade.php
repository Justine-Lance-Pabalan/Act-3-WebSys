@extends('layouts.app')

@section('title', 'Edit Resume')

@section('content')
<div class="container">
    <div class="header">
        <h1>✏️ Edit Your Resume</h1>
    </div>

    @if($errors->any())
        <div class="alert alert-error">
            Please fix the following errors:
            <ul style="margin-top: 10px; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('resume.update') }}">
        @csrf

        <label>Full Name: *</label>
        <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required>

        <label>Title / Position:</label>
        <input type="text" name="title" value="{{ old('title', $user->title) }}" placeholder="e.g., 3rd Year Computer Science Student">

        <label>Email: *</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>

        <label>Phone:</label>
        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+63 123 456 7890">

        <label>Skills:</label>
        <textarea name="skills" rows="3" placeholder="e.g., PHP, Laravel, JavaScript, PostgreSQL, HTML, CSS">{{ old('skills', $user->skills) }}</textarea>
        <small style="color: #666; display: block; margin-top: 5px;">💡 Tip: Separate skills with commas</small>

        <label>Education:</label>
        <textarea name="education" rows="6" placeholder="e.g., 
Elementary: School Name (2011-2017)
Junior High: School Name (2017-2021)
Senior High: School Name (2021-2023)
College: Batangas State University - BS Computer Science (2023-Present)">{{ old('education', $user->education) }}</textarea>

        <label>Experience:</label>
        <textarea name="experience" rows="6" placeholder="e.g., 
Position - Company Name (Years)
- Description of responsibilities
- Key achievements">{{ old('experience', $user->experience) }}</textarea>

        <div class="button-group">
            <button type="submit" class="btn btn-success">💾 Save Changes</button>
            <a href="{{ route('resume.show') }}" class="btn btn-secondary">❌ Cancel</a>
        </div>
    </form>
</div>
@endsection