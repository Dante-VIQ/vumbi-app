@extends('layouts.studio', ['title' => 'Request a Demo | Vumbi Tech Studio', 'description' => 'See what Vumbi Tech Studio can build for you: request a walkthrough of our web apps, booking systems and growth tools.'])

@section('content')
    <livewire:request-demo />

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "Nafasi Platform",
  "operatingSystem": "Web",
  "applicationCategory": "HealthApplication",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "KES"
  }
}
</script>
@endsection