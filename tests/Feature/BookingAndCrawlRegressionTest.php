<?php

use App\Models\Blog;
use App\Models\PartnerPackage;
use App\Models\User;
use Livewire\Livewire;

beforeEach(fn () => $this->withoutVite());

function auditPackage(array $extra = []): PartnerPackage
{
    return PartnerPackage::create($extra + [
        'title' => 'Mara Weekend', 'slug' => 'mara-weekend', 'location' => 'Maasai Mara', 'description' => 'Game drives.',
        'price' => 45000, 'type' => 'safari', 'active' => true,
    ]);
}

test('clients sending a wildcard Accept header get the HTML homepage', function () {
    $this->get('/', ['Accept' => '*/*'])->assertOk()->assertSee('<h1', false)->assertSee('application/ld+json', false);
    $this->get('/', ['Accept' => 'text/markdown'])->assertOk()->assertHeader('Content-Type', 'text/markdown; charset=utf-8');
});

test('a booking can be sent without an email address', function () {
    $package = auditPackage();

    Livewire::test('booking-modal', ['partnerPackageId' => $package->id])
        ->set('form.first_name', 'Jane')
        ->set('form.phone', '+254 712 345678')
        ->set('form.start_date', now()->addMonth()->toDateString())
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSee('Thank You');

    $this->assertDatabaseHas('leads', ['partner_package_id' => $package->id, 'email' => null]);
});

test('imported day-by-day itineraries render', function () {
    auditPackage(['itinerary' => "Day 1: Arrive\nEvening drive\nDay 2: Leave"]);

    $this->get('/tours/mara-weekend')->assertOk()->assertSee('Evening drive');
});

test('the header media uploader is not public', function () {
    $this->get('/header')->assertRedirect(route('login'));
});

test('blog category pages render and old tag and culture links redirect', function () {
    $user = User::withoutEvents(fn () => User::factory()->create());
    Blog::withoutEvents(fn () => Blog::forceCreate(['title' => 'Great Zimbabwe', 'slug' => 'great-zimbabwe', 'description' => 'Stone city.', 'category' => 'History', 'user_id' => $user->id]));

    $this->get('/blog/category/History')->assertOk()->assertSee('Great Zimbabwe');
    $this->get('/blog/category/Nothing')->assertNotFound();
    $this->get('/blog/tag/anything')->assertRedirect(route('blog'));
    $this->get('/cultures')->assertRedirect('/culture');
});

test('every JSON-LD block on public pages is valid JSON', function () {
    auditPackage();

    foreach (['/', '/about', '/contact', '/tours', '/tours/mara-weekend', '/studio', '/demo', '/blog', '/discover'] as $url) {
        $html = $this->get($url)->assertOk()->getContent();
        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $blocks);

        foreach ($blocks[1] as $block) {
            json_decode($block);
            expect(json_last_error_msg())->toBe('No error', "Invalid JSON-LD on {$url}: " . substr(trim($block), 0, 120));
        }
    }
});
