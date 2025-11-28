@extends('layouts.default')
@section('header')
    <header>
        <h2>This is a header</h2>
    </header>
@endsection

@section('maincontent')
    <main>
        <h1>Home</h1>
        <form action="{{ route('formSubmitted') }}" method="post">'
            @csrf
            <label for="fullname">Full name:</label>
            <input type="text" name="fullname" id="fullname" required>
            <br><br>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" placeholder="type your email!" required>
            <br><br>
            <button type="submit">Submit</button>
        </form>
    </main>
@endsection

@section('footer')
<footer>
    <h2>This is the footer</h2>
</footer>
@endsection
