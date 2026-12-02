@extends('layouts.app')

@section('title', 'Sessionplan')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Nairobi</p>
        <h1>Sessionplan</h1>
        <p>Sessionplan writes the next session before you arrive: the focus, the moves, and the day.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Plan</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Workout Planner record.</li><li><strong>Focus</strong> — stored on each Workout Planner record.</li><li><strong>Moves</strong> — stored on each Workout Planner record.</li><li><strong>Place</strong> — stored on each Workout Planner record.</li></ul>
    </div>
</section>
@endsection
