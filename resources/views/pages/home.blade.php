@extends('layouts.app')

@section('title', 'Comply')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Busan</p>
        <h1>Comply</h1>
        <p>Comply is a rule, the owner, the due date, and whether the evidence is filed.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Compliance</a>
        </div>
        <ul><li><strong>Rule</strong> — stored on each Compliance Checklist record.</li><li><strong>Owner</strong> — stored on each Compliance Checklist record.</li><li><strong>Due</strong> — stored on each Compliance Checklist record.</li><li><strong>Evidence filed</strong> — stored on each Compliance Checklist record.</li></ul>
    </div>
</section>
@endsection
