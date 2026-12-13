@extends('layouts.app')

@section('title', Str::title($category) . ' Stories | Vumbi Ventures Field Notes')
@section('description', 'Field Notes on ' . Str::lower($category) . ': guides and stories from Kenya, East Africa and across the continent.')
@section('canonical', route('blog.category', $category))

@section('content')
    <div class="max-w-5xl mx-auto px-6 pt-28 pb-16">
        <h1 class="text-3xl md:text-4xl font-bold mb-8">{{ Str::title($category) }} stories</h1>
        <div class="grid md:grid-cols-2 gap-6">
            @foreach ($blogs as $post)
                <a href="{{ $post->url }}" class="block rounded-2xl border border-zinc-200 p-6 hover:border-[#8B5A2B] transition">
                    <h2 class="text-xl font-semibold">{{ $post->title }}</h2>
                    <p class="text-sm text-zinc-600 mt-2">{{ Str::limit(strip_tags($post->description), 140) }}</p>
                </a>
            @endforeach
        </div>
        <div class="mt-8">{{ $blogs->links() }}</div>
        <p class="mt-10"><a href="{{ route('tours.index') }}" class="font-semibold text-[#8B5A2B] underline">Browse Kenya safari packages</a></p>
    </div>
@endsection
