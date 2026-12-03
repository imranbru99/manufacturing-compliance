@extends('layouts.app')
@section('title', 'Crownhouse')
@section('meta_description', 'Crownhouse keeps Manufacturing Compliance on one screen so a manufacturing team in Jakarta can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Jakarta · Manufacturing</p>
<h1>Manufacturing Compliance</h1>
<p>Crownhouse keeps Manufacturing Compliance on one screen so a manufacturing team in Jakarta can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Crownhouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Crownhouse keeps</h2>
<p class="lede">These six books are the operating record for Manufacturing Compliance. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Manufacturing Compliance</h3><p>Control, Rule reference, Checked, Good quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Manufacturing Compliance</h3><p>Account, Contact, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Crownhouse</h3><p>Payer, Issued, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Jakarta</h3><p>Role title, Shift, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Manufacturing Compliance</h3><p>Item, Supplier SKU, Next delivery, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Crownhouse</h3><p>Next step, Extra note, Happened, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Crownhouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@manufacturing-compliance.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@manufacturing-compliance.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
