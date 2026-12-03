@extends('layouts.app')
@section('title', 'Beacongate')
@section('meta_description', 'Approval Professional at Beacongate is how a Nairobi office opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Nairobi · Professional services</p>
<h1>Approval Professional</h1>
<p>Approval Professional at Beacongate is how a Nairobi office opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Beacongate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Beacongate keeps</h2>
<p class="lede">These six books are the operating record for Approval Professional. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Approval Professional</h3><p>Matter, Opened, Hours, Fee</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Approval Professional</h3><p>Account, Contact, Reference, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Beacongate</h3><p>Money record, Method, Reference, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Nairobi</h3><p>Role title, Shift, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Approval Professional</h3><p>Item, Supplier SKU, Pack quantity, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Beacongate</h3><p>Location, What happened, Severity, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Beacongate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@approval-professional.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@approval-professional.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
