@extends('layouts.app')
@section('title', 'Work')
@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24" x-data="{ filter: 'All' }">
        <div class="max-w-3xl mb-14">
            <p class="text-xs uppercase tracking-[0.2em] text-terra-500 mb-3">Work</p>
            <h1 class="font-serif text-4xl md:text-5xl text-char-900 leading-tight mb-6">Selected Projects</h1>
            <p class="text-char-800/60 leading-relaxed">Architecture, interiors, and brand environments across Melbourne and regional Victoria.</p>
        </div>
        <div class="flex gap-4 mb-12">
            <button @click="filter = 'All'" :class="filter === 'All' ? 'border-char-900 text-char-900' : 'border-warm-200 text-char-800/40 hover:text-char-800/60'" class="text-sm tracking-wide pb-2 border-b-2 transition">All</button>
            @foreach($categories as $cat)
                <button @click="filter = '{{ $cat }}'" :class="filter === '{{ $cat }}' ? 'border-char-900 text-char-900' : 'border-warm-200 text-char-800/40 hover:text-char-800/60'" class="text-sm tracking-wide pb-2 border-b-2 transition">{{ $cat }}</button>
            @endforeach
        </div>
        <div class="grid md:grid-cols-2 gap-x-8 gap-y-14">
            @foreach($projects as $p)
                <a href="{{ route('work.show', $p['slug']) }}" class="group" x-show="filter === 'All' || filter === '{{ $p['category'] }}'" x-transition>
                    <div class="aspect-[4/5] bg-warm-100 rounded-sm mb-5 flex items-center justify-center relative overflow-hidden border border-warm-200">
                        <svg class="w-16 h-16 text-warm-200" fill="none" stroke="currentColor" stroke-width="0.5" viewBox="0 0 24 24"><path d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 7.5h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z"/></svg>
                        <span class="absolute top-4 left-4 text-[10px] uppercase tracking-widest text-char-800/40">{{ $p['category'] }}</span>
                    </div>
                    <h3 class="font-serif text-2xl text-char-900 group-hover:text-terra-500 transition mb-1">{{ $p['title'] }}</h3>
                    <p class="text-sm text-char-800/40">{{ $p['location'] }} &middot; {{ $p['year'] }} &middot; {{ $p['area'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <h2 class="font-serif text-3xl text-char-900 mb-4">Have a project in mind?</h2>
        <p class="text-char-800/50 mb-8 max-w-md mx-auto">We'd love to hear about it. Every engagement starts with a free 30-minute conversation.</p>
        <a href="{{ route('contact') }}" class="inline-block px-8 py-3.5 bg-char-900 text-warm-100 text-sm tracking-wide hover:bg-terra-600 transition">Start a Conversation</a>
    </section>
@endsection
