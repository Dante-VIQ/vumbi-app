<?php

use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\PartnerLeadController;
use App\Http\Controllers\Admin\PartnerPackageController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CulturalController;
use App\Http\Controllers\CultureController;
use App\Http\Controllers\DiscoveryController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TourController;
use App\Models\Blog;
use App\Models\Culture;
use App\Models\Destination;
use App\Models\HeaderMedia;
use App\Models\PartnerPackage;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/quiz', [\App\Http\Controllers\QuizController::class, 'show'])->name('quiz');
Route::post('/quiz', [\App\Http\Controllers\QuizController::class, 'submit'])->middleware('throttle:10,1')->name('quiz.submit');
Route::get('/faq', \App\Http\Controllers\FaqController::class)->name('faq');
Route::get('/llms.txt', \App\Http\Controllers\LlmsController::class)->name('llms');

Route::get('/', [HomePageController::class, 'home'])->name('home');

Route::get('/go/{source}/{tourId}', [RedirectController::class, 'affiliate'])
    ->whereNumber('tourId')
    ->name('affiliate.redirect');

Route::get('/culture', [CulturalController::class, 'index'])->name('cultures.give');
Route::get('/culture/{culture}', function (string $culture) {
    $record = Culture::where('slug', $culture)->first();

    if (! $record && ctype_digit($culture)) {
        $record = Culture::findOrFail((int) $culture);
        if ($record->slug) {
            return redirect()->route('pages.culture', $record->slug, 301);
        }
    }

    return app(CulturalController::class)->show($record ?? abort(404));
})->name('pages.culture');
Route::permanentRedirect('/cultures', '/culture');

Route::get('/destinations', [PlaceController::class, 'index'])->name('destinations.give');
Route::get('/destinations/{destination}', [PlaceController::class, 'show'])->name('pages.destination');
Route::get('/doctor/{id}', function ($id) {
    $destination = Destination::where('legacy_doctor_id', $id)->firstOrFail();
    return redirect()->route('pages.destination', ['destination' => $destination->slug], 301);
})->whereNumber('id');

Route::get('/doctors/{id}', function ($id) {
    return redirect("/doctor/$id", 301);
})->whereNumber('id');

Route::post('/inquiry/send-quote', [InquiryController::class, 'sendQuote'])
    ->middleware('throttle:5,1')
    ->name('inquiry.send-quote');

Route::get('/inquiry/thank-you/{quote}', [InquiryController::class, 'thankYou'])
    ->name('inquiry.thank-you');

Route::get('/trips', fn () => redirect('/services', 301));
Route::get('/trips/{style}', [\App\Http\Controllers\TripStyleController::class, 'show'])
    ->whereIn('style', ['adventure', 'youth', 'groups'])
    ->name('trips.show');

Route::view('/about', 'pages.about')->name('about');
Route::get('/services', fn () => view('pages.services', ['styles' => \App\Support\TripStyles::all()]))->name('services');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/privacy-policy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/safari-checklist', 'pages.safari-checklist')->name('safari-checklist');
Route::get('/newsletter/unsubscribe/{id}', [\App\Http\Controllers\NewsletterUnsubscribeController::class, 'show'])
    ->whereNumber('id')->middleware('signed')->name('newsletter.unsubscribe');
Route::post('/newsletter/unsubscribe/{id}', [\App\Http\Controllers\NewsletterUnsubscribeController::class, 'destroy'])
    ->whereNumber('id')->middleware('signed')->name('newsletter.unsubscribe.confirm');
Route::view('/ecosystem', 'pages.ecosystem');
Route::view('/header', 'pages.header-media')->middleware(['auth', 'role:master|engineer']);
Route::view('/studio', 'studio');
Route::view('/studio/contact', 'studio-contact', [
    'title' => 'Contact Vumbi Tech Studio',
    'description' => 'Tell us about your website, web app or growth project. Vumbi Tech Studio replies within 24 business hours.',
])->name('studio.contact');
Route::get('/studio/case-studies/{slug}', function (string $slug) {
    $study = config("case_studies.$slug");
    abort_if(! $study, 404);
    return view('studio-case-study', ['study' => $study, 'slug' => $slug, 'title' => $study['name'].' case study | Vumbi Tech Studio']);
})->where('slug', '[a-z0-9-]+')->name('studio.case-study');
Route::view('/demo', 'demo');

