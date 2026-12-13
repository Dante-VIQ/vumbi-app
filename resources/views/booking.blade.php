@extends('layouts.booking')

@section('meta_title', 'Book ' . $partnerPackage->title . ' | Vumbi Ventures')
@section('meta_description', 'Request to book ' . $partnerPackage->title . ' in ' . $partnerPackage->location . '. No payment needed now: we confirm availability first.')
@section('canonical_url', route('tours.show', $partnerPackage))

@section('content')
    <div class="container mx-auto px-4 pt-28 pb-12">
        <h1 class="text-2xl font-bold text-center mb-6">Book {{ $partnerPackage->title }}</h1>
        <div class="bg-zinc-950 rounded-3xl max-w-2xl mx-auto">
        <livewire:booking-modal :partner-package-id="$partnerPackage->id" />
        </div>
    </div>
@endsection