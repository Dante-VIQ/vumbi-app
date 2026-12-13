<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class HomePageController extends Controller
{
    private const RESOURCE_LINK = '<https://vumbiventures.com/llms.txt>; rel="describedby"; type="text/plain"; title="LLM site guide"';

    public function home(Request $request)
    {
        if ($request->prefers(['text/html', 'text/markdown']) === 'text/markdown') {
            return response($this->markdownRepresentation())
                ->header('Content-Type', 'text/markdown; charset=utf-8')
                ->header('Vary', 'Accept')
                ->header('Link', self::RESOURCE_LINK);
        }

        $blogs = Blog::latest()
            ->with('author')
            ->take(3)
            ->get();

        $featuredBlog = Blog::where('is_featured', true)
            ->latest()
            ->first();

        return response()
            ->view('home', compact('blogs', 'featuredBlog'))
            ->header('Vary', 'Accept')
            ->header('Link', self::RESOURCE_LINK);
    }

    private function markdownRepresentation(): string
    {
        $name = config('seo.name', 'Vumbi Ventures');
        $tagline = config('seo.tagline', 'Travel discovery and storytelling for Kenya and East Africa.');
        $definition = config('seo.definition', 'Vumbi Ventures connects travellers with local trip partners across Kenya and East Africa.');

        return implode("\n", [
            '# ' . $name,
            '',
            '> ' . $tagline,
            '',
            $definition,
            '',
            'Vumbi Ventures connects travellers with vetted local partners. Partner operators deliver the trips; Vumbi Ventures does not operate vehicles itself.',
            '',
            '## Plan a trip',
            '- [Discover destinations and trip options](https://vumbiventures.com/discover)',
            '- [Browse all partner trips](https://vumbiventures.com/tours)',
            '- [Adventure trips](https://vumbiventures.com/trips/adventure): hikes, climbs and multi-day expeditions.',
            '- [Youth trips](https://vumbiventures.com/trips/youth): budget-friendly trips and shared departures.',
            '- [Group trips](https://vumbiventures.com/trips/groups): options for families, friends, schools and teams.',
            '- [Services](https://vumbiventures.com/services): learn how trip planning works.',
            '',
            '## Featured destinations',
            '- [Maasai Mara National Reserve](https://vumbiventures.com/destinations): wildlife safaris and Great Migration game drives.',
            '- [Lake Nakuru and the Rift Valley](https://vumbiventures.com/destinations): rhino sanctuaries and short safari getaways.',
            '- [Amboseli](https://vumbiventures.com/destinations): elephant herds and views of Mount Kilimanjaro.',
            '- [Zanzibar](https://vumbiventures.com/destinations): beach, spice and wildlife experiences.',
            '- [Diani Beach](https://vumbiventures.com/destinations): coastal stays and water activities.',
            '',
            '## About and information',
            '- [About Vumbi Ventures](https://vumbiventures.com/about)',
            '- [Frequently asked questions](https://vumbiventures.com/faq)',
            '- [Field Notes and travel guides](https://vumbiventures.com/blog)',
            '- [Contact Vumbi Ventures](https://vumbiventures.com/contact)',
            '- [Sitemap](https://vumbiventures.com/sitemap.xml)',
            '',
        ]);
    }

    public function setDymanicSeo(\App\Models\Landing $landing)
    {
        $landing->seo->update([
            'title' => 'Vumbi Ventures — Discover Africa. Before You Travel.',
            'description' => 'Real stories, live prices, hidden gems, and authentic African experiences from Kenya to Cape Town.',
            'image' => 'images/posts/1.jpg', // Will point to `public_path('images/posts/1.jpg')`
        ]);
    }
}
