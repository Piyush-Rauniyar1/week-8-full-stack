@extends('layouts.master')

@section('content')
    <h1>Edit Student</h1>
    @if(!$student)
        <p class="muted">Student not found.</p>
    @else
    <form method="post" action="?page=update&id={{ $student['id'] }}">
        <p>
            <label>Name<br>
                <input type="text" name="name" value="{{ $student['name'] }}" required>
            </label>
        </p>
        <p>
            <label>Email<br>
                <input type="email" name="email" value="{{ $student['email'] }}" required>
            </label>
        </p>
        <p>
            <label>Course<br>
                <input type="text" name="course" value="{{ $student['course'] }}" required>
            </label>
        </p>
        <p>
            <button type="submit">Update</button>
            <a href="?page=index">Cancel</a>
        </p>
    </form>
    @endif
@endsection
