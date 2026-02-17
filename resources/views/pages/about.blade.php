@extends('layouts.app')
@section('title', 'About')
@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="grid lg:grid-cols-2 gap-20">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-terra-500 mb-3">About</p>
                <h1 class="font-serif text-4xl md:text-5xl text-char-900 leading-tight mb-8">A practice built<br>on listening</h1>
                <div class="space-y-5 text-char-800/60 leading-relaxed">
                    <p>FORM Studio was founded in 2012 by Liam Chen after a decade of practice at some of Melbourne's leading architecture firms. The studio began with residential work — small renovations and extensions — and grew into a multi-disciplinary practice spanning architecture, interior design, and brand environments.</p>
                    <p>Today we're a team of 18 architects, designers, and project managers working from our Flinders Lane studio. We remain intentionally mid-sized: large enough to manage complex projects, small enough that every client works directly with a principal.</p>
                    <p>Our work is grounded in three principles: that buildings should respond to their context, that materials matter more than trends, and that the best design emerges from genuine collaboration between designer and client.</p>
                </div>
            </div>
            <div class="aspect-[4/5] bg-warm-100 rounded-sm flex items-center justify-center border border-warm-200 lg:mt-12">
                <div class="text-center">
                    <svg class="w-20 h-20 text-warm-200 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="0.5" viewBox="0 0 24 24"><path d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                    <p class="text-xs text-warm-200/50 uppercase tracking-wider">Team photo</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-char-950 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs uppercase tracking-[0.2em] text-terra-400 mb-8">Leadership</p>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($team as $t)
                    <div>
                        <div class="w-full aspect-[3/4] bg-char-800 rounded-sm flex items-center justify-center mb-4">
                            <span class="font-serif text-3xl text-warm-200/20">{{ $t['initials'] }}</span>
                        </div>
                        <h3 class="font-serif text-lg text-white">{{ $t['name'] }}</h3>
                        <p class="text-sm text-warm-200/40">{{ $t['role'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <p class="text-xs uppercase tracking-[0.2em] text-terra-500 mb-8">Recognition</p>
        <div class="space-y-0">
            @foreach($awards as $a)
                <div class="flex gap-8 py-5 border-b border-warm-200">
                    <span class="font-serif text-2xl text-terra-400/50 w-20 flex-shrink-0">{{ $a['year'] }}</span>
                    <div>
                        <p class="text-char-800">{{ $a['name'] }}</p>
                        <p class="text-sm text-char-800/40">{{ $a['project'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
