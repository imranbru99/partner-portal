@extends('layouts.app')

@section('title', 'Partnerroom')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Helsinki</p>
        <h1>Partnerroom</h1>
        <p>Partnerroom lists a partner, the deal they can see, and whether the file is open.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Partner portal</a>
        </div>
        <ul><li><strong>Partner</strong> — stored on each Partner Portal record.</li><li><strong>Deal</strong> — stored on each Partner Portal record.</li><li><strong>Open</strong> — stored on each Partner Portal record.</li><li><strong>Note</strong> — stored on each Partner Portal record.</li></ul>
    </div>
</section>
@endsection
