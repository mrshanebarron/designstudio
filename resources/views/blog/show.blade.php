@extends('layouts.app')
@section('title', $post['title'])
@section('content')
    <article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-sm text-char-800/40 hover:text-terra-500 transition mb-10">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            All Insights
        </a>
        <div class="flex items-center gap-3 mb-4">
            <span class="text-[10px] uppercase tracking-widest text-terra-500">{{ $post['category'] }}</span>
            <span class="text-char-800/20">&middot;</span>
            <span class="text-xs text-char-800/40">{{ $post['date'] }}</span>
            <span class="text-char-800/20">&middot;</span>
            <span class="text-xs text-char-800/40">{{ $post['read'] }} read</span>
        </div>
        <h1 class="font-serif text-3xl md:text-4xl text-char-900 leading-snug mb-8">{{ $post['title'] }}</h1>

        <div class="aspect-[16/9] bg-warm-100 rounded-sm flex items-center justify-center border border-warm-200 mb-10">
            <div class="text-center">
                <svg class="w-16 h-16 text-warm-200 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="0.5" viewBox="0 0 24 24"><path d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
                <p class="text-xs text-warm-200/50 uppercase tracking-wider">Feature image</p>
            </div>
        </div>

        <div class="prose-custom space-y-5 text-char-800/70 leading-relaxed text-[15px]">
            <p class="text-lg text-char-800/80 leading-relaxed">{{ $post['excerpt'] }}</p>
            <p>{{ $post['body'] }}</p>
            <p>This is the kind of thinking that underpins every FORM project. Not decoration — intention. Not style — response. Each decision is made in conversation with the project's site, brief, and materials. The result is work that feels specific, grounded, and genuinely considered.</p>
            <p>We'll continue to share more of our thinking here. If you're interested in how design decisions get made — not just what they look like — this is the right place.</p>
        </div>

        <div class="border-t border-warm-200 mt-12 pt-8">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-char-900 rounded-full flex items-center justify-center">
                    <span class="font-serif text-sm text-warm-100">LC</span>
                </div>
                <div>
                    <p class="text-sm font-medium text-char-900">Liam Chen</p>
                    <p class="text-xs text-char-800/40">Founding Director, FORM Studio</p>
                </div>
            </div>
        </div>
    </article>

    @if(count($related))
        <section class="border-t border-warm-200">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <h2 class="text-xs uppercase tracking-[0.15em] text-char-800/40 mb-8">Continue Reading</h2>
                <div class="space-y-6">
                    @foreach($related as $r)
                        <a href="{{ route('blog.show', $r['slug']) }}" class="group flex items-start justify-between gap-6">
                            <div>
                                <h3 class="font-serif text-xl text-char-900 group-hover:text-terra-500 transition mb-1">{{ $r['title'] }}</h3>
                                <p class="text-sm text-char-800/40">{{ $r['category'] }} &middot; {{ $r['read'] }} read</p>
                            </div>
                            <svg class="w-5 h-5 text-char-800/20 group-hover:text-terra-500 group-hover:translate-x-1 transition-all flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
