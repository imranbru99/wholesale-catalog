@extends('layouts.app')
@section('title', 'Driftdock')
@section('meta_description', 'Mumbai is where Driftdock put Wholesale Catalog. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mumbai · Wholesale</p>
<h1>Wholesale Catalog</h1>
<p>Mumbai is where Driftdock put Wholesale Catalog. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Driftdock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Driftdock keeps</h2>
<p class="lede">These six books are the operating record for Wholesale Catalog. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Catalog</h3><p>Order number, Account, Location, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Catalog</h3><p>Account, Contact, Location, Approved</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Driftdock</h3><p>Reference, Money note, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mumbai</h3><p>Phone, Hours this week, Review, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Catalog</h3><p>Ships from, Currency, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Driftdock</h3><p>Owner, Follow up, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Driftdock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-catalog.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-catalog.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
