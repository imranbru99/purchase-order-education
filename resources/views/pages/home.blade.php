@extends('layouts.app')
@section('title', 'Boldroom')
@section('meta_description', 'Manila is where Boldroom put Purchase Order Education. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Manila · Education</p>
<h1>Purchase Order Education</h1>
<p>Manila is where Boldroom put Purchase Order Education. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Boldroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Boldroom keeps</h2>
<p class="lede">These six books are the operating record for Purchase Order Education. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Purchase Order Education</h3><p>Purchase order number, Vendor, Lines, Received quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Purchase Order Education</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Boldroom</h3><p>Reference, Receipt sent, Late fee, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Manila</h3><p>Phone, Skill, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Purchase Order Education</h3><p>Ships from, Supply note, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Boldroom</h3><p>Owner, Closed, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Boldroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@purchase-order-education.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@purchase-order-education.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
