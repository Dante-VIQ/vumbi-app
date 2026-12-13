@extends('layouts.studio')

@section('content')
    <livewire:studio-page />

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "SoftwareHouse",
  "name": "Vumbi Ventures Tech Studio",
  "url": "https://vumbiventures.com",
  "address": {
    "@type": "PostalAddress",
    "addressCountry": "KE"
  },
  "knowsAbout": ["Custom Software Development", "SaaS Licensing", "Healthcare Systems", "Logistics Platforms"]
}
</script>
@endsection