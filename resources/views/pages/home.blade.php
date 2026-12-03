@extends('layouts.app')
@section('title', 'Ridgeloft')
@section('meta_description', 'For automotive in Mexico City, Ridgeloft uses Garage Compliance instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mexico City · Automotive</p>
<h1>Garage Compliance</h1>
<p>For automotive in Mexico City, Ridgeloft uses Garage Compliance instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ridgeloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ridgeloft keeps</h2>
<p class="lede">These six books are the operating record for Garage Compliance. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Garage Compliance</h3><p>Control, Rule reference, Findings, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Garage Compliance</h3><p>Account, Contact, Due, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ridgeloft</h3><p>Payer, Method, Money state, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mexico City</h3><p>Phone, Hired, Active, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Garage Compliance</h3><p>Supplier SKU, Pack quantity, Last cost, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ridgeloft</h3><p>Owner, Follow up, File reference, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ridgeloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@garage-compliance.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@garage-compliance.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
