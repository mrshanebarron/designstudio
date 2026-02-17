@extends('layouts.app')
@section('title', $project['title'])
@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <a href="{{ route('work.index') }}" class="inline-flex items-center gap-2 text-sm text-char-800/40 hover:text-terra-500 transition mb-10">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            All Projects
        </a>
        <div class="grid lg:grid-cols-2 gap-16">
            <div>
                <span class="text-xs uppercase tracking-[0.15em] text-terra-500">{{ $project['category'] }}</span>
                <h1 class="font-serif text-4xl md:text-5xl text-char-900 leading-tight mt-2 mb-6">{{ $project['title'] }}</h1>
                <p class="text-char-800/60 leading-relaxed mb-8">{{ $project['desc'] }}</p>
                <dl class="grid grid-cols-2 gap-y-4 border-t border-warm-200 pt-6">
                    <div><dt class="text-xs uppercase tracking-wider text-char-800/40 mb-1">Location</dt><dd class="text-sm text-char-800">{{ $project['location'] }}</dd></div>
                    <div><dt class="text-xs uppercase tracking-wider text-char-800/40 mb-1">Year</dt><dd class="text-sm text-char-800">{{ $project['year'] }}</dd></div>
                    <div><dt class="text-xs uppercase tracking-wider text-char-800/40 mb-1">Area</dt><dd class="text-sm text-char-800">{{ $project['area'] }}</dd></div>
                    <div><dt class="text-xs uppercase tracking-wider text-char-800/40 mb-1">Scope</dt><dd class="text-sm text-char-800">{{ $project['scope'] }}</dd></div>
                </dl>
            </div>
            <div class="aspect-[4/5] bg-warm-100 rounded-sm flex items-center justify-center border border-warm-200">
                <div class="text-center">
                    <svg class="w-24 h-24 text-warm-200 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="0.5" viewBox="0 0 24 24"><path d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
                    <p class="text-xs text-warm-200/50 uppercase tracking-wider">Project photography</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-char-950 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xs uppercase tracking-[0.2em] text-terra-400 mb-8">Project Highlights</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($project['highlights'] as $h)
                    <div class="border border-white/10 rounded-sm p-6">
                        <span class="text-terra-400/60 font-mono text-xs">0{{ $loop->iteration }}</span>
                        <p class="text-white text-sm leading-relaxed mt-2">{{ $h }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-3 gap-6">
            @for($i = 0; $i < 3; $i++)
                <div class="aspect-[3/4] bg-warm-100 rounded-sm flex items-center justify-center border border-warm-200">
                    <p class="text-xs text-warm-200/50 uppercase tracking-wider">Detail {{ $i + 1 }}</p>
                </div>
            @endfor
        </div>
    </section>

    @if(count($related))
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
            <h2 class="font-serif text-3xl text-char-900 mb-10">More Projects</h2>
            <div class="grid md:grid-cols-2 gap-8">
                @foreach($related as $r)
                    <a href="{{ route('work.show', $r['slug']) }}" class="group">
                        <div class="aspect-[16/10] bg-warm-100 rounded-sm mb-4 flex items-center justify-center border border-warm-200">
                            <svg class="w-12 h-12 text-warm-200" fill="none" stroke="currentColor" stroke-width="0.5" viewBox="0 0 24 24"><path d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 7.5h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z"/></svg>
                        </div>
                        <h3 class="font-serif text-xl text-char-900 group-hover:text-terra-500 transition mb-1">{{ $r['title'] }}</h3>
                        <p class="text-sm text-char-800/40">{{ $r['location'] }} &middot; {{ $r['year'] }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
