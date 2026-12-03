@extends('layouts.app')
@section('title', 'Service Menu Manager')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Grovefield keeps Service Menu Manager on one screen so a salon and wellness team in Singapore can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Service Menu Manager</h3><p>Dish, Course, Allergens, Recipe note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Service Menu Manager</h3><p>Account, Contact, Owner, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Grovefield</h3><p>Payer, Due, Net, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Singapore</h3><p>Role title, Hourly rate, Hired, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Service Menu Manager</h3><p>Item, Pack quantity, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Grovefield</h3><p>Location, Follow up, Closed, Minutes</p></div></a></div>
</div></section>
@endsection
