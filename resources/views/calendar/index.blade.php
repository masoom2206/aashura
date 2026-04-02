@extends('layouts.app')

@section('title', $currentMonth['name'] . ' ' . $selectedYear . ' AH — Hijri Calendar | Aashura')

@section('content')

    {{-- ============================================ --}}
    {{-- HERO --}}
    {{-- ============================================ --}}
    <section class="pt-32 pb-10 lg:pt-40 lg:pb-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm border border-gray-100 mb-6">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                        <span class="text-xs font-bold text-[#666] uppercase tracking-wider">Hijri & Gregorian Calendar</span>
                    </div>

                    <h1 class="text-4xl lg:text-6xl font-black tracking-tight leading-[0.95] mb-4">
                        Islamic<br><span class="text-[#004370]">Calendar</span>
                    </h1>

                    <p class="text-lg text-[#666] leading-relaxed">
                        Explore the Hijri calendar with corresponding Gregorian dates. Switch between months and years to find Islamic events — births, martyrdoms, festivals, and historic moments.
                    </p>
                </div>

                {{-- Year Switcher --}}
                <div class="shrink-0">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 lg:p-5">
                        <p class="text-xs font-semibold text-[#666] uppercase tracking-wider mb-3">Hijri Year</p>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('calendar', ['year' => $selectedYear - 1, 'month' => $selectedMonth]) }}"
                               class="w-9 h-9 rounded-lg bg-[#f7fafc] border border-gray-200 flex items-center justify-center hover:bg-gray-100 transition-colors">
                                <svg class="w-4 h-4 text-[#666]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </a>
                            <div class="relative">
                                <select id="year-select"
                                        onchange="window.location.href='{{ route('calendar') }}?year=' + this.value + '&month={{ $selectedMonth }}'"
                                        class="appearance-none bg-[#004370] text-white font-black text-xl px-4 py-2 pr-8 rounded-xl cursor-pointer hover:bg-[#003359] transition-colors text-center">
                                    @for ($y = $selectedYear - 10; $y <= $selectedYear + 10; $y++)
                                        <option value="{{ $y }}" {{ $y === $selectedYear ? 'selected' : '' }}>{{ $y }} AH</option>
                                    @endfor
                                </select>
                                <svg class="absolute right-2 top-1/2 -translate-y-1/2 w-4 h-4 text-white/60 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                            <a href="{{ route('calendar', ['year' => $selectedYear + 1, 'month' => $selectedMonth]) }}"
                               class="w-9 h-9 rounded-lg bg-[#f7fafc] border border-gray-200 flex items-center justify-center hover:bg-gray-100 transition-colors">
                                <svg class="w-4 h-4 text-[#666]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                        @if ($selectedYear !== $currentHijriYear)
                            <a href="{{ route('calendar', ['year' => $currentHijriYear, 'month' => $selectedMonth]) }}"
                               class="block text-center text-xs text-[#004370] font-medium mt-2 hover:underline">
                                Go to current year ({{ $currentHijriYear }} AH)
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- MONTH SELECTOR --}}
    {{-- ============================================ --}}
    <section class="pb-6">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-wrap gap-2">
                @foreach ($hijriMonths as $num => $month)
                    <a href="{{ route('calendar', ['year' => $selectedYear, 'month' => $num]) }}"
                       class="px-4 py-2.5 rounded-full text-sm font-medium transition-all
                              {{ $num === $selectedMonth
                                  ? 'bg-[#004370] text-white shadow-lg shadow-[#004370]/25'
                                  : 'bg-white text-[#666] border border-gray-200 hover:border-[#004370] hover:text-[#004370]' }}">
                        {{ $month['name'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- MONTH HEADER --}}
    {{-- ============================================ --}}
    <section class="pb-6">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-5 lg:p-6 border border-gray-100 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex items-center gap-4">
                    {{-- Prev month --}}
                    @php
                        $prevYear = $selectedMonth === 1 ? $selectedYear - 1 : $selectedYear;
                        $prevMonth = $selectedMonth === 1 ? 12 : $selectedMonth - 1;
                        $nextYear = $selectedMonth === 12 ? $selectedYear + 1 : $selectedYear;
                        $nextMonth = $selectedMonth === 12 ? 1 : $selectedMonth + 1;
                    @endphp

                    <a href="{{ route('calendar', ['year' => $prevYear, 'month' => $prevMonth]) }}" class="w-10 h-10 rounded-xl bg-[#f7fafc] border border-gray-200 flex items-center justify-center hover:bg-gray-100 transition-colors">
                        <svg class="w-5 h-5 text-[#666]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>

                    <div>
                        <h2 class="text-2xl lg:text-3xl font-black tracking-tight">
                            {{ $currentMonth['name'] }}
                            <span class="text-[#004370]">{{ $selectedYear }} AH</span>
                        </h2>
                        <p class="text-sm text-[#666]">
                            {{ $gregStart['full'] }} — {{ $gregEnd['full'] }}
                            &middot; {{ $daysInMonth }} days
                        </p>
                    </div>

                    <a href="{{ route('calendar', ['year' => $nextYear, 'month' => $nextMonth]) }}" class="w-10 h-10 rounded-xl bg-[#f7fafc] border border-gray-200 flex items-center justify-center hover:bg-gray-100 transition-colors">
                        <svg class="w-5 h-5 text-[#666]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                {{-- Legend --}}
                <div class="flex flex-wrap items-center gap-3 lg:gap-4">
                    <span class="flex items-center gap-1.5 text-xs font-medium text-[#666]">
                        <span class="w-3 h-3 rounded-full bg-emerald-500"></span> Birth
                    </span>
                    <span class="flex items-center gap-1.5 text-xs font-medium text-[#666]">
                        <span class="w-3 h-3 rounded-full bg-gray-800"></span> Death
                    </span>
                    <span class="flex items-center gap-1.5 text-xs font-medium text-[#666]">
                        <span class="w-3 h-3 rounded-full bg-amber-500"></span> Festival
                    </span>
                    <span class="flex items-center gap-1.5 text-xs font-medium text-[#666]">
                        <span class="w-3 h-3 rounded-full bg-[#004370]"></span> Event
                    </span>
                    <span class="flex items-center gap-1.5 text-xs font-medium text-[#666]">
                        <span class="w-3 h-3 rounded-full bg-red-600"></span> Battle
                    </span>
                </div>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- CALENDAR GRID --}}
    {{-- ============================================ --}}
    <section class="pb-24 lg:pb-32">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($days as $day => $data)
                    @php
                        $event    = $data['event'];
                        $greg     = $data['gregorian'];
                        $hasEvent = $event !== null;
                        $type     = $hasEvent ? $event['type'] : null;

                        $typeColors = [
                            'birth'    => ['bg' => 'bg-emerald-50 border-emerald-200', 'badge' => 'bg-emerald-500 text-white', 'label' => 'Birth'],
                            'death'    => ['bg' => 'bg-gray-50 border-gray-300', 'badge' => 'bg-gray-800 text-white', 'label' => 'Martyrdom / Death'],
                            'festival' => ['bg' => 'bg-amber-50 border-amber-200', 'badge' => 'bg-amber-500 text-white', 'label' => 'Festival'],
                            'event'    => ['bg' => 'bg-blue-50 border-[#004370]/30', 'badge' => 'bg-[#004370] text-white', 'label' => 'Historic Event'],
                            'battle'   => ['bg' => 'bg-red-50 border-red-200', 'badge' => 'bg-red-600 text-white', 'label' => 'Battle'],
                        ];

                        $colors = $hasEvent ? $typeColors[$type] : null;
                    @endphp

                    @if ($hasEvent)
                        {{-- Day WITH event --}}
                        <div class="{{ $colors['bg'] }} rounded-2xl border p-5 hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    {{-- Hijri date box --}}
                                    <div class="w-14 h-14 bg-white rounded-xl border border-gray-200 flex flex-col items-center justify-center shadow-sm">
                                        <span class="text-lg font-black leading-none text-[#000000e6]">{{ $day }}</span>
                                        <span class="text-[8px] font-semibold text-[#004370] uppercase leading-none mt-0.5">{{ Str::limit($currentMonth['name'], 3, '') }}</span>
                                    </div>
                                    <div>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 {{ $colors['badge'] }} rounded-full text-[10px] font-bold uppercase tracking-wider">
                                            <span class="w-1.5 h-1.5 bg-white/50 rounded-full"></span>
                                            {{ $colors['label'] }}
                                        </span>
                                        {{-- Gregorian date --}}
                                        <p class="text-[11px] text-[#666] mt-1 font-medium">
                                            <span class="text-gray-400">&#x2794;</span>
                                            {{ $greg['full'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="font-bold text-[#000000e6] leading-snug mb-2">{{ $event['title'] }}</h3>
                            <p class="text-xs text-[#666] leading-relaxed">{{ $event['desc'] }}</p>
                        </div>
                    @else
                        {{-- Day WITHOUT event --}}
                        <div class="bg-white rounded-2xl border border-gray-100 p-5 opacity-60 hover:opacity-80 transition-opacity">
                            <div class="flex items-center gap-3">
                                <div class="w-14 h-14 bg-[#f7fafc] rounded-xl border border-gray-100 flex flex-col items-center justify-center">
                                    <span class="text-lg font-black leading-none text-[#000000e6]">{{ $day }}</span>
                                    <span class="text-[8px] font-semibold text-[#666] uppercase leading-none mt-0.5">{{ Str::limit($currentMonth['name'], 3, '') }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-400">
                                        {{ $day }}{{ $day === 1 ? 'st' : ($day === 2 ? 'nd' : ($day === 3 ? 'rd' : 'th')) }}
                                        {{ $currentMonth['name'] }}, {{ $selectedYear }} AH
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        <span class="text-gray-300">&#x2794;</span>
                                        {{ $greg['full'] }}
                                    </p>
                                    <p class="text-[11px] text-gray-300 mt-0.5">No recorded event</p>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Month summary --}}
            @php
                $eventCount = collect($days)->filter(fn($d) => $d['event'] !== null)->count();
                $births     = collect($days)->filter(fn($d) => $d['event'] && $d['event']['type'] === 'birth')->count();
                $deaths     = collect($days)->filter(fn($d) => $d['event'] && $d['event']['type'] === 'death')->count();
                $festivals  = collect($days)->filter(fn($d) => $d['event'] && $d['event']['type'] === 'festival')->count();
                $histEvents = collect($days)->filter(fn($d) => $d['event'] && $d['event']['type'] === 'event')->count();
            @endphp

            <div class="mt-12 bg-white rounded-2xl p-6 lg:p-8 border border-gray-100 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <h3 class="font-bold text-lg">{{ $currentMonth['name'] }} {{ $selectedYear }} AH &mdash; Summary</h3>
                    <p class="text-sm text-[#666]">
                        Gregorian: {{ $gregStart['month_name'] }} {{ $gregStart['year'] }}
                        @if ($gregStart['month'] !== $gregEnd['month'] || $gregStart['year'] !== $gregEnd['year'])
                            — {{ $gregEnd['month_name'] }} {{ $gregEnd['year'] }}
                        @endif
                    </p>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                    <div class="text-center p-3 bg-[#f7fafc] rounded-xl">
                        <div class="text-2xl font-black text-[#004370]">{{ $eventCount }}</div>
                        <p class="text-xs text-[#666] mt-1">Total Events</p>
                    </div>
                    <div class="text-center p-3 bg-emerald-50 rounded-xl">
                        <div class="text-2xl font-black text-emerald-600">{{ $births }}</div>
                        <p class="text-xs text-[#666] mt-1">Births</p>
                    </div>
                    <div class="text-center p-3 bg-gray-50 rounded-xl">
                        <div class="text-2xl font-black text-gray-800">{{ $deaths }}</div>
                        <p class="text-xs text-[#666] mt-1">Deaths</p>
                    </div>
                    <div class="text-center p-3 bg-amber-50 rounded-xl">
                        <div class="text-2xl font-black text-amber-600">{{ $festivals }}</div>
                        <p class="text-xs text-[#666] mt-1">Festivals</p>
                    </div>
                    <div class="text-center p-3 bg-blue-50 rounded-xl">
                        <div class="text-2xl font-black text-[#004370]">{{ $histEvents }}</div>
                        <p class="text-xs text-[#666] mt-1">Historic Events</p>
                    </div>
                </div>
            </div>

            {{-- Navigation to next/prev month --}}
            <div class="mt-8 flex items-center justify-between">
                <a href="{{ route('calendar', ['year' => $prevYear, 'month' => $prevMonth]) }}" class="inline-flex items-center px-6 py-3 bg-white text-[#000000e6] text-sm font-semibold rounded-full border border-gray-200 hover:border-gray-300 hover:shadow-sm transition-all">
                    <svg class="mr-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    {{ $hijriMonths[$prevMonth]['name'] }} {{ $prevYear }}
                </a>

                <a href="{{ route('calendar', ['year' => $nextYear, 'month' => $nextMonth]) }}" class="inline-flex items-center px-6 py-3 bg-[#004370] text-white text-sm font-semibold rounded-full hover:bg-[#003359] transition-all hover:shadow-lg hover:shadow-[#004370]/25">
                    {{ $hijriMonths[$nextMonth]['name'] }} {{ $nextYear }}
                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

@endsection
