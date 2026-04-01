@extends('layouts.app')

@section('title', 'Aashura - The Sacrifice That Changed History')

@section('content')

    {{-- ============================================ --}}
    {{-- HERO SECTION --}}
    {{-- ============================================ --}}
    <section class="relative min-h-screen flex items-center pt-20 overflow-hidden">
        {{-- Floating decorative elements (Acctual-style scattered objects) --}}
        <div class="absolute top-32 left-8 w-16 h-16 bg-[#004370]/10 rounded-2xl rotate-12 hidden lg:block"></div>
        <div class="absolute top-48 right-12 w-12 h-12 bg-amber-100 rounded-full hidden lg:block"></div>
        <div class="absolute bottom-40 left-16 w-10 h-10 bg-emerald-100 rounded-xl -rotate-12 hidden lg:block"></div>
        <div class="absolute top-64 right-32 w-8 h-8 bg-[#004370]/5 rounded-lg rotate-45 hidden lg:block"></div>
        <div class="absolute bottom-32 right-20 w-14 h-14 bg-rose-50 rounded-2xl rotate-6 hidden lg:block"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 w-full">
            <div class="max-w-4xl mx-auto text-center">
                {{-- Small badge --}}
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm border border-gray-100 mb-8">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                    <span class="text-xs font-medium text-[#666]">10th Muharram &middot; 61 AH / 680 CE</span>
                </div>

                <h1 class="text-5xl sm:text-6xl lg:text-8xl font-black tracking-tight leading-[0.95] mb-8">
                    The sacrifice<br>
                    <span class="text-[#004370]">that changed</span><br>
                    history
                </h1>

                <p class="text-lg lg:text-xl text-[#666] max-w-2xl mx-auto mb-10 leading-relaxed">
                    Discover the story of Imam Hussain (AS), the grandson of Prophet Muhammad (PBUH), and his stand for truth and justice on the plains of Karbala.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="#about" class="inline-flex items-center px-8 py-4 bg-[#004370] text-white font-semibold rounded-full hover:bg-[#003359] transition-all hover:shadow-lg hover:shadow-[#004370]/25">
                        Explore the Story
                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <a href="#timeline" class="inline-flex items-center px-8 py-4 bg-white text-[#000000e6] font-semibold rounded-full border border-gray-200 hover:border-gray-300 hover:shadow-sm transition-all">
                        View Timeline
                    </a>
                </div>

                {{-- Trust bar --}}
                <div class="mt-16 pt-8 border-t border-gray-200/60">
                    <p class="text-xs font-medium text-[#666] mb-4">Remembered across centuries by millions worldwide</p>
                    <div class="flex flex-wrap items-center justify-center gap-6 lg:gap-10 text-sm text-[#666]">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#004370]" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zm0 14.5a6.5 6.5 0 110-13 6.5 6.5 0 010 13z"/></svg>
                            1400+ years of legacy
                        </span>
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#004370]" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zm0 14.5a6.5 6.5 0 110-13 6.5 6.5 0 010 13z"/></svg>
                            Commemorated in 100+ countries
                        </span>
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#004370]" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zm0 14.5a6.5 6.5 0 110-13 6.5 6.5 0 010 13z"/></svg>
                            A universal message of justice
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- ABOUT SECTION (like Acctual's "We help you..." section) --}}
    {{-- ============================================ --}}
    <section id="about" class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center mb-16 lg:mb-20">
                <h2 class="text-4xl lg:text-6xl font-black tracking-tight leading-tight mb-6">
                    We help you understand<br>
                    <span class="text-[#004370]">the truth of Karbala</span>
                </h2>
                <p class="text-lg text-[#666] leading-relaxed">
                    In 61 AH (680 CE), Imam Hussain (AS) refused to pledge allegiance to the tyrannical ruler Yazid ibn Muawiya, choosing to stand for justice even at the cost of his life and the lives of his family and companions.
                </p>
            </div>

            {{-- Card (Acctual-style invoice card) --}}
            <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                <div class="p-8 lg:p-12">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
                        <div>
                            <span class="text-xs font-semibold text-[#666] uppercase tracking-wider">From</span>
                            <div class="mt-3">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-10 h-10 bg-[#004370] rounded-full flex items-center justify-center">
                                        <span class="text-white text-xs font-bold">M</span>
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm">Medina al-Munawwarah</p>
                                        <p class="text-xs text-[#666]">City of the Prophet (PBUH)</p>
                                    </div>
                                </div>
                                <p class="text-sm text-[#666] mt-3">
                                    Imam Hussain (AS) departed from Medina, the city of his grandfather, refusing to accept oppression as the norm.
                                </p>
                            </div>
                        </div>

                        <div>
                            <span class="text-xs font-semibold text-[#666] uppercase tracking-wider">To</span>
                            <div class="mt-3">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-10 h-10 bg-rose-600 rounded-full flex items-center justify-center">
                                        <span class="text-white text-xs font-bold">K</span>
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm">Karbala, Iraq</p>
                                        <p class="text-xs text-[#666]">The Plains of Sacrifice</p>
                                    </div>
                                </div>
                                <p class="text-sm text-[#666] mt-3">
                                    The caravan was intercepted at Karbala, where the army of Yazid surrounded them, cutting off access to water.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 pt-8 border-t border-gray-100">
                        <span class="text-xs font-semibold text-[#666] uppercase tracking-wider">The Stand</span>
                        <div class="mt-4 bg-amber-50 rounded-2xl p-6 border border-amber-100 relative">
                            <p class="text-[#000000e6] font-medium italic leading-relaxed">
                                "If you do not believe in any religion and do not fear the Hereafter, then at least be free in this world."
                            </p>
                            <p class="text-sm text-[#666] mt-3 font-semibold">&mdash; Imam Hussain (AS)</p>
                            <div class="absolute -top-3 -right-3 bg-amber-400 text-white text-xs font-bold px-3 py-1 rounded-full rotate-6 shadow-sm">
                                61 AH
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-8 lg:px-12 py-6 border-t border-gray-100">
                    <p class="text-sm text-[#666] italic">
                        "I learnt from Hussain how to be wronged and yet be a winner." &mdash; Mahatma Gandhi
                    </p>
                </div>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- EVENTS SECTION (like Acctual's pricing cards) --}}
    {{-- ============================================ --}}
    <section id="events" class="py-24 lg:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-black tracking-tight mb-4">The Events of Karbala</h2>
                <p class="text-lg text-[#666]">A sequence of events that shook the conscience of humanity</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                {{-- Card 1 --}}
                <div class="bg-[#f7fafc] rounded-3xl p-8 lg:p-10 border border-gray-100 hover:shadow-lg transition-shadow">
                    <div class="text-xs font-bold text-[#004370] uppercase tracking-wider mb-4">1st - 9th Muharram</div>
                    <h3 class="text-2xl font-bold mb-2">The Siege</h3>
                    <p class="text-[#666] text-sm leading-relaxed mb-6">
                        The army of Yazid surrounded Imam Hussain's camp and cut off all access to the Euphrates river. For three days, men, women, and children endured thirst under the scorching desert sun.
                    </p>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-start gap-3 text-sm text-[#666]">
                            <span class="mt-1 w-1.5 h-1.5 bg-[#004370] rounded-full shrink-0"></span>
                            Arrival at Karbala on 2nd Muharram
                        </li>
                        <li class="flex items-start gap-3 text-sm text-[#666]">
                            <span class="mt-1 w-1.5 h-1.5 bg-[#004370] rounded-full shrink-0"></span>
                            Water access blocked on 7th Muharram
                        </li>
                        <li class="flex items-start gap-3 text-sm text-[#666]">
                            <span class="mt-1 w-1.5 h-1.5 bg-[#004370] rounded-full shrink-0"></span>
                            Negotiations and ultimatums from the enemy
                        </li>
                        <li class="flex items-start gap-3 text-sm text-[#666]">
                            <span class="mt-1 w-1.5 h-1.5 bg-[#004370] rounded-full shrink-0"></span>
                            Imam offered companions freedom to leave
                        </li>
                    </ul>
                    <a href="{{ route('events.siege') }}" class="inline-flex items-center px-6 py-3 bg-[#004370] text-white text-sm font-semibold rounded-full hover:bg-[#003359] transition-all hover:shadow-lg hover:shadow-[#004370]/25">
                        View Details
                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                {{-- Card 2 --}}
                <div class="bg-[#004370] rounded-3xl p-8 lg:p-10 text-white hover:shadow-lg hover:shadow-[#004370]/20 transition-shadow">
                    <div class="text-xs font-bold text-amber-300 uppercase tracking-wider mb-4">10th Muharram</div>
                    <h3 class="text-2xl font-bold mb-2">The Day of Ashura</h3>
                    <p class="text-blue-100 text-sm leading-relaxed mb-6">
                        On this day, Imam Hussain (AS), his family, and 72 loyal companions faced an army of thousands. One by one, they fought valiantly and were martyred.
                    </p>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-start gap-3 text-sm text-blue-100">
                            <span class="mt-1 w-1.5 h-1.5 bg-amber-300 rounded-full shrink-0"></span>
                            72 companions stood against thousands
                        </li>
                        <li class="flex items-start gap-3 text-sm text-blue-100">
                            <span class="mt-1 w-1.5 h-1.5 bg-amber-300 rounded-full shrink-0"></span>
                            Abbas (AS) martyred at the river
                        </li>
                        <li class="flex items-start gap-3 text-sm text-blue-100">
                            <span class="mt-1 w-1.5 h-1.5 bg-amber-300 rounded-full shrink-0"></span>
                            Ali Asghar (AS), the youngest martyr (6 months)
                        </li>
                        <li class="flex items-start gap-3 text-sm text-blue-100">
                            <span class="mt-1 w-1.5 h-1.5 bg-amber-300 rounded-full shrink-0"></span>
                            Imam Hussain (AS) &mdash; the final sacrifice
                        </li>
                    </ul>
                    <a href="{{ route('events.ashura') }}" class="inline-flex items-center px-6 py-3 bg-white text-[#004370] text-sm font-semibold rounded-full hover:bg-gray-100 transition-all hover:shadow-lg">
                        View Details
                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- QUOTE BANNER (like Acctual's currencies banner) --}}
    {{-- ============================================ --}}
    <section class="py-16 lg:py-20 border-y border-gray-200">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <h2 class="text-3xl lg:text-5xl font-black tracking-tight mb-6 leading-tight">
                Truth, Justice, Sacrifice, Dignity&hellip;<br>
                <span class="text-[#004370]">a message for all of humanity.</span>
            </h2>
            <div class="flex flex-wrap items-center justify-center gap-3 lg:gap-4 mt-8">
                <span class="px-4 py-2 bg-white rounded-full text-sm font-medium border border-gray-200 text-[#666]">Scholars across faiths acknowledge Karbala</span>
                <span class="px-4 py-2 bg-white rounded-full text-sm font-medium border border-gray-200 text-[#666]">A stand against tyranny</span>
                <span class="px-4 py-2 bg-white rounded-full text-sm font-medium border border-gray-200 text-[#666]">Universal values of justice</span>
                <span class="px-4 py-2 bg-white rounded-full text-sm font-medium border border-gray-200 text-[#666]">Remembered for 1400+ years</span>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- KEY FIGURES SECTION (Acctual-style map/card section) --}}
    {{-- ============================================ --}}
    <section id="figures" class="py-24 lg:py-32 bg-[#0a1628] text-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-black tracking-tight mb-4">Heroes of Karbala</h2>
                <p class="text-lg text-gray-400">The noble souls who gave everything for truth</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                {{-- Figure 1 --}}
                <div class="group bg-white/5 backdrop-blur-sm rounded-3xl p-8 border border-white/10 hover:bg-white/10 transition-all hover:-translate-y-1">
                    <div class="w-14 h-14 bg-[#004370] rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Imam Hussain (AS)</h3>
                    <p class="text-sm text-gray-300 mb-1">Grandson of Prophet Muhammad (PBUH)</p>
                    <p class="text-sm text-gray-400 leading-relaxed mt-4">
                        The leader of the caravan, Imam Hussain (AS) chose martyrdom over submission to tyranny. His sacrifice preserved the true teachings of Islam and became a beacon of hope for the oppressed throughout history.
                    </p>
                </div>

                {{-- Figure 2 --}}
                <div class="group bg-white/5 backdrop-blur-sm rounded-3xl p-8 border border-white/10 hover:bg-white/10 transition-all hover:-translate-y-1">
                    <div class="w-14 h-14 bg-emerald-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Hazrat Abbas (AS)</h3>
                    <p class="text-sm text-gray-300 mb-1">Standard-bearer & Brother of Imam Hussain</p>
                    <p class="text-sm text-gray-400 leading-relaxed mt-4">
                        Known for his unmatched loyalty and bravery, Abbas (AS) was martyred while trying to bring water from the Euphrates for the thirsty children. His devotion remains legendary.
                    </p>
                </div>

                {{-- Figure 3 --}}
                <div class="group bg-white/5 backdrop-blur-sm rounded-3xl p-8 border border-white/10 hover:bg-white/10 transition-all hover:-translate-y-1">
                    <div class="w-14 h-14 bg-rose-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Sayyida Zainab (SA)</h3>
                    <p class="text-sm text-gray-300 mb-1">Sister of Imam Hussain (AS)</p>
                    <p class="text-sm text-gray-400 leading-relaxed mt-4">
                        After the massacre, Zainab (SA) carried the message of Karbala to the world. Her powerful sermons in the courts of Kufa and Damascus exposed the tyranny of Yazid and preserved the truth.
                    </p>
                </div>

                {{-- Figure 4 --}}
                <div class="group bg-white/5 backdrop-blur-sm rounded-3xl p-8 border border-white/10 hover:bg-white/10 transition-all hover:-translate-y-1">
                    <div class="w-14 h-14 bg-amber-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707"/></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Ali Akbar (AS)</h3>
                    <p class="text-sm text-gray-300 mb-1">Son of Imam Hussain (AS)</p>
                    <p class="text-sm text-gray-400 leading-relaxed mt-4">
                        A young man who resembled the Prophet (PBUH) in appearance and character. Ali Akbar (AS) was the first of Imam Hussain's family to be martyred on the day of Ashura.
                    </p>
                </div>

                {{-- Figure 5 --}}
                <div class="group bg-white/5 backdrop-blur-sm rounded-3xl p-8 border border-white/10 hover:bg-white/10 transition-all hover:-translate-y-1">
                    <div class="w-14 h-14 bg-violet-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Imam Sajjad (AS)</h3>
                    <p class="text-sm text-gray-300 mb-1">Son of Imam Hussain (AS) &mdash; the Survivor</p>
                    <p class="text-sm text-gray-400 leading-relaxed mt-4">
                        Too ill to fight, Imam Sajjad (AS) survived Karbala and later delivered powerful sermons that awakened the conscience of the Muslim world about the truth of what happened.
                    </p>
                </div>

                {{-- Figure 6 --}}
                <div class="group bg-white/5 backdrop-blur-sm rounded-3xl p-8 border border-white/10 hover:bg-white/10 transition-all hover:-translate-y-1">
                    <div class="w-14 h-14 bg-cyan-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">The 72 Companions</h3>
                    <p class="text-sm text-gray-300 mb-1">Faithful followers of Imam Hussain (AS)</p>
                    <p class="text-sm text-gray-400 leading-relaxed mt-4">
                        A small band of devoted companions from diverse backgrounds who chose to stand with truth. They were given the choice to leave but chose martyrdom alongside their Imam.
                    </p>
                </div>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- LESSONS SECTION (like Acctual's "most flexible invoice" section) --}}
    {{-- ============================================ --}}
    <section id="lessons" class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-black tracking-tight mb-4">
                    What makes Karbala<br>a timeless lesson?
                </h2>
                <p class="text-lg text-[#666]">Universal values that transcend time, culture, and creed</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-[#004370]/10 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <svg class="w-8 h-8 text-[#004370]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Stand for Justice</h3>
                    <p class="text-sm text-[#666] leading-relaxed">
                        Imam Hussain showed that silence in the face of oppression is complicity. One must stand for what is right, regardless of the cost.
                    </p>
                </div>

                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-rose-50 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <svg class="w-8 h-8 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Sacrifice for Truth</h3>
                    <p class="text-sm text-[#666] leading-relaxed">
                        True devotion means being willing to give everything &mdash; comfort, family, and life itself &mdash; for principles greater than oneself.
                    </p>
                </div>

                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-amber-50 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"/></svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Preserve Dignity</h3>
                    <p class="text-sm text-[#666] leading-relaxed">
                        A dignified death is better than a life of humiliation. Hussain (AS) showed that honour cannot be taken, only surrendered.
                    </p>
                </div>

                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Unite Humanity</h3>
                    <p class="text-sm text-[#666] leading-relaxed">
                        Karbala's message crosses all boundaries. People of every faith and background have drawn inspiration from Hussain's stand.
                    </p>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="#timeline" class="inline-flex items-center px-8 py-4 bg-[#004370] text-white font-semibold rounded-full hover:bg-[#003359] transition-all hover:shadow-lg hover:shadow-[#004370]/25">
                    Explore the Timeline
                </a>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- TIMELINE SECTION (Acctual-style map section, dark bg) --}}
    {{-- ============================================ --}}
    <section id="timeline" class="py-24 lg:py-32 bg-[#0a1628] text-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-black tracking-tight mb-4">Timeline of Karbala</h2>
                <p class="text-lg text-gray-400">The journey from Medina to eternity</p>
            </div>

            <div class="max-w-3xl mx-auto relative">
                {{-- Vertical line --}}
                <div class="absolute left-6 lg:left-1/2 top-0 bottom-0 w-px bg-white/10 lg:-translate-x-px"></div>

                {{-- Timeline items --}}
                @php
                    $timeline = [
                        ['date' => 'Rajab 60 AH', 'title' => 'Refusal of Allegiance', 'desc' => 'Imam Hussain (AS) refuses to pledge allegiance to Yazid in Medina, declaring that someone like him cannot give allegiance to someone like Yazid.'],
                        ['date' => 'Shaban 60 AH', 'title' => 'Departure from Medina', 'desc' => 'Imam Hussain (AS) leaves Medina with his family and heads towards Mecca, seeking refuge near the Holy Ka\'bah.'],
                        ['date' => 'Dhul Hijjah 60 AH', 'title' => 'Departure from Mecca', 'desc' => 'Learning of an assassination plot, Imam Hussain (AS) leaves Mecca before Hajj to protect the sanctity of the Holy City.'],
                        ['date' => '2nd Muharram 61 AH', 'title' => 'Arrival at Karbala', 'desc' => 'The caravan is intercepted and forced to stop at the plains of Karbala by the forces of the governor Ubaydullah ibn Ziyad.'],
                        ['date' => '7th Muharram 61 AH', 'title' => 'Water Blockade', 'desc' => 'Access to the Euphrates river is blocked. The camp of 72 men, along with women and children, is denied water in the scorching heat.'],
                        ['date' => '9th Muharram 61 AH', 'title' => 'Night of Resolve', 'desc' => 'Imam Hussain (AS) addresses his companions, giving them permission to leave under cover of darkness. Not a single person leaves.'],
                        ['date' => '10th Muharram 61 AH', 'title' => 'The Day of Ashura', 'desc' => 'The battle begins at dawn. One by one, the companions and family members are martyred. Imam Hussain (AS) is the last to fall, giving the ultimate sacrifice.'],
                        ['date' => '11th Muharram 61 AH', 'title' => 'Aftermath & Legacy', 'desc' => 'The surviving family members, led by Sayyida Zainab (SA) and Imam Sajjad (AS), are taken captive. Their journey spreads the truth of Karbala to the world.'],
                    ];
                @endphp

                @foreach ($timeline as $index => $item)
                    <div class="relative flex items-start mb-12 last:mb-0 {{ $index % 2 === 0 ? 'lg:flex-row' : 'lg:flex-row-reverse' }}">
                        {{-- Dot --}}
                        <div class="absolute left-6 lg:left-1/2 w-3 h-3 bg-[#004370] rounded-full border-2 border-[#0a1628] -translate-x-1.5 lg:-translate-x-1.5 mt-2 z-10"></div>

                        {{-- Content --}}
                        <div class="ml-16 lg:ml-0 lg:w-[calc(50%-2rem)] {{ $index % 2 === 0 ? 'lg:pr-8 lg:text-right' : 'lg:pl-8 lg:text-left' }}">
                            <span class="inline-block text-xs font-bold text-amber-400 uppercase tracking-wider mb-2">{{ $item['date'] }}</span>
                            <h3 class="text-lg font-bold mb-2">{{ $item['title'] }}</h3>
                            <p class="text-sm text-gray-400 leading-relaxed">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- LETTER / CTA SECTION (like Acctual's handwritten letter) --}}
    {{-- ============================================ --}}
    <section class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 p-8 lg:p-12 relative">
                    <p class="text-[#666] text-sm italic leading-relaxed mb-6">Dear reader,</p>

                    <div class="space-y-4 text-sm text-[#666] leading-relaxed">
                        <p>
                            The story of Karbala is not just a chapter in history. It is a living testament to the power of standing up for what is right, even when the odds are overwhelmingly against you.
                        </p>
                        <p>
                            Imam Hussain (AS) did not fight for power or territory. He stood for principles that transcend time &mdash; truth, justice, dignity, and compassion. His sacrifice was not in vain; it awakened the conscience of humanity.
                        </p>
                        <p>
                            Whether you are Muslim or not, the message of Karbala speaks to every human heart. It asks us: <strong class="text-[#000000e6]">when injustice surrounds you, will you stand or will you look away?</strong>
                        </p>
                        <p class="font-medium text-[#000000e6]">
                            No wonder staying in the pursuit of truth is so hard.<br>
                            That is why Hussain's stand is the true language of courage.
                        </p>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <p class="font-[Playfair_Display] text-xl italic text-[#004370]">In remembrance,</p>
                        <p class="text-sm text-[#666] mt-1">The Aashura Project</p>
                    </div>

                    {{-- Decorative stamp --}}
                    <div class="absolute -bottom-4 -right-4 lg:-bottom-6 lg:-right-6 bg-[#004370] text-white text-xs font-bold px-4 py-3 rounded-2xl rotate-6 shadow-lg">
                        <span class="block text-center">every day</span>
                        <span class="block text-center text-amber-300">is Ashura</span>
                    </div>
                </div>
            </div>

            <div class="text-center mt-16">
                <p class="text-lg font-medium text-[#000000e6] mb-2">
                    When you learn the truth about Karbala,
                </p>
                <p class="text-lg text-[#666] mb-8">
                    you carry its message forward.
                </p>
                <a href="#about" class="inline-flex items-center px-8 py-4 bg-[#004370] text-white font-semibold rounded-full hover:bg-[#003359] transition-all hover:shadow-lg hover:shadow-[#004370]/25">
                    Read Again
                </a>
            </div>
        </div>
    </section>

@endsection
