@extends('layouts.app')

@section('title', 'The Day of Ashura — 10th Muharram 61 AH | Aashura')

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
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-[#004370] rounded-full shadow-sm mb-6">
                    <span class="w-2 h-2 bg-amber-400 rounded-full"></span>
                    <span class="text-xs font-bold text-amber-200 uppercase tracking-wider">10th Muharram, 61 AH / 680 CE</span>
                </div>

                <h1 class="text-5xl lg:text-7xl font-black tracking-tight leading-[0.95] mb-6">
                    The Day of<br><span class="text-[#004370]">Ashura</span>
                </h1>

                <p class="text-lg lg:text-xl text-[#666] leading-relaxed max-w-3xl">
                    The most tragic and transformative day in Islamic history. 72 souls faced an army of thousands, each one choosing martyrdom over submission to tyranny. Their sacrifice echoes through 1400 years of human conscience.
                </p>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- BATTLE OVERVIEW --}}
    {{-- ============================================ --}}
    <section class="py-20 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-5xl font-black tracking-tight mb-4">The Battle</h2>
                <p class="text-lg text-[#666]">From dawn prayers to the ultimate sacrifice</p>
            </div>

            <div class="max-w-4xl mx-auto space-y-6">
                @php
                    $battlePhases = [
                        [
                            'time' => 'Dawn',
                            'title' => 'The Morning Prayer',
                            'desc' => 'Imam Hussain (AS) led the dawn prayer (Fajr) as the sun rose over Karbala. He addressed his companions one final time, praising their resolve and reminding them of the purpose of their stand. He told them: "Be ready, for these people want nothing but your heads." The companions prepared for battle, knowing this would be their last day on earth.',
                        ],
                        [
                            'time' => 'Early Morning',
                            'title' => 'Imam Hussain\'s Final Address to the Enemy',
                            'desc' => 'Before any blood was shed, Imam Hussain (AS) rode towards the enemy lines and delivered a powerful sermon. He reminded them of his lineage — the grandson of the Prophet, son of Ali and Fatimah — and asked them: "For what crime do you fight me?" He recited the letters the people of Kufa had sent him inviting him to lead them. Many in the enemy ranks wept, but fear of ibn Ziyad held them in place.',
                        ],
                        [
                            'time' => 'Mid-Morning',
                            'title' => 'Hurr\'s Redemption',
                            'desc' => 'In one of history\'s most dramatic moments, Hurr ibn Yazid — the commander who had originally intercepted Hussain\'s caravan — broke ranks from the enemy army. Trembling, he rode his horse towards Imam Hussain\'s camp, asking for forgiveness. Hussain welcomed him warmly: "You are free (Hurr), as your mother named you." Hurr then charged back at the enemy, fighting and dying as one of the first martyrs of Ashura.',
                        ],
                        [
                            'time' => 'Morning–Noon',
                            'title' => 'The Companions Go Forth',
                            'desc' => 'The first phase of fighting saw the companions of Imam Hussain go into battle in small groups and then individually. Each one came to Hussain to seek permission and bid farewell. Despite being outnumbered hundreds to one, each companion fought with extraordinary valour. The enemy army, despite its massive numbers, could not advance easily against these determined warriors.',
                        ],
                        [
                            'time' => 'Noon',
                            'title' => 'Prayer Under Arrows',
                            'desc' => 'At the time of Zuhr (noon prayer), Imam Hussain asked for a ceasefire to pray. When the enemy refused, Hussain prayed anyway while his remaining companions shielded him with their bodies from the rain of arrows. Sa\'id ibn Abdullah al-Hanafi stood in front of the Imam during prayer and was struck by 13 arrows, yet did not move until the prayer was complete, after which he fell martyred.',
                        ],
                        [
                            'time' => 'Early Afternoon',
                            'title' => 'The Family of the Prophet',
                            'desc' => 'After the companions, the sons and nephews of Imam Hussain came forward. Ali Akbar, the eldest son who resembled the Prophet (PBUH), was martyred after fierce fighting. The teenage sons of Imam Hasan — Qasim, who was to be married — fought and fell. One by one, the young men of Banu Hashim gave their lives, each farewell more heartbreaking than the last.',
                        ],
                        [
                            'time' => 'Afternoon',
                            'title' => 'The Martyrdom of Abbas (AS)',
                            'desc' => 'Hazrat Abbas (AS) made his final attempt to bring water for Imam Hussain\'s infant daughter Sakina. He fought his way to the Euphrates and filled a water-skin. Refusing to drink himself while the children thirsted, he turned back towards camp. The enemy ambushed him — his right arm was severed, then his left, yet he held the water-skin with his teeth. An arrow pierced the water-skin and a blow to the head finally brought him down. He called out: "My master, Hussain, I have come to you."',
                        ],
                        [
                            'time' => 'Afternoon',
                            'title' => 'Ali Asghar — The Youngest Martyr',
                            'desc' => 'With no water left and his 6-month-old son Ali Asghar dying of thirst, Imam Hussain carried the infant towards the enemy, asking only for a drop of water for the baby. In response, Hurmala ibn Kahil shot a three-pronged arrow that pierced the infant\'s neck. Imam Hussain caught the blood in his hands and cast it towards the sky, saying: "O Lord, if you have withheld help from the sky, then let it be for something better."',
                        ],
                        [
                            'time' => 'Late Afternoon',
                            'title' => 'The Final Stand of Imam Hussain (AS)',
                            'desc' => 'Alone, wounded, and thirsty, Imam Hussain (AS) stepped onto the battlefield for the last time. Despite being struck by countless arrows and sword blows, he continued to fight. The enemy surrounded him but none dared to strike the final blow — each one feared being known as the killer of the Prophet\'s grandson. Finally, Shimr ibn Dhil-Jawshan and a group of soldiers attacked him together. Imam Hussain fell in prostration, and it was in this state of prayer that he was martyred.',
                        ],
                        [
                            'time' => 'Sunset',
                            'title' => 'The Aftermath',
                            'desc' => 'After Imam Hussain\'s martyrdom, the enemy looted the camp, set fire to the tents, and took the women and children captive. The heads of the martyrs were severed and mounted on spears. Imam Zain al-Abidin (AS), Hussain\'s son who was too ill to fight, survived along with the women and children. They were paraded through Kufa and Damascus — but it was through this captivity that the message of Karbala reached the world.',
                        ],
                    ];
                @endphp

                @foreach ($battlePhases as $phase)
                    <div class="bg-[#f7fafc] rounded-2xl p-6 lg:p-8 border border-gray-100 hover:shadow-md transition-shadow">
                        <div class="flex flex-col sm:flex-row sm:items-start gap-4 lg:gap-6">
                            <div class="shrink-0">
                                <span class="inline-block text-xs font-bold text-white uppercase tracking-wider bg-[#004370] px-3 py-1.5 rounded-lg">{{ $phase['time'] }}</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">{{ $phase['title'] }}</h3>
                                <p class="text-sm text-[#666] leading-relaxed">{{ $phase['desc'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- THE 72 COMPANIONS --}}
    {{-- ============================================ --}}
    <section class="py-20 lg:py-28 bg-[#0a1628] text-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-5xl font-black tracking-tight mb-4">The 72 Martyrs</h2>
                <p class="text-lg text-gray-400">Every companion, their role, and how they fell on the day of Ashura</p>
            </div>

            {{-- Family of the Prophet --}}
            <div class="mb-16">
                <h3 class="text-xl font-bold mb-6 flex items-center gap-3">
                    <span class="w-8 h-8 bg-[#004370] rounded-lg flex items-center justify-center text-sm">H</span>
                    Banu Hashim — The Prophet's Family
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @php
                        $banuHashim = [
                            ['name' => 'Imam Hussain ibn Ali (AS)', 'role' => 'Leader of the caravan. Grandson of the Prophet (PBUH). The last to be martyred after losing everyone. He was 57 years old.', 'badge' => 'Leader'],
                            ['name' => 'Ali Akbar ibn Hussain', 'role' => 'Eldest son of Imam Hussain. Resembled the Prophet in appearance and character. Age 18. First of Hussain\'s family to fight and be martyred.', 'badge' => 'Son'],
                            ['name' => 'Ali Asghar ibn Hussain', 'role' => 'The infant son of Imam Hussain. Only 6 months old. Killed by a three-pronged arrow to the throat while in his father\'s arms. The youngest martyr of Karbala.', 'badge' => 'Infant'],
                            ['name' => 'Abbas ibn Ali (AS)', 'role' => 'Half-brother and standard-bearer. Known as "Qamar Bani Hashim." Martyred at the Euphrates while trying to bring water. Both arms severed. Age 34.', 'badge' => 'Brother'],
                            ['name' => 'Abdullah ibn Ali', 'role' => 'Brother of Abbas. Son of Imam Ali (AS). Fought bravely alongside his brothers in defence of Imam Hussain.', 'badge' => 'Brother'],
                            ['name' => 'Jafar ibn Ali', 'role' => 'Another brother of Abbas. Son of Imam Ali (AS). Killed while charging into the enemy ranks.', 'badge' => 'Brother'],
                            ['name' => 'Uthman ibn Ali', 'role' => 'Brother of Abbas. Son of Imam Ali (AS). Martyred by an arrow while fighting in single combat.', 'badge' => 'Brother'],
                            ['name' => 'Abu Bakr ibn Ali', 'role' => 'Son of Imam Ali (AS). Stepped forward to fight after seeing his brothers fall. Martyred in the battlefield.', 'badge' => 'Brother'],
                            ['name' => 'Qasim ibn Hasan', 'role' => 'Son of Imam Hasan (AS), nephew of Hussain. A teenager who was engaged to Hussain\'s daughter. Fought heroically despite his youth and was trampled by enemy horses. Age ~13.', 'badge' => 'Nephew'],
                            ['name' => 'Abu Bakr ibn Hasan', 'role' => 'Son of Imam Hasan (AS). Nephew of Imam Hussain. Young warrior who fought and fell on the day of Ashura.', 'badge' => 'Nephew'],
                            ['name' => 'Abdullah ibn Hasan', 'role' => 'Young son of Imam Hasan (AS). Only 11 years old. Ran to his uncle Hussain\'s side when he saw him under attack and had his arm severed by a sword blow. Died in Hussain\'s lap.', 'badge' => 'Nephew'],
                            ['name' => 'Awn ibn Abdullah ibn Jafar', 'role' => 'Grandson of Jafar al-Tayyar (the Prophet\'s cousin). Son of Sayyida Zainab (SA). Fought alongside his uncle Hussain and was martyred.', 'badge' => 'Grandson'],
                            ['name' => 'Muhammad ibn Abdullah ibn Jafar', 'role' => 'Brother of Awn. Another grandson of Jafar al-Tayyar. Both sons of Zainab gave their lives at Karbala.', 'badge' => 'Grandson'],
                            ['name' => 'Abdullah ibn Muslim ibn Aqeel', 'role' => 'Son of Muslim ibn Aqeel (Hussain\'s envoy to Kufa who was executed). Avenged his father\'s death by fighting bravely before being martyred.', 'badge' => 'Cousin'],
                            ['name' => 'Muhammad ibn Muslim ibn Aqeel', 'role' => 'Son of Muslim ibn Aqeel. Despite his father\'s execution, he joined Imam Hussain at Karbala and gave his life.', 'badge' => 'Cousin'],
                            ['name' => 'Muhammad ibn Abu Sa\'id ibn Aqeel', 'role' => 'From the family of Aqeel ibn Abu Talib. Joined Imam Hussain\'s caravan and was martyred on Ashura.', 'badge' => 'Family'],
                            ['name' => 'Abdul Rahman ibn Aqeel', 'role' => 'Son of Aqeel ibn Abu Talib. Loyal to the family of the Prophet, he stood firm at Karbala.', 'badge' => 'Cousin'],
                        ];
                    @endphp

                    @foreach ($banuHashim as $martyr)
                        <div class="bg-white/5 rounded-xl p-5 border border-white/10 hover:bg-white/10 transition-all">
                            <div class="flex items-center gap-2 mb-2">
                                <h4 class="font-bold text-sm">{{ $martyr['name'] }}</h4>
                                <span class="text-[10px] font-bold uppercase tracking-wider bg-[#004370] text-blue-200 px-2 py-0.5 rounded-full">{{ $martyr['badge'] }}</span>
                            </div>
                            <p class="text-xs text-gray-400 leading-relaxed">{{ $martyr['role'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Notable Companions --}}
            <div class="mb-16">
                <h3 class="text-xl font-bold mb-6 flex items-center gap-3">
                    <span class="w-8 h-8 bg-emerald-700 rounded-lg flex items-center justify-center text-sm">C</span>
                    Notable Companions & Their Roles in Battle
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @php
                        $companions = [
                            [
                                'name' => 'Hurr ibn Yazid al-Riyahi',
                                'role' => 'Commander who defected',
                                'desc' => 'Originally intercepted Hussain\'s caravan with 1,000 soldiers. On the morning of Ashura, his conscience overwhelmed him and he rode to Hussain\'s camp seeking forgiveness. Hussain forgave him and named him "Hurr" (free). He was among the first to fight and die, killing several enemy soldiers. His redemption is one of history\'s greatest.',
                            ],
                            [
                                'name' => 'Habib ibn Mazahir al-Asadi',
                                'role' => 'Elder companion, age 75',
                                'desc' => 'Childhood friend of Imam Hussain and companion of the Prophet (PBUH). Despite being 75 years old, he fought like a young warrior, killing 62 enemy soldiers before being martyred. His head was severed and kicked around by the enemy — an act that shocked even some of Yazid\'s soldiers.',
                            ],
                            [
                                'name' => 'Zuhayr ibn Qayn al-Bajali',
                                'role' => 'Strategic advisor & warrior',
                                'desc' => 'Converted supporter who gave up his wealth and family to join Hussain. On Ashura, he led one of the flanks and was one of the most effective fighters. He killed numerous enemies in single combat before being surrounded and martyred.',
                            ],
                            [
                                'name' => 'Muslim ibn Awsaja al-Asadi',
                                'role' => 'First to pledge, first companion martyred',
                                'desc' => 'One of the oldest companions who had fought in early Islamic battles. First of the companions to be martyred on Ashura. As he lay dying, Habib ibn Mazahir heard him whisper: "I advise you never to leave the son of the Prophet."',
                            ],
                            [
                                'name' => 'Burayr ibn Khudayr al-Hamdani',
                                'role' => 'Qur\'an scholar & warrior',
                                'desc' => 'A renowned scholar who was seen smiling on the morning of Ashura. He fought in single combat against Yazid ibn Ma\'qal and killed him. He was eventually overwhelmed and martyred. Known for his night prayers during the siege.',
                            ],
                            [
                                'name' => 'Sa\'id ibn Abdullah al-Hanafi',
                                'role' => 'The human shield',
                                'desc' => 'During the noon prayer on Ashura, Sa\'id stood directly in front of Imam Hussain to shield him from arrows. He was struck by 13 arrows but did not move until the prayer was complete. He then fell, saying: "O God, curse them as the people of Ad and Thamud were cursed. Convey my salaam to your Prophet."',
                            ],
                            [
                                'name' => 'Nafi ibn Hilal al-Jamali',
                                'role' => 'Archer who marked his arrows',
                                'desc' => 'Wrote his name on each of his arrows so the enemy would know who struck them. He killed 12 men and wounded many more before his arms were broken and he was captured. When told to ask Umar ibn Sa\'d for mercy, he replied: "I have no message for you — God will be your opponent."',
                            ],
                            [
                                'name' => 'Wahab ibn Abdullah al-Kalbi',
                                'role' => 'Christian convert & newlywed',
                                'desc' => 'A Christian who converted to Islam. He had recently married and his mother and wife were with the caravan. His mother urged him to fight: "Go and fight in the way of the son of the Prophet." After he was martyred, his wife went to his body and wiped the blood from his face, and was killed by Shimr\'s men.',
                            ],
                            [
                                'name' => 'John ibn Huwai (Juwan)',
                                'role' => 'Freed slave & devoted servant',
                                'desc' => 'A freed Abyssinian slave who had served Abu Dharr al-Ghifari and then Imam Hussain. Despite being given freedom and told to leave, John refused, saying: "In prosperity I have enjoyed your company; shall I leave you in hardship?" He fought with great courage and was martyred.',
                            ],
                            [
                                'name' => 'Anis ibn Ma\'qal al-Asbahi',
                                'role' => 'Warrior who joined from the enemy',
                                'desc' => 'A soldier in Yazid\'s army who, after hearing Imam Hussain\'s sermon on the morning of Ashura, crossed over to join Hussain\'s side. He knew he would die but chose truth over survival. He fought and was martyred alongside the other companions.',
                            ],
                            [
                                'name' => 'Anas ibn Harith al-Kahili',
                                'role' => 'Companion of the Prophet (PBUH)',
                                'desc' => 'An elderly companion who had personally heard the Prophet (PBUH) say about Hussain: "This son of mine will be killed in a land called Karbala; whoever is present should help him." Anas, aged over 80, fulfilled the Prophet\'s command and was martyred.',
                            ],
                            [
                                'name' => 'Handhala ibn As\'ad al-Shabami',
                                'role' => 'The final protector',
                                'desc' => 'One of the last companions to fight. He stood between Imam Hussain and the enemy, calling out: "O people! I fear for you a day like the day of the clans!" He fought until he was killed, giving Hussain a few more moments of life.',
                            ],
                        ];
                    @endphp

                    @foreach ($companions as $c)
                        <div class="bg-white/5 rounded-xl p-5 border border-white/10 hover:bg-white/10 transition-all">
                            <div class="flex items-center justify-between mb-1">
                                <h4 class="font-bold text-sm">{{ $c['name'] }}</h4>
                            </div>
                            <p class="text-xs font-semibold text-emerald-400 uppercase tracking-wider mb-2">{{ $c['role'] }}</p>
                            <p class="text-xs text-gray-400 leading-relaxed">{{ $c['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Statistics --}}
            <div class="bg-white/5 rounded-3xl p-8 lg:p-12 border border-white/10">
                <h3 class="text-2xl font-bold mb-8 text-center">The Numbers of Ashura</h3>
                <div class="grid grid-cols-2 lg:grid-cols-5 gap-6">
                    <div class="text-center">
                        <div class="text-3xl lg:text-4xl font-black text-amber-400 mb-1">72</div>
                        <p class="text-xs text-gray-400">Martyrs of Hussain's camp</p>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl lg:text-4xl font-black text-amber-400 mb-1">17</div>
                        <p class="text-xs text-gray-400">From the Prophet's family</p>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl lg:text-4xl font-black text-amber-400 mb-1">30,000</div>
                        <p class="text-xs text-gray-400">Enemy soldiers</p>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl lg:text-4xl font-black text-amber-400 mb-1">6 mo</div>
                        <p class="text-xs text-gray-400">Youngest martyr (Ali Asghar)</p>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl lg:text-4xl font-black text-amber-400 mb-1">80+</div>
                        <p class="text-xs text-gray-400">Oldest martyr (Anas ibn Harith)</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- YAZID'S ARMY ON ASHURA --}}
    {{-- ============================================ --}}
    <section class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-5xl font-black tracking-tight mb-4">The Enemy Army on Ashura</h2>
                <p class="text-lg text-[#666]">The commanders who carried out the massacre and their specific roles</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto">
                @php
                    $enemyOnAshura = [
                        [
                            'name' => 'Umar ibn Sa\'d',
                            'role' => 'Supreme Field Commander',
                            'action' => 'Gave the order to begin the attack at dawn. He shot the first arrow towards Hussain\'s camp saying: "Bear witness that I was the first to shoot." Commanded all four flanks and ultimately ordered the final assault on Imam Hussain.',
                            'color' => 'bg-red-100 border-red-200',
                            'text' => 'text-red-800',
                        ],
                        [
                            'name' => 'Shimr ibn Dhil-Jawshan',
                            'role' => 'Commander of Infantry',
                            'action' => 'Led the direct assault on Hussain\'s camp. Attempted to burn the tents of women and children. Led the final group that attacked the wounded Imam Hussain and is believed to have delivered the killing blow. Later paraded Hussain\'s head on a spear.',
                            'color' => 'bg-red-100 border-red-200',
                            'text' => 'text-red-800',
                        ],
                        [
                            'name' => 'Hurmala ibn Kahil',
                            'role' => 'Expert Archer',
                            'action' => 'The archer who killed the infant Ali Asghar with a three-pronged arrow to the neck. Also shot at Ali Akbar and other family members. His name became synonymous with cruelty in Islamic history.',
                            'color' => 'bg-red-100 border-red-200',
                            'text' => 'text-red-800',
                        ],
                        [
                            'name' => 'Amr ibn al-Hajjaj',
                            'role' => 'Right Flank Commander',
                            'action' => 'Previously in charge of the water blockade. On Ashura, he commanded the right flank and led cavalry charges against Hussain\'s small force. His troops were responsible for cutting off escape routes.',
                            'color' => 'bg-red-100 border-red-200',
                            'text' => 'text-red-800',
                        ],
                        [
                            'name' => 'Qays ibn al-Ash\'ath',
                            'role' => 'Left Flank Commander',
                            'action' => 'Led the left flank of the army. His forces attacked from the side while Shimr\'s infantry attacked from the front. Known for his duplicity — he had written letters inviting Hussain to Kufa and then fought against him.',
                            'color' => 'bg-red-100 border-red-200',
                            'text' => 'text-red-800',
                        ],
                        [
                            'name' => 'Sinan ibn Anas al-Nakha\'i',
                            'role' => 'One who attacked the fallen Imam',
                            'action' => 'Among those who struck Imam Hussain when he had already fallen. Competed with Shimr over who would take Hussain\'s head to ibn Ziyad for the reward. His name lives in infamy.',
                            'color' => 'bg-red-100 border-red-200',
                            'text' => 'text-red-800',
                        ],
                    ];
                @endphp

                @foreach ($enemyOnAshura as $enemy)
                    <div class="{{ $enemy['color'] }} rounded-2xl p-6 lg:p-8 border">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 bg-red-700 rounded-xl flex items-center justify-center shrink-0">
                                <span class="text-white font-bold text-sm">{{ mb_substr($enemy['name'], 0, 1) }}</span>
                            </div>
                            <div>
                                <h3 class="font-bold {{ $enemy['text'] }}">{{ $enemy['name'] }}</h3>
                                <p class="text-xs font-semibold text-red-600 uppercase tracking-wider">{{ $enemy['role'] }}</p>
                            </div>
                        </div>
                        <p class="text-sm text-red-900/70 leading-relaxed">{{ $enemy['action'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- AFTERMATH & LEGACY --}}
    {{-- ============================================ --}}
    <section class="py-20 lg:py-28 bg-white">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl lg:text-5xl font-black tracking-tight mb-4">The Aftermath</h2>
                <p class="text-lg text-[#666]">What happened after the battle</p>
            </div>

            <div class="space-y-6">
                <div class="bg-[#f7fafc] rounded-2xl p-6 lg:p-8 border border-gray-100">
                    <h3 class="text-xl font-bold mb-3">The Captives</h3>
                    <p class="text-sm text-[#666] leading-relaxed">
                        After the massacre, the surviving women and children — including Sayyida Zainab (SA), Umm Kulthum, Sayyida Sakina (the young daughter of Hussain), and the ailing Imam Zain al-Abidin (AS) — were taken captive. Their hands were tied, and they were paraded through the streets of Kufa and then taken on a long march to Damascus to be presented before Yazid.
                    </p>
                </div>

                <div class="bg-[#f7fafc] rounded-2xl p-6 lg:p-8 border border-gray-100">
                    <h3 class="text-xl font-bold mb-3">Zainab's Sermons</h3>
                    <p class="text-sm text-[#666] leading-relaxed">
                        In the court of Yazid in Damascus, Sayyida Zainab (SA) delivered one of history's most powerful speeches. Rather than appearing defeated, she stood with dignity and declared: "O Yazid! Do you think that by killing Hussain you have destroyed his mission? By God, you have done nothing but expose your own tyranny." Her words shook the court and turned public opinion against Yazid, planting the seeds for his dynasty's downfall.
                    </p>
                </div>

                <div class="bg-[#f7fafc] rounded-2xl p-6 lg:p-8 border border-gray-100">
                    <h3 class="text-xl font-bold mb-3">The Eternal Legacy</h3>
                    <p class="text-sm text-[#666] leading-relaxed">
                        The tragedy of Karbala did not end Islam's quest for justice — it ignited it. Within decades, multiple uprisings rose citing "Ya la-tharat al-Hussain!" (O avengers of Hussain!) as their rallying cry. Yazid's dynasty collapsed within three years of Karbala. Today, millions gather every Muharram to remember the sacrifice — in Karbala, London, Mumbai, New York, and every corner of the world. The message endures: truth cannot be killed.
                    </p>
                </div>
            </div>
        </div>
    </section>


    {{-- ============================================ --}}
    {{-- QUOTE & NAVIGATION --}}
    {{-- ============================================ --}}
    <section class="py-20 lg:py-28">
        <div class="max-w-3xl mx-auto px-6 lg:px-8 text-center">
            <div class="bg-[#004370] rounded-3xl p-8 lg:p-12 text-white">
                <p class="text-xl lg:text-2xl font-medium italic leading-relaxed">
                    "Hussain is the lantern of guidance and the ark of salvation."
                </p>
                <p class="text-sm text-blue-200 mt-4 font-semibold">&mdash; Prophet Muhammad (PBUH)</p>
            </div>

            <div class="mt-12 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('events.siege') }}" class="inline-flex items-center px-8 py-4 bg-white text-[#000000e6] font-semibold rounded-full border border-gray-200 hover:border-gray-300 hover:shadow-sm transition-all">
                    <svg class="mr-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    The Siege
                </a>
                <a href="/#lessons" class="inline-flex items-center px-8 py-4 bg-[#004370] text-white font-semibold rounded-full hover:bg-[#003359] transition-all hover:shadow-lg hover:shadow-[#004370]/25">
                    Lessons of Karbala
                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

@endsection
