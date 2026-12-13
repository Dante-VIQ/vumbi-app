<?php

beforeEach(fn () => $this->withoutVite());

test('homepage provides metadata, one descriptive h1, business schema and trust links', function () {
    $response = $this->get('/')->assertOk();
    $html = $response->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML($html);
    $xpath = new DOMXPath($dom);
    $h1s = $xpath->query('//h1');

    expect(trim($xpath->evaluate('string(//title)')))->not->toBe('')
        ->and(trim($xpath->evaluate('string(//meta[@name="description"]/@content)')))->not->toBe('')
        ->and(trim($xpath->evaluate('string(//link[@rel="canonical"]/@href)')))->toBe(url('/'))
        ->and($h1s->length)->toBe(1)
        ->and(trim($h1s->item(0)->textContent))->toContain('East Africa Safari')
        ->and($html)->toContain('href="mailto:')
        ->and($html)->toContain('href="tel:')
        ->and($html)->toContain('href="/about"')
        ->and($html)->toContain('href="/contact"')
        ->and($html)->toContain('href="'.route('terms').'"')
        ->and($html)->toContain('application/ld+json');

    $types = collect(homepageJsonLd($html));
    $business = $types->first(fn ($node) => in_array('Organization', (array) ($node['@type'] ?? []), true));

    expect($business)->not->toBeNull()
        ->and($business['email'])->toBe(config('seo.email'))
        ->and($business['telephone'])->toBe(config('seo.telephone'))
        ->and($business['sameAs'])->not->toBeEmpty();
});

function homepageJsonLd(string $html): array
{
    preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);

    return array_map(fn ($json) => json_decode($json, true), $matches[1]);
}
