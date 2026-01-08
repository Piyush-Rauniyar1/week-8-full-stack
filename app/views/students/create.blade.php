@extends('layouts.master')

@section('content')
    <h1>Add Student</h1>
    <form method="post" action="?page=store">
        <p>
            <label>Name<br>
                <input type="text" name="name" required>
            </label>
        </p>
        <p>
            <label>Email<br>
                <input type="email" name="email" required>
            </label>
        </p>
        <p>
            <label>Course<br>
                <input type="text" name="course" required>
            </label>
        </p>
        <p>
            <button type="submit">Save</button>
            <a href="?page=index">Cancel</a>
        </p>
    </form>
@endsection
