@extends('layouts.app')
@section('title', 'Architecture & Interior Design')
@section('content')

    <section class="relative bg-char-950 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-char-950 via-char-900 to-char-800/80"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-28 md:py-40">
            <div class="max-w-3xl">
                <h1 class="font-serif text-5xl md:text-6xl lg:text-7xl text-white leading-[1.1] mb-6">Spaces that<br>shape how<br>you <em class="text-terra-400">feel</em></h1>
                <p class="text-warm-200/60 text-lg max-w-lg mb-10 leading-relaxed">Melbourne architecture and interior design. We create homes, workplaces, and hospitality spaces with intention, materiality, and care.</p>
                <a href="{{ route('work.index') }}" class="inline-flex items-center gap-3 text-sm tracking-wide text-white border-b border-terra-400 pb-1 hover:text-terra-400 transition group">
                    View Our Work
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="mb-14">
            <p class="text-xs uppercase tracking-[0.2em] text-terra-500 mb-3">Selected Work</p>
            <div class="flex items-end justify-between">
                <h2 class="font-serif text-4xl text-char-900">Recent Projects</h2>
                <a href="{{ route('work.index') }}" class="text-sm text-char-800/50 border-b border-char-800/30 pb-0.5 hover:text-terra-500 hover:border-terra-500 transition hidden md:block">All Projects</a>
            </div>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($featured as $p)
                <a href="{{ route('work.show', $p['slug']) }}" class="group">
                    <div class="aspect-[4/5] bg-warm-100 rounded-sm mb-5 flex items-center justify-center relative overflow-hidden border border-warm-200">
                        <svg class="w-16 h-16 text-warm-200" fill="none" stroke="currentColor" stroke-width="0.5" viewBox="0 0 24 24"><path d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 7.5h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z"/></svg>
                        <span class="absolute top-4 left-4 text-[10px] uppercase tracking-widest text-char-800/40">{{ $p['category'] }}</span>
                    </div>
                    <h3 class="font-serif text-xl text-char-900 group-hover:text-terra-500 transition mb-1">{{ $p['title'] }}</h3>
                    <p class="text-sm text-char-800/40">{{ $p['location'] }} &middot; {{ $p['year'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="bg-char-950 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 text-center">
                @foreach($stats as $label => $val)
                    <div>
                        <div class="font-serif text-4xl text-terra-400 mb-2">{{ $val }}</div>
                        <div class="text-xs uppercase tracking-[0.15em] text-warm-200/40">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="grid md:grid-cols-2 gap-20 items-center">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-terra-500 mb-3">What We Do</p>
                <h2 class="font-serif text-4xl text-char-900 mb-6">Design as a<br>way of thinking</h2>
                <p class="text-char-800/60 leading-relaxed mb-8">We don't impose a style. We listen, study the site, understand the brief, and design spaces that emerge from the specifics of each project. The result is work that looks different every time — but always feels like FORM.</p>
                <div class="space-y-4">
                    @foreach($services as $s)
                        <a href="{{ route('services') }}" class="flex items-center justify-between py-4 border-b border-warm-200 group hover:border-terra-400 transition">
                            <div>
                                <h3 class="font-serif text-xl text-char-900 group-hover:text-terra-500 transition">{{ $s['name'] }}</h3>
                                <p class="text-sm text-char-800/40">{{ $s['desc'] }}</p>
                            </div>
                            <svg class="w-5 h-5 text-char-800/20 group-hover:text-terra-500 group-hover:translate-x-1 transition-all flex-shrink-0 ml-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="aspect-[4/5] bg-warm-100 rounded-sm flex items-center justify-center border border-warm-200">
                <div class="text-center">
                    <svg class="w-20 h-20 text-warm-200 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="0.5" viewBox="0 0 24 24"><path d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
                    <p class="text-xs text-warm-200/50 uppercase tracking-wider">Studio imagery</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-warm-100 border-y border-warm-200 py-20">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <svg class="w-8 h-8 text-terra-400/40 mx-auto mb-6" fill="currentColor" viewBox="0 0 24 24"><path d="M11.192 15.757c0-.88-.23-1.618-.69-2.217-.326-.412-.768-.683-1.327-.812-.55-.128-1.07-.137-1.54-.028-.16-.95.1-1.956.76-3.022.66-1.065 1.515-1.867 2.558-2.403L9.373 5c-.8.396-1.56.898-2.26 1.505-.71.607-1.34 1.305-1.9 2.094s-.98 1.68-1.25 2.69-.346 2.04-.217 3.1c.168 1.4.62 2.52 1.356 3.35.735.84 1.652 1.26 2.748 1.26.965 0 1.766-.29 2.4-.878.628-.576.943-1.28.943-2.108v-.256zm9.143 0c0-.88-.23-1.618-.69-2.217-.326-.42-.77-.695-1.327-.825-.56-.13-1.07-.14-1.55-.03-.16-.94.09-1.95.75-3.02.66-1.06 1.52-1.86 2.56-2.4L18.49 5c-.8.396-1.555.898-2.26 1.505-.708.607-1.34 1.305-1.894 2.094-.556.79-.97 1.68-1.24 2.69-.273 1.01-.345 2.04-.217 3.1.165 1.4.615 2.52 1.35 3.35.732.84 1.648 1.26 2.748 1.26.963 0 1.763-.29 2.4-.878.63-.576.945-1.28.945-2.108v-.256z"/></svg>
            <blockquote class="font-serif text-2xl md:text-3xl text-char-800 italic leading-relaxed mb-6">Architecture should be an extension of how you live — not a constraint you live around.</blockquote>
            <cite class="text-sm text-char-800/40 not-italic">Liam Chen, Founding Director</cite>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <h2 class="font-serif text-3xl text-char-900 mb-4">Let's talk about your project</h2>
        <p class="text-char-800/50 mb-8 max-w-md mx-auto">Whether it's a new home, a restaurant fitout, or a workplace redesign — we'd love to hear what you're thinking.</p>
        <a href="{{ route('contact') }}" class="inline-block px-8 py-3.5 bg-char-900 text-warm-100 text-sm tracking-wide hover:bg-terra-600 transition">Get in Touch</a>
    </section>

@endsection
