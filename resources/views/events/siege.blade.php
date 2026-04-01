@extends('layouts.app')

@section('title', 'The Siege — 1st to 9th Muharram 61 AH | Aashura')

@section('content')

    {{-- ============================================ --}}
    {{-- HERO --}}
    {{-- ============================================ --}}
    <section class="pt-32 pb-16 lg:pt-40 lg:pb-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <a href="/#events" class="inline-flex items-center gap-2 text-sm text-[#666] hover:text-[#004370] transition-colors mb-8">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to Events
            </a>

            <div class="max-w-4xl">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm border border-gray-100 mb-6">
                    <span class="w-2 h-2 bg-[#004370] rounded-full"></span>
                    <span class="text-xs font-bold text-[#004370] uppercase tracking-wider">1st — 9th Muharram, 61 AH</span>
                </div>

                <h1 class="text-5xl lg:text-7xl font-black tracking-tight leading-[0.95] mb-6">
                    The Siege<br><span class="text-[#004370]">of Karbala</span>
                </h1>

                <p class="text-lg lg:text-xl text-[#666] leading-relaxed max-w-3xl">
                    Nine days of mounting tension, thirst, and unwavering resolve. The army of Yazid surrounded the small caravan of Imam Hussain (AS), cutting off water and issuing ultimatums — yet not a single companion abandoned him.
                </p>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- DAY-BY-DAY BREAKDOWN --}}
    {{-- ============================================ --}}
    <section class="py-20 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-5xl font-black tracking-tight mb-4">Day by Day</h2>
                <p class="text-lg text-[#666]">The unfolding of events from the 1st to the 9th of Muharram</p>
            </div>

            <div class="max-w-4xl mx-auto space-y-6">
                @php
                    $days = [
                        [
                            'day' => '1st Muharram',
                            'title' => 'New Year & New Threats',
                            'desc' => 'The Islamic new year begins. Imam Hussain (AS) and his caravan, having left Mecca to avoid bloodshed in the holy city, are en route towards Kufa after receiving letters of support from its citizens. However, the political situation has shifted — Yazid\'s governor, Ubaydullah ibn Ziyad, has taken control of Kufa and begun terrorising anyone loyal to Imam Hussain (AS).',
                        ],
                        [
                            'day' => '2nd Muharram',
                            'title' => 'Arrival at Karbala',
                            'desc' => 'The caravan of approximately 72 men (plus women and children) arrives at the plains of Karbala. Hurr ibn Yazid al-Riyahi, commanding a force of 1,000, intercepts the caravan and prevents them from continuing towards Kufa or turning back. The barren desert of Karbala, near the banks of the Euphrates, becomes their forced resting place.',
                        ],
                        [
                            'day' => '3rd Muharram',
                            'title' => 'Umar ibn Sa\'d Arrives',
                            'desc' => 'Umar ibn Sa\'d arrives with an army of 4,000 soldiers, appointed as the military commander against Imam Hussain (AS). Despite knowing Hussain\'s lineage as the grandson of the Prophet (PBUH), ibn Sa\'d chooses worldly ambition over conscience — he was promised the governorship of Ray (modern Tehran) for this mission.',
                        ],
                        [
                            'day' => '4th–6th Muharram',
                            'title' => 'Reinforcements & Growing Siege',
                            'desc' => 'The enemy army swells as more reinforcements arrive from Kufa and Basra. The total army eventually numbers between 20,000 and 30,000 soldiers. Negotiations take place — Imam Hussain (AS) offers three proposals: let him return to Medina, let him go to a frontier post, or take him directly to Yazid. All proposals are rejected by ibn Ziyad, who demands unconditional surrender.',
                        ],
                        [
                            'day' => '7th Muharram',
                            'title' => 'The Water Blockade',
                            'desc' => 'On direct orders from Ubaydullah ibn Ziyad, Umar ibn Sa\'d commands Amr ibn al-Hajjaj with 500 horsemen to block access to the Euphrates river. Men, women, children, and even infants are denied water. The temperature soars in the Iraqi desert as the camp begins to suffer from severe dehydration. This is considered one of the most inhumane acts in the entire episode.',
                        ],
                        [
                            'day' => '8th Muharram',
                            'title' => 'Hazrat Abbas Brings Water',
                            'desc' => 'Hazrat Abbas (AS), the half-brother and standard-bearer of Imam Hussain (AS), leads a daring raid to the Euphrates to fetch water for the camp. Despite the heavy blockade, Abbas and a small group of companions manage to break through and bring some water back — but it is barely enough. The children\'s cries of thirst echo through the camp.',
                        ],
                        [
                            'day' => '9th Muharram (Tasu\'a)',
                            'title' => 'The Night of Resolve',
                            'desc' => 'The enemy announces that battle will commence the next morning. Imam Hussain (AS) gathers his companions and delivers a powerful address. He extinguishes the lamps so that anyone who wishes to leave can do so without shame. When the lamps are relit, not a single person has left. Each companion reaffirms their loyalty, some saying: "If I were to be killed seventy times and burnt seventy times, I would still return to stand by you." The night is spent in prayer and preparation.',
                        ],
                    ];
                @endphp

                @foreach ($days as $item)
                    <div class="bg-[#f7fafc] rounded-2xl p-6 lg:p-8 border border-gray-100 hover:shadow-md transition-shadow">
                        <div class="flex flex-col sm:flex-row sm:items-start gap-4 lg:gap-6">
                            <div class="shrink-0">
                                <span class="inline-block text-xs font-bold text-[#004370] uppercase tracking-wider bg-[#004370]/10 px-3 py-1.5 rounded-lg">{{ $item['day'] }}</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">{{ $item['title'] }}</h3>
                                <p class="text-sm text-[#666] leading-relaxed">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- YAZID'S ARMY — COMMANDERS --}}
    {{-- ============================================ --}}
    <section class="py-20 lg:py-28 bg-[#0a1628] text-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-5xl font-black tracking-tight mb-4">Yazid's Army</h2>
                <p class="text-lg text-gray-400">The forces of oppression and their commanders</p>
                <div class="mt-6 inline-flex items-center gap-3 px-5 py-3 bg-white/5 rounded-full border border-white/10">
                    <span class="text-amber-400 font-bold text-lg">20,000–30,000</span>
                    <span class="text-sm text-gray-400">soldiers against 72</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $commanders = [
                        [
                            'name' => 'Yazid ibn Muawiya',
                            'role' => 'The Caliph — Architect of Oppression',
                            'color' => 'bg-red-900',
                            'desc' => 'Son of Muawiya ibn Abu Sufyan. Yazid became caliph through hereditary succession, breaking the established norms. Known for his impiety and tyrannical rule, he demanded allegiance from Imam Hussain (AS), knowing that Hussain\'s endorsement would legitimise his corrupt reign. He ordered his governors to obtain Hussain\'s pledge by any means necessary.',
                            'detail' => 'Based in Damascus, Syria',
                        ],
                        [
                            'name' => 'Ubaydullah ibn Ziyad',
                            'role' => 'Governor of Kufa & Basra',
                            'color' => 'bg-red-800',
                            'desc' => 'Appointed by Yazid as governor of Kufa specifically to handle the "Hussain situation." Ibn Ziyad was ruthless — he terrorised the people of Kufa into abandoning their letters of support for Imam Hussain. He ordered the execution of Muslim ibn Aqeel (Hussain\'s envoy) and masterminded the entire military campaign against Karbala. He gave the direct order to deny water to the camp.',
                            'detail' => 'Operational commander from Kufa',
                        ],
                        [
                            'name' => 'Umar ibn Sa\'d',
                            'role' => 'Field Commander of the Army',
                            'color' => 'bg-red-700',
                            'desc' => 'Son of the respected Sa\'d ibn Abi Waqqas (conqueror of Persia). Despite his noble lineage, Umar ibn Sa\'d chose worldly ambition over faith. He was promised the governorship of Ray (modern Tehran) if he led the army against Hussain. He commanded the troops directly at Karbala, ordered the water blockade, and gave the command to attack on the morning of Ashura.',
                            'detail' => 'Commanded ~4,000 initially, grew to 30,000',
                        ],
                        [
                            'name' => 'Shimr ibn Dhil-Jawshan',
                            'role' => 'The Most Cruel Commander',
                            'color' => 'bg-red-600',
                            'desc' => 'One of the most despised figures in Islamic history. Shimr was known for his extreme cruelty and was sent by ibn Ziyad to pressure Umar ibn Sa\'d into immediate action. He threatened to burn the tents of Imam Hussain\'s women and children. On the day of Ashura, it was Shimr who led the final assault on the wounded Imam Hussain (AS) and is reported to have struck the fatal blow.',
                            'detail' => 'Led direct assaults on the camp',
                        ],
                        [
                            'name' => 'Hurr ibn Yazid al-Riyahi',
                            'role' => 'Initial Interceptor — Later Redeemed',
                            'color' => 'bg-emerald-700',
                            'desc' => 'Hurr initially intercepted Imam Hussain\'s caravan with 1,000 soldiers and forced them to stop at Karbala. However, on the morning of Ashura, overwhelmed by conscience, Hurr defected from Yazid\'s army and joined Imam Hussain. He asked for forgiveness, and Hussain welcomed him. Hurr was among the first to be martyred fighting for the truth — his story is one of the most powerful redemption arcs in history.',
                            'detail' => 'Defected to Imam Hussain on 10th Muharram',
                        ],
                        [
                            'name' => 'Amr ibn al-Hajjaj',
                            'role' => 'Commander of the Water Blockade',
                            'color' => 'bg-red-800',
                            'desc' => 'Commanded a force of 500 cavalry specifically tasked with blocking the Euphrates river from Imam Hussain\'s camp. For three days, his forces ensured that not a drop of water reached the camp — condemning men, women, children, and infants to suffer extreme thirst in the desert heat. He also led one of the flanks during the battle on Ashura.',
                            'detail' => 'Guarded the Euphrates with 500 horsemen',
                        ],
                    ];
                @endphp

                @foreach ($commanders as $cmd)
                    <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 lg:p-8 border border-white/10 hover:bg-white/10 transition-all">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 {{ $cmd['color'] }} rounded-xl flex items-center justify-center shrink-0">
                                <span class="text-white font-bold text-lg">{{ mb_substr($cmd['name'], 0, 1) }}</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg leading-tight">{{ $cmd['name'] }}</h3>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $cmd['role'] }}</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-300 leading-relaxed mb-4">{{ $cmd['desc'] }}</p>
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $cmd['detail'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Army composition summary --}}
            <div class="mt-16 bg-white/5 rounded-3xl p-8 lg:p-12 border border-white/10">
                <h3 class="text-2xl font-bold mb-6">Army Composition & Structure</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-black text-amber-400 mb-1">30,000</div>
                        <p class="text-sm text-gray-400">Total soldiers at peak</p>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-black text-amber-400 mb-1">500</div>
                        <p class="text-sm text-gray-400">Cavalry at the river</p>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-black text-amber-400 mb-1">4</div>
                        <p class="text-sm text-gray-400">Flanks of the army</p>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-black text-amber-400 mb-1">3</div>
                        <p class="text-sm text-gray-400">Days of water blockade</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- THE COMPANIONS DURING THE SIEGE --}}
    {{-- ============================================ --}}
    <section class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-5xl font-black tracking-tight mb-4">The Steadfast Companions</h2>
                <p class="text-lg text-[#666]">Those who stood with Imam Hussain (AS) through the siege</p>
            </div>

            <div class="max-w-4xl mx-auto">
                {{-- Key companions during the siege --}}
                <div class="space-y-6">
                    @php
                        $siegeCompanions = [
                            [
                                'name' => 'Hazrat Abbas ibn Ali (AS)',
                                'title' => 'Standard-Bearer & Water Carrier',
                                'desc' => 'The half-brother of Imam Hussain, Abbas was known as "Qamar Bani Hashim" (Moon of the Hashemites) for his striking appearance and bravery. During the siege, he took on the critical role of attempting to bring water to the camp. His daring raids to the Euphrates, breaking through enemy lines, kept the camp alive. He was the protector of the women and children, and his loyalty to Hussain was absolute.',
                                'color' => 'bg-emerald-600',
                            ],
                            [
                                'name' => 'Muslim ibn Awsaja',
                                'title' => 'Elder Companion & First to Pledge',
                                'desc' => 'One of the earliest companions of the Prophet (PBUH) still alive, Muslim ibn Awsaja was among the first to answer Imam Hussain\'s call. During the night of Tasu\'a (9th Muharram), when Hussain gave everyone permission to leave, Muslim declared: "Should we abandon you? What excuse would we have before God?" He was among the first martyrs on the day of Ashura.',
                                'color' => 'bg-[#004370]',
                            ],
                            [
                                'name' => 'Habib ibn Mazahir',
                                'title' => 'Childhood Friend of Imam Hussain (AS)',
                                'desc' => 'A respected elder who had been a companion of the Prophet (PBUH). Habib was a childhood friend of Imam Hussain and was 75 years old at Karbala. During the siege, he attempted to rally the tribe of Banu Asad to support Imam Hussain but the enemy intercepted them. Despite his age, he was one of the most courageous fighters on the day of Ashura.',
                                'color' => 'bg-violet-700',
                            ],
                            [
                                'name' => 'Zuhayr ibn Qayn',
                                'title' => 'The Converted Supporter',
                                'desc' => 'Originally not a supporter of the Hussain\'s cause, Zuhayr was travelling back from Hajj when his caravan happened to camp near Imam Hussain\'s. After a meeting with the Imam, Zuhayr completely transformed — he sent his wife to her family, distributed his wealth, and joined Hussain. During the siege, he became one of the most vocal defenders and strategic advisors.',
                                'color' => 'bg-amber-700',
                            ],
                            [
                                'name' => 'Burayr ibn Khudayr',
                                'title' => 'The Scholar & Qur\'an Reciter',
                                'desc' => 'A renowned Qur\'an scholar and reciter from Kufa. Burayr spent the night of Tasu\'a in prayer and was seen smiling on the morning of Ashura. When asked why, he replied: "We are just one hour away from meeting the Prophet of God." His knowledge and spiritual strength fortified the morale of the camp throughout the siege.',
                                'color' => 'bg-cyan-700',
                            ],
                            [
                                'name' => 'Nafi ibn Hilal',
                                'title' => 'The Archer & Warrior',
                                'desc' => 'A skilled warrior and archer from the tribe of Jamal. Nafi wrote his name on each of his arrows so that the enemy would know who struck them. During the siege, he participated in Abbas\'s water missions and was known for his fearlessness. He fought valiantly on Ashura until he was captured, and even then refused to ask for mercy.',
                                'color' => 'bg-rose-700',
                            ],
                        ];
                    @endphp

                    @foreach ($siegeCompanions as $companion)
                        <div class="bg-white rounded-2xl p-6 lg:p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 {{ $companion['color'] }} rounded-xl flex items-center justify-center shrink-0 mt-1">
                                    <span class="text-white font-bold">{{ mb_substr($companion['name'], 0, 1) }}</span>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold">{{ $companion['name'] }}</h3>
                                    <p class="text-xs font-semibold text-[#004370] uppercase tracking-wider mt-0.5">{{ $companion['title'] }}</p>
                                    <p class="text-sm text-[#666] leading-relaxed mt-3">{{ $companion['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- QUOTE & CTA --}}
    {{-- ============================================ --}}
    <section class="py-20 lg:py-28 bg-white">
        <div class="max-w-3xl mx-auto px-6 lg:px-8 text-center">
            <div class="bg-amber-50 rounded-3xl p-8 lg:p-12 border border-amber-100">
                <p class="text-xl lg:text-2xl font-medium italic text-[#000000e6] leading-relaxed">
                    "I do not see death except as happiness, and living with oppressors as nothing but misery."
                </p>
                <p class="text-sm text-[#666] mt-4 font-semibold">&mdash; Imam Hussain (AS)</p>
            </div>

            <div class="mt-12">
                <p class="text-lg text-[#666] mb-6">Continue to the events of the 10th of Muharram</p>
                <a href="{{ route('events.ashura') }}" class="inline-flex items-center px-8 py-4 bg-[#004370] text-white font-semibold rounded-full hover:bg-[#003359] transition-all hover:shadow-lg hover:shadow-[#004370]/25">
                    The Day of Ashura
                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

@endsection
