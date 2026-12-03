@extends('layouts.app')
@section('title', 'Fieldloft')
@section('meta_description', 'Salon Control Panel at Fieldloft is how a Lisbon salon opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lisbon · Salon and wellness</p>
<h1>Salon Control Panel</h1>
<p>Salon Control Panel at Fieldloft is how a Lisbon salon opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fieldloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fieldloft keeps</h2>
<p class="lede">These six books are the operating record for Salon Control Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Salon Control Panel</h3><p>Service, Stylist, Retail added, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Salon Control Panel</h3><p>Account, Contact, Opened, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fieldloft</h3><p>Payer, Net, Tax, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lisbon</h3><p>Role title, Phone, Hours this week, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Salon Control Panel</h3><p>Item, Last cost, Contract until, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fieldloft</h3><p>File reference, Minutes, Extra note, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fieldloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@salon-control-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@salon-control-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