Route::get('/booking/{partnerPackage:slug}', function (PartnerPackage $partnerPackage) {
    abort_unless($partnerPackage->active, 404);

    return view('booking', compact('partnerPackage'));
})->name('booking');

Route::prefix('discover')->group(function () {
    Route::get('/', [DiscoveryController::class, 'index'])->name('discover.index');
    Route::match(['get', 'post'], '/search', [DiscoveryController::class, 'search'])->middleware('throttle:30,1')->name('discover.search');
    Route::get('/{country}/{city}', [CityController::class, 'show'])->name('discover.city');
});

Route::prefix('tours')->name('tours.')->group(function () {
    Route::get('/', [TourController::class, 'index'])->name('index');
    Route::get('/{package:slug}', [TourController::class, 'show'])->name('show');
});

Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit')->middleware('throttle:5,10');

Route::get('/portfolio', function () {
    return view('portfolio', [
        'title' => 'Daniel Maina: AI Engineer & Founder | Vumbi Tech Studio',
        'description' => 'Portfolio of Daniel Maina, self-taught engineer and founder building booking, travel and AI products in Kenya.',
    ]);
})->name('portfolio');

Route::get('/blog', function () {
    $blogs = Blog::latest()->paginate(12);
    return view('blog', compact('blogs'));
})->name('blog');

Route::get('/blog/{blog}', function (string $blog) {
    // Old numeric URLs (/blog/32) are already indexed: send them permanently to the slug URL.
    if (ctype_digit($blog)) {
        $post = Blog::findOrFail((int) $blog);
        $target = route('blog.show', $post->slug ?: $post->id);
        if ($post->slug) {
            $query = request()->getQueryString();

            return redirect($target . ($query ? '?' . $query : ''), 301);
        }
    } else {
        $post = Blog::where('slug', $blog)->firstOrFail();
    }

    $post->load('author');

    return view('singleblog', ['blog' => $post]);
})->name('blog.show');

Route::get('/blog/category/{category}', function ($category) {
    $blogs = Blog::where('category', $category)->latest()->paginate(12);
    abort_if($blogs->isEmpty(), 404);

    return view('blog.category', compact('blogs', 'category'));
})->name('blog.category');

// Posts have no tags column; send any old tag link to the blog instead of erroring.
Route::get('/blog/tag/{tag}', fn () => redirect()->route('blog', [], 301))->name('blog.tag');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard')->middleware('verified');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:master|engineer'])
    ->prefix('admin')
    ->group(function () {
        Route::view('/africa', 'admin.dashboard');
        Route::resource('blogs', BlogController::class);
        Route::delete('blogs/bulk/delete', [BlogController::class, 'bulkDestroy'])->name('blogs.bulk-destroy');
        Route::resource('cultures', CultureController::class);
        Route::view('/places', 'pages.destination-manager');
        Route::view('/people', 'pages.culture-manager');
        Route::resource('packages', PartnerPackageController::class);
        Route::get('leads', [PartnerLeadController::class, 'index'])->name('leads.index');
        Route::get('leads/export', [PartnerLeadController::class, 'export'])->name('leads.export');
        Route::get('leads/{lead}', [PartnerLeadController::class, 'show'])->name('leads.show');
        Route::patch('leads/{lead}/status', [PartnerLeadController::class, 'updateStatus'])->name('leads.update-status');

        // Email list and campaigns
        Route::get('subscribers', [\App\Http\Controllers\Admin\SubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('subscribers/export', [\App\Http\Controllers\Admin\SubscriberController::class, 'export'])->name('subscribers.export');
        Route::resource('campaigns', \App\Http\Controllers\Admin\EmailCampaignController::class)->except(['show'])->parameters(['campaigns' => 'campaign']);
        Route::get('campaigns/{campaign}', [\App\Http\Controllers\Admin\EmailCampaignController::class, 'show'])->name('campaigns.show')->whereNumber('campaign');
        Route::get('campaigns/{campaign}/preview', [\App\Http\Controllers\Admin\EmailCampaignController::class, 'preview'])->name('campaigns.preview');
        Route::post('campaigns/{campaign}/test', [\App\Http\Controllers\Admin\EmailCampaignController::class, 'test'])->name('campaigns.test')->middleware('throttle:10,1');
        Route::post('campaigns/{campaign}/send', [\App\Http\Controllers\Admin\EmailCampaignController::class, 'send'])->name('campaigns.send');
    });

require __DIR__.'/api.php';
require __DIR__.'/auth.php';
