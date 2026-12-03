@extends('layouts.app')
@section('title', 'Vividyard')
@section('meta_description', 'In Oslo, Vividyard runs Clinic Analytics as the daily book of the clinic, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Oslo · Healthcare</p>
<h1>Clinic Analytics</h1>
<p>In Oslo, Vividyard runs Clinic Analytics as the daily book of the clinic, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Vividyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Vividyard keeps</h2>
<p class="lede">These six books are the operating record for Clinic Analytics. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic Analytics</h3><p>Chart, Clinician, Fee, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic Analytics</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Vividyard</h3><p>Reference, Chase on, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Oslo</h3><p>Station, Skill, Crew note, Emergency contact</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic Analytics</h3><p>Supplier SKU, Last cost, Lead days, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Vividyard</h3><p>Location, What happened, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Vividyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@clinic-analytics.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@clinic-analytics.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
