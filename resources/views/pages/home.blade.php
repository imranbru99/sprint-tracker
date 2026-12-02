@extends('layouts.app')

@section('title', 'Sprintdesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Porto</p>
        <h1>Sprintdesk</h1>
        <p>Sprintdesk names a sprint, the goal, the start, and the end.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Sprints</a>
        </div>
        <ul><li><strong>Sprint</strong> — stored on each Sprint Tracker record.</li><li><strong>Goal</strong> — stored on each Sprint Tracker record.</li><li><strong>Start</strong> — stored on each Sprint Tracker record.</li><li><strong>End</strong> — stored on each Sprint Tracker record.</li></ul>
    </div>
</section>
@endsection
