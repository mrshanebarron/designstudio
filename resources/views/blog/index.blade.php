@extends('layouts.app')
@section('title', 'Insights')
@section('content')
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="mb-16">
            <p class="text-xs uppercase tracking-[0.2em] text-terra-500 mb-3">Insights</p>
            <h1 class="font-serif text-4xl md:text-5xl text-char-900 leading-tight mb-6">Thinking out loud</h1>
            <p class="text-char-800/60 leading-relaxed max-w-2xl">Notes on architecture, design process, and the ideas that shape how we work.</p>
        </div>
        <div class="space-y-0">
            @foreach($posts as $post)
                <a href="{{ route('blog.show', $post['slug']) }}" class="group block py-8 {{ !$loop->first ? 'border-t border-warm-200' : '' }}">
                    <div class="flex items-start justify-between gap-8">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="text-[10px] uppercase tracking-widest text-terra-500">{{ $post['category'] }}</span>
                                <span class="text-char-800/20">&middot;</span>
                                <span class="text-xs text-char-800/40">{{ $post['read'] }} read</span>
                            </div>
                            <h2 class="font-serif text-2xl text-char-900 group-hover:text-terra-500 transition mb-2 leading-snug">{{ $post['title'] }}</h2>
                            <p class="text-sm text-char-800/50 leading-relaxed">{{ $post['excerpt'] }}</p>
                        </div>
                        <div class="hidden sm:flex flex-col items-end flex-shrink-0 pt-1">
                            <span class="text-sm text-char-800/30">{{ $post['date'] }}</span>
                            <svg class="w-5 h-5 text-char-800/20 group-hover:text-terra-500 group-hover:translate-x-1 transition-all mt-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="bg-warm-100 border-y border-warm-200 py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="font-serif text-2xl text-char-900 mb-3">Stay in the loop</h2>
            <p class="text-sm text-char-800/50 mb-6">We publish a few times a year. No spam — just thoughts on design that we think are worth sharing.</p>
            <form class="flex gap-3 max-w-md mx-auto">
                <input type="email" placeholder="you@example.com" class="flex-1 px-4 py-3 bg-white border border-warm-200 rounded-sm text-sm focus:border-terra-500 outline-none transition">
                <button type="submit" class="px-6 py-3 bg-char-900 text-warm-100 text-sm tracking-wide hover:bg-terra-600 transition">Subscribe</button>
            </form>
        </div>
    </section>
@endsection
