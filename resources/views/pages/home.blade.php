@extends('layouts.app')

@section('title', 'Giftlist')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Medellin</p>
        <h1>Giftlist</h1>
        <p>Giftlist remembers a person, an occasion, an idea, and whether you already bought it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Gifts</a>
        </div>
        <ul><li><strong>Person</strong> — stored on each Gift Tracker record.</li><li><strong>Occasion</strong> — stored on each Gift Tracker record.</li><li><strong>Idea</strong> — stored on each Gift Tracker record.</li><li><strong>Bought</strong> — stored on each Gift Tracker record.</li></ul>
    </div>
</section>
@endsection
