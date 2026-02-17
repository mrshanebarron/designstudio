@extends('layouts.app')
@section('title', 'Services')
@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="max-w-3xl mb-16">
            <p class="text-xs uppercase tracking-[0.2em] text-terra-500 mb-3">Services</p>
            <h1 class="font-serif text-4xl md:text-5xl text-char-900 leading-tight mb-6">What we do</h1>
            <p class="text-char-800/60 leading-relaxed">Every project is different, but our approach is consistent: listen carefully, study the context, design with intention, and deliver with precision. Here's how we can help.</p>
        </div>
        <div class="space-y-16">
            @foreach($services as $i => $s)
                <div class="grid lg:grid-cols-2 gap-12 {{ $i > 0 ? 'pt-16 border-t border-warm-200' : '' }}">
                    <div>
                        <span class="text-xs text-terra-400/60 font-mono">0{{ $i + 1 }}</span>
                        <h2 class="font-serif text-3xl text-char-900 mt-2 mb-4">{{ $s['name'] }}</h2>
                        <p class="text-char-800/60 leading-relaxed">{{ $s['desc'] }}</p>
                    </div>
                    <div>
                        <h3 class="text-xs uppercase tracking-[0.15em] text-char-800/40 mb-4">Scope includes</h3>
                        <ul class="space-y-3">
                            @foreach($s['includes'] as $item)
                                <li class="flex items-center gap-3 text-sm text-char-800/70">
                                    <span class="w-1.5 h-1.5 bg-terra-400 rounded-full flex-shrink-0"></span>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-char-950 py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="font-serif text-3xl text-white mb-4">How we work</h2>
            <p class="text-warm-200/50 mb-12 max-w-md mx-auto">Every engagement follows a clear process — from first conversation to handover.</p>
            <div class="grid sm:grid-cols-4 gap-8">
                @foreach(['Listen' => 'Understand your brief, budget, and ambitions', 'Design' => 'Develop options, refine, and resolve', 'Document' => 'Produce everything needed to build', 'Deliver' => 'Manage construction and handover'] as $step => $desc)
                    <div>
                        <div class="w-10 h-10 border border-terra-400/40 rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="text-sm text-terra-400 font-mono">{{ $loop->iteration }}</span>
                        </div>
                        <h3 class="text-sm font-medium text-white mb-1">{{ $step }}</h3>
                        <p class="text-xs text-warm-200/40 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <h2 class="font-serif text-3xl text-char-900 mb-4">Ready to start?</h2>
        <p class="text-char-800/50 mb-8">We begin every project with a free 30-minute conversation. No obligation — just a chance to see if we're the right fit.</p>
        <a href="{{ route('contact') }}" class="inline-block px-8 py-3.5 bg-char-900 text-warm-100 text-sm tracking-wide hover:bg-terra-600 transition">Book a Conversation</a>
    </section>
@endsection
