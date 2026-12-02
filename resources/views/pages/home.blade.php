@extends('layouts.app')

@section('title', 'Debtline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Debtline</h1>
        <p>Debtline tracks who you owe, the balance, the rate, and the next payment date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Debts</a>
        </div>
        <ul><li><strong>Lender</strong> — stored on each Debt Tracker record.</li><li><strong>Balance</strong> — stored on each Debt Tracker record.</li><li><strong>Rate</strong> — stored on each Debt Tracker record.</li><li><strong>Next payment</strong> — stored on each Debt Tracker record.</li><li><strong>Note</strong> — stored on each Debt Tracker record.</li></ul>
    </div>
</section>
@endsection
