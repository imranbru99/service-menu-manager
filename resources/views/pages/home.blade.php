@extends('layouts.app')
@section('title', 'Grovefield')
@section('meta_description', 'Grovefield keeps Service Menu Manager on one screen so a salon and wellness team in Singapore can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Singapore · Salon and wellness</p>
<h1>Service Menu Manager</h1>
<p>Grovefield keeps Service Menu Manager on one screen so a salon and wellness team in Singapore can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Grovefield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Grovefield keeps</h2>
<p class="lede">These six books are the operating record for Service Menu Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Service Menu Manager</h3><p>Dish, Course, Allergens, Recipe note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Service Menu Manager</h3><p>Account, Contact, Owner, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Grovefield</h3><p>Payer, Due, Net, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Singapore</h3><p>Role title, Hourly rate, Hired, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Service Menu Manager</h3><p>Item, Pack quantity, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Grovefield</h3><p>Location, Follow up, Closed, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Grovefield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@service-menu-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@service-menu-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
