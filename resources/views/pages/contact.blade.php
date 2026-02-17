@extends('layouts.app')
@section('title', 'Contact')
@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="grid lg:grid-cols-2 gap-20">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-terra-500 mb-3">Contact</p>
                <h1 class="font-serif text-4xl text-char-900 mb-6">Let's start<br>a conversation</h1>
                <p class="text-char-800/60 leading-relaxed mb-10">Tell us about your project. We'll get back to you within one business day to arrange a time to talk.</p>
                <form class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div><label class="block text-xs uppercase tracking-wider text-char-800/40 mb-2">Name</label><input type="text" class="w-full px-0 py-3 bg-transparent border-b border-warm-200 focus:border-terra-500 outline-none transition text-sm"></div>
                        <div><label class="block text-xs uppercase tracking-wider text-char-800/40 mb-2">Email</label><input type="email" class="w-full px-0 py-3 bg-transparent border-b border-warm-200 focus:border-terra-500 outline-none transition text-sm"></div>
                    </div>
                    <div><label class="block text-xs uppercase tracking-wider text-char-800/40 mb-2">Phone</label><input type="tel" class="w-full px-0 py-3 bg-transparent border-b border-warm-200 focus:border-terra-500 outline-none transition text-sm"></div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-char-800/40 mb-2">Project Type</label>
                        <select class="w-full px-0 py-3 bg-transparent border-b border-warm-200 focus:border-terra-500 outline-none transition text-sm text-char-800/60">
                            <option>New Home</option><option>Renovation / Extension</option><option>Interior Design</option><option>Hospitality / Retail</option><option>Commercial / Workplace</option><option>Consulting</option><option>Other</option>
                        </select>
                    </div>
                    <div><label class="block text-xs uppercase tracking-wider text-char-800/40 mb-2">Tell us about your project</label><textarea rows="5" class="w-full px-0 py-3 bg-transparent border-b border-warm-200 focus:border-terra-500 outline-none transition text-sm resize-none"></textarea></div>
                    <button type="submit" class="px-8 py-3.5 bg-char-900 text-warm-100 text-sm tracking-wide hover:bg-terra-600 transition">Send Enquiry</button>
                </form>
            </div>
            <div class="space-y-10 lg:pt-16">
                <div>
                    <h3 class="text-xs uppercase tracking-[0.15em] text-terra-500 mb-3">Studio</h3>
                    <p class="text-sm text-char-800/70 leading-relaxed">Level 2, 180 Flinders Lane<br>Melbourne VIC 3000<br>Australia</p>
                </div>
                <div>
                    <h3 class="text-xs uppercase tracking-[0.15em] text-terra-500 mb-3">Hours</h3>
                    <dl class="space-y-1 text-sm text-char-800/60">
                        <div class="flex justify-between"><dt>Monday – Friday</dt><dd>9:00 – 17:30</dd></div>
                        <div class="flex justify-between"><dt>Saturday</dt><dd>By appointment</dd></div>
                        <div class="flex justify-between"><dt>Sunday</dt><dd>Closed</dd></div>
                    </dl>
                </div>
                <div>
                    <h3 class="text-xs uppercase tracking-[0.15em] text-terra-500 mb-3">Direct</h3>
                    <div class="space-y-1 text-sm text-char-800/70">
                        <p>hello@formstudio.com.au</p>
                        <p>+61 3 9000 4200</p>
                    </div>
                </div>
                <div class="bg-warm-100 rounded-sm p-6 border border-warm-200">
                    <p class="text-sm text-char-800/70 leading-relaxed">We begin every new relationship with a free, no-obligation 30-minute conversation — in person at the studio, or over video call. This is simply a chance to understand your project and see if we're the right fit.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
