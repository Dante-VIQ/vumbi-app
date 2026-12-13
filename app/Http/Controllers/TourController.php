<?php

namespace App\Http\Controllers;

use App\Models\PartnerPackage;
use App\Support\Persona;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class TourController extends Controller
{
    public function index(Request $request)
    {
        $query = PartnerPackage::active();

        // Search
        if ($search = $request->input('search', $request->input('q'))) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filters
        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }
        if ($difficulty = $request->input('difficulty')) {
            $query->where('difficulty', $difficulty);
        }
        if ($min = $request->input('min_price')) {
            $query->where('price', '>=', \App\Support\Money::kesFromUsd($min));
        }
        if ($max = $request->input('max_price')) {
            $query->where('price', '<=', \App\Support\Money::kesFromUsd($max));
        }
        if ($location = $request->input('location')) {
            $query->where('location', 'like', "%{$location}%");
        }

        // Persona tags: audience, interest, budget band, trip length, party size
        $query->tagged(Persona::sanitizeFilters($request->only(['audience', 'interest', 'budget', 'days', 'group'])));

        // Sort
        match ($request->input('sort')) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'newest'     => $query->latest(),
            default      => $query->latest(),
        };

        $packages = $query->paginate(12);


        // Filter options
        $types       = PartnerPackage::active()->distinct()->pluck('type');
        $difficulties = PartnerPackage::active()->whereNotNull('difficulty')->distinct()->pluck('difficulty');
        $locations    = PartnerPackage::active()->distinct()->pluck('location');
        $cultureLimit = $packages->total() <= 2 ? 8 : 4; // pad harder when tour inventory is thin
        return view('tours.index', compact('packages', 'types', 'difficulties', 'locations', 'cultureLimit'));
    }

    public function show(PartnerPackage $package)
    {
        abort_unless($package->active, 404);

        $similar = PartnerPackage::active()
                    ->where('id', '!=', $package->id)
                    ->where('type', $package->type)
                    ->take(4)
                    ->get();

        return view('tours.show', compact('package', 'similar'));
    }
}
