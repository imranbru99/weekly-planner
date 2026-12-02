@extends('layouts.app')

@section('title', 'Weekgrid')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Helsinki</p>
        <h1>Weekgrid</h1>
        <p>Weekgrid is a seven-day grid of blocks, with a theme for the week and a review on Sunday.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Week</a>
        </div>
        <ul><li><strong>Week theme</strong> — stored on each Weekly Planner record.</li><li><strong>Day</strong> — stored on each Weekly Planner record.</li><li><strong>Block</strong> — stored on each Weekly Planner record.</li><li><strong>Done</strong> — stored on each Weekly Planner record.</li><li><strong>Sunday review</strong> — stored on each Weekly Planner record.</li></ul>
    </div>
</section>
@endsection
