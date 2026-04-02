<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalendarController extends Controller
{
    /**
     * Hijri month names and their typical day counts.
     */
    private array $hijriMonths = [
        1  => ['name' => 'Muharram',        'days' => 30],
        2  => ['name' => 'Safar',           'days' => 29],
        3  => ['name' => 'Rabi al-Awwal',   'days' => 30],
        4  => ['name' => 'Rabi al-Thani',   'days' => 29],
        5  => ['name' => 'Jumada al-Ula',   'days' => 30],
        6  => ['name' => 'Jumada al-Thani', 'days' => 29],
        7  => ['name' => 'Rajab',           'days' => 30],
        8  => ['name' => 'Shaban',          'days' => 29],
        9  => ['name' => 'Ramadan',         'days' => 30],
        10 => ['name' => 'Shawwal',         'days' => 29],
        11 => ['name' => 'Dhul Qi\'dah',    'days' => 30],
        12 => ['name' => 'Dhul Hijjah',     'days' => 29], // 30 in leap years
    ];

    /**
     * Check if a Hijri year is a leap year (30-year cycle).
     * Leap years: 2, 5, 7, 10, 13, 16, 18, 21, 24, 26, 29
     */
    private function isHijriLeapYear(int $year): bool
    {
        return in_array($year % 30, [2, 5, 7, 10, 13, 16, 18, 21, 24, 26, 29]);
    }

    /**
     * Get the number of days in a specific Hijri month/year.
     */
    private function daysInHijriMonth(int $year, int $month): int
    {
        if ($month === 12 && $this->isHijriLeapYear($year)) {
            return 30;
        }

        return $this->hijriMonths[$month]['days'];
    }

    /**
     * Convert a Hijri date to a Julian Day Number using the tabular Islamic calendar.
     */
    private function hijriToJulianDay(int $year, int $month, int $day): int
    {
        return (int) floor((11 * $year + 3) / 30)
             + 354 * $year
             + 30 * $month
             - (int) floor(($month - 1) / 2)
             + $day
             + 1948440
             - 385;
    }

    /**
     * Convert a Julian Day Number to a Gregorian date.
     * Returns ['year' => int, 'month' => int, 'day' => int]
     */
    private function julianDayToGregorian(int $jd): array
    {
        $l = $jd + 68569;
        $n = (int) floor(4 * $l / 146097);
        $l = $l - (int) floor((146097 * $n + 3) / 4);
        $i = (int) floor(4000 * ($l + 1) / 1461001);
        $l = $l - (int) floor(1461 * $i / 4) + 31;
        $j = (int) floor(80 * $l / 2447);
        $day = $l - (int) floor(2447 * $j / 80);
        $l = (int) floor($j / 11);
        $month = $j + 2 - 12 * $l;
        $year = 100 * ($n - 49) + $i + $l;

        return ['year' => $year, 'month' => $month, 'day' => $day];
    }

    /**
     * Convert Hijri date to Gregorian date string.
     */
    private function hijriToGregorian(int $year, int $month, int $day): array
    {
        $jd = $this->hijriToJulianDay($year, $month, $day);
        $greg = $this->julianDayToGregorian($jd);

        $gregMonthNames = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
        ];

        return [
            'day'        => $greg['day'],
            'month'      => $greg['month'],
            'year'       => $greg['year'],
            'month_name' => $gregMonthNames[$greg['month']],
            'short'      => $greg['day'] . ' ' . substr($gregMonthNames[$greg['month']], 0, 3),
            'full'       => $greg['day'] . ' ' . $gregMonthNames[$greg['month']] . ' ' . $greg['year'],
        ];
    }

    /**
     * Approximate current Hijri year from Gregorian year.
     */
    private function approximateCurrentHijriYear(): int
    {
        $gYear = (int) date('Y');
        $gMonth = (int) date('n');
        $gDay = (int) date('j');

        // Approximate: Hijri year ≈ (Gregorian - 622) × (365.25 / 354.36667)
        $approx = ($gYear + ($gMonth - 1) / 12 + ($gDay - 1) / 365 - 622) * (365.25 / 354.36667);

        return (int) round($approx);
    }

    /**
     * Islamic events keyed by "month-day".
     */
    private function getIslamicEvents(): array
    {
        return [
            // ── MUHARRAM (1) ──
            '1-1'  => ['title' => 'Islamic New Year', 'type' => 'festival', 'desc' => 'The first day of the Hijri calendar. Marks the migration (Hijra) of Prophet Muhammad (PBUH) from Mecca to Medina.'],
            '1-2'  => ['title' => 'Imam Hussain (AS) arrives at Karbala', 'type' => 'event', 'desc' => 'The caravan of Imam Hussain (AS) was forced to stop at the plains of Karbala by the army of Yazid.'],
            '1-7'  => ['title' => 'Water blockade at Karbala', 'type' => 'event', 'desc' => 'Access to the Euphrates river was blocked for Imam Hussain\'s camp on the orders of Ubaydullah ibn Ziyad.'],
            '1-10' => ['title' => 'Day of Ashura — Martyrdom of Imam Hussain (AS)', 'type' => 'death', 'desc' => 'Imam Hussain (AS), the grandson of Prophet Muhammad (PBUH), along with 72 companions, was martyred at Karbala. The most significant day in Muharram.'],
            '1-11' => ['title' => 'Captives taken from Karbala', 'type' => 'event', 'desc' => 'The surviving women and children of Imam Hussain\'s family, led by Sayyida Zainab (SA) and Imam Sajjad (AS), were taken as captives towards Kufa.'],
            '1-25' => ['title' => 'Martyrdom of Imam Zain al-Abidin (AS)', 'type' => 'death', 'desc' => 'The 4th Imam, Ali ibn Hussain (AS), also known as Imam Sajjad. He survived Karbala due to illness and spent his life in prayer and spreading the message of Karbala. Poisoned by Caliph Walid ibn Abdul Malik.'],

            // ── SAFAR (2) ──
            '2-1'  => ['title' => 'Captives arrive in Damascus', 'type' => 'event', 'desc' => 'The family of Imam Hussain (AS) was brought to the court of Yazid in Damascus. Sayyida Zainab (SA) delivered her historic sermon.'],
            '2-7'  => ['title' => 'Birth of Imam Musa al-Kadhim (AS)', 'type' => 'birth', 'desc' => 'The 7th Imam, Musa ibn Jafar (AS), known as al-Kadhim (the patient one). Born in Abwa, between Mecca and Medina, in 128 AH.'],
            '2-20' => ['title' => 'Arba\'een — 40th day of Imam Hussain\'s martyrdom', 'type' => 'festival', 'desc' => 'The 40th day after Ashura. Millions walk to Karbala in the largest annual peaceful gathering on Earth. Jabir ibn Abdullah al-Ansari was the first to visit the grave of Imam Hussain on this day.'],
            '2-28' => ['title' => 'Passing of Prophet Muhammad (PBUH)', 'type' => 'death', 'desc' => 'The Prophet of Islam, Muhammad ibn Abdullah (PBUH), passed away in Medina in 11 AH at the age of 63. Also the martyrdom of Imam Hasan (AS), the 2nd Imam.'],
            '2-29' => ['title' => 'Martyrdom of Imam Ali al-Ridha (AS)', 'type' => 'death', 'desc' => 'The 8th Imam, Ali ibn Musa al-Ridha (AS), was poisoned by Caliph Ma\'mun in Tus (Mashhad, Iran) in 203 AH.'],

            // ── RABI AL-AWWAL (3) ──
            '3-1'  => ['title' => 'Hijra — Migration to Medina begins', 'type' => 'event', 'desc' => 'The Prophet Muhammad (PBUH) began the historic migration from Mecca to Medina, which became the starting point of the Islamic calendar.'],
            '3-8'  => ['title' => 'Martyrdom of Imam Hasan al-Askari (AS)', 'type' => 'death', 'desc' => 'The 11th Imam, Hasan ibn Ali al-Askari (AS), was martyred by poison in Samarra, Iraq, in 260 AH at the age of 28.'],
            '3-9'  => ['title' => 'Eid e Zahra (SA)', 'type' => 'festival', 'desc' => 'A day of celebration observed by some Muslims, marking the beginning of the Imamate of the 12th Imam, Muhammad al-Mahdi (AJ).'],
            '3-12' => ['title' => 'Birth of Prophet Muhammad (PBUH) — Sunni tradition', 'type' => 'birth', 'desc' => 'The birth of Prophet Muhammad (PBUH) in Mecca in the Year of the Elephant (570 CE), according to the Sunni tradition. Celebrated as Eid Milad-un-Nabi.'],
            '3-17' => ['title' => 'Birth of Prophet Muhammad (PBUH) — Shia tradition', 'type' => 'birth', 'desc' => 'The birth of Prophet Muhammad (PBUH), according to the Shia tradition. Also the birth of the 6th Imam, Jafar al-Sadiq (AS). Celebrated as the Week of Unity.'],

            // ── RABI AL-THANI (4) ──
            '4-8'  => ['title' => 'Birth of Imam Hasan al-Askari (AS)', 'type' => 'birth', 'desc' => 'The 11th Imam, Hasan ibn Ali al-Askari (AS), was born in Medina in 232 AH.'],
            '4-10' => ['title' => 'Death of Sayyida Masooma (SA)', 'type' => 'death', 'desc' => 'Fatimah bint Musa al-Kadhim, known as Sayyida Masooma, passed away in Qom, Iran. Her shrine is one of the most visited in the Shia world.'],

            // ── JUMADA AL-ULA (5) ──
            '5-5'  => ['title' => 'Birth of Sayyida Zainab (SA)', 'type' => 'birth', 'desc' => 'The granddaughter of Prophet Muhammad (PBUH), daughter of Imam Ali (AS) and Sayyida Fatimah (SA). The heroine of Karbala who preserved the message of Imam Hussain (AS).'],
            '5-13' => ['title' => 'Martyrdom of Sayyida Fatimah (SA) — first narration', 'type' => 'death', 'desc' => 'Sayyida Fatimah al-Zahra (SA), the daughter of Prophet Muhammad (PBUH) and mother of Imam Hasan and Hussain, passed away shortly after her father, aged around 18. The exact date is debated.'],
            '5-15' => ['title' => 'Birth of Imam Zain al-Abidin (AS)', 'type' => 'birth', 'desc' => 'The 4th Imam, Ali ibn Hussain (AS), was born in Medina in 38 AH. Known as Sajjad (the one who prostrates much) and author of Sahifa Sajjadiyya.'],

            // ── JUMADA AL-THANI (6) ──
            '6-3'  => ['title' => 'Martyrdom of Sayyida Fatimah (SA) — second narration', 'type' => 'death', 'desc' => 'Another narration for the martyrdom of Sayyida Fatimah al-Zahra (SA). The days between the two narrations are known as the Fatimiyyah mourning period.'],
            '6-20' => ['title' => 'Birth of Sayyida Fatimah (SA)', 'type' => 'birth', 'desc' => 'Sayyida Fatimah al-Zahra (SA), the daughter of Prophet Muhammad (PBUH), was born in Mecca in the 5th year after Bi\'thah. She is regarded as the leader of all women.'],

            // ── RAJAB (7) ──
            '7-1'  => ['title' => 'Birth of Imam Muhammad al-Baqir (AS)', 'type' => 'birth', 'desc' => 'The 5th Imam, Muhammad ibn Ali (AS), known as al-Baqir (the one who splits open knowledge). Born in Medina in 57 AH.'],
            '7-3'  => ['title' => 'Martyrdom of Imam Ali al-Hadi (AS)', 'type' => 'death', 'desc' => 'The 10th Imam, Ali ibn Muhammad al-Hadi (AS), was poisoned in Samarra, Iraq, in 254 AH by Caliph Mu\'tamid.'],
            '7-10' => ['title' => 'Birth of Imam Muhammad al-Jawad (AS)', 'type' => 'birth', 'desc' => 'The 9th Imam, Muhammad ibn Ali al-Jawad (AS), was born in Medina in 195 AH. He became Imam at the youngest age — around 7 years.'],
            '7-13' => ['title' => 'Birth of Imam Ali (AS)', 'type' => 'birth', 'desc' => 'Imam Ali ibn Abi Talib (AS), the 1st Imam, cousin and son-in-law of the Prophet, was born inside the Ka\'bah in Mecca in 30 Aam al-Fil. The only person born inside the Holy Ka\'bah.'],
            '7-15' => ['title' => 'Birth of Imam Zain al-Abidin (AS) — alt. narration', 'type' => 'birth', 'desc' => 'Alternative narration for the birth of the 4th Imam, Ali ibn Hussain (AS).'],
            '7-25' => ['title' => 'Martyrdom of Imam Musa al-Kadhim (AS)', 'type' => 'death', 'desc' => 'The 7th Imam, Musa ibn Jafar al-Kadhim (AS), was poisoned in the prison of Harun al-Rashid in Baghdad in 183 AH after years of imprisonment.'],
            '7-27' => ['title' => 'Bi\'thah — Prophethood of Muhammad (PBUH)', 'type' => 'festival', 'desc' => 'The day Angel Jibreel (Gabriel) brought the first revelation to Prophet Muhammad (PBUH) in the cave of Hira. The beginning of the prophetic mission of Islam.'],

            // ── SHABAN (8) ──
            '8-1'  => ['title' => 'Beginning of Shaban — Month of the Prophet', 'type' => 'event', 'desc' => 'The month of Shaban is known as the month of the Prophet Muhammad (PBUH). He would fast extensively during this month.'],
            '8-3'  => ['title' => 'Birth of Imam Hussain (AS)', 'type' => 'birth', 'desc' => 'Imam Hussain ibn Ali (AS), the 3rd Imam and Master of Martyrs, was born in Medina in 4 AH. His sacrifice at Karbala preserved Islam for all time.'],
            '8-4'  => ['title' => 'Birth of Hazrat Abbas (AS)', 'type' => 'birth', 'desc' => 'Abbas ibn Ali (AS), the standard-bearer of Karbala and hero of the Euphrates, was born in Medina in 26 AH. Known as Qamar Bani Hashim (Moon of the Hashemites).'],
            '8-5'  => ['title' => 'Birth of Imam Zain al-Abidin (AS) — third narration', 'type' => 'birth', 'desc' => 'Yet another narration places the birth of the 4th Imam on the 5th of Shaban.'],
            '8-11' => ['title' => 'Birth of Ali Akbar ibn Hussain', 'type' => 'birth', 'desc' => 'Ali Akbar, the eldest son of Imam Hussain (AS), was born in Medina. He resembled Prophet Muhammad (PBUH) in appearance and was the first of Hussain\'s family to be martyred at Karbala.'],
            '8-15' => ['title' => 'Birth of Imam Muhammad al-Mahdi (AJ)', 'type' => 'birth', 'desc' => 'The 12th and final Imam, Muhammad ibn Hasan al-Mahdi (AJ), was born in Samarra in 255 AH. Shia Muslims believe he is alive in occultation and will return to establish justice on earth. Also known as Shab-e-Barat.'],

            // ── RAMADAN (9) ──
            '9-1'  => ['title' => 'Beginning of Ramadan', 'type' => 'festival', 'desc' => 'The holy month of fasting begins. Muslims abstain from food, drink, and other worldly pleasures from dawn to sunset for 29-30 days.'],
            '9-10' => ['title' => 'Death of Sayyida Khadijah (SA)', 'type' => 'death', 'desc' => 'Khadijah bint Khuwaylid (SA), the first wife of Prophet Muhammad (PBUH) and the first person to accept Islam. She supported the Prophet through the hardest years. Known as the "Year of Sorrow."'],
            '9-15' => ['title' => 'Birth of Imam Hasan (AS)', 'type' => 'birth', 'desc' => 'Imam Hasan ibn Ali (AS), the 2nd Imam and eldest grandson of the Prophet (PBUH), was born in Medina in 3 AH. Known as "Kareem Ahl al-Bayt" (the generous one).'],
            '9-19' => ['title' => 'Imam Ali (AS) struck by sword', 'type' => 'event', 'desc' => 'Imam Ali (AS) was struck on the head by a poisoned sword by Ibn Muljam while praying Fajr prayer in the Mosque of Kufa.'],
            '9-21' => ['title' => 'Martyrdom of Imam Ali (AS)', 'type' => 'death', 'desc' => 'The 1st Imam, Ali ibn Abi Talib (AS), was martyred in Kufa in 40 AH at the age of 63. He was the cousin, son-in-law, and first male to accept Islam.'],
            '9-23' => ['title' => 'Laylat al-Qadr (Night of Power) — probable', 'type' => 'festival', 'desc' => 'One of the possible nights of Laylat al-Qadr, the night the Qur\'an was first revealed. "Better than a thousand months" (Qur\'an 97:3). Special prayers and worship.'],

            // ── SHAWWAL (10) ──
            '10-1' => ['title' => 'Eid al-Fitr', 'type' => 'festival', 'desc' => 'The festival of breaking the fast, celebrated at the end of Ramadan. A day of joy, prayer, charity (Zakat al-Fitr), and community gathering.'],
            '10-8' => ['title' => 'Destruction of al-Baqi Cemetery', 'type' => 'event', 'desc' => 'In 1925 CE (1344 AH), the Saudi-Wahhabi forces demolished the sacred tombs in Jannat al-Baqi cemetery in Medina, including the graves of four Imams. A day of mourning for many Muslims.'],
            '10-25' => ['title' => 'Martyrdom of Imam Jafar al-Sadiq (AS)', 'type' => 'death', 'desc' => 'The 6th Imam, Jafar ibn Muhammad al-Sadiq (AS), was poisoned by Caliph Mansur in Medina in 148 AH. The greatest Islamic scholar, who taught thousands of students including founders of Sunni schools of jurisprudence.'],

            // ── DHUL QI'DAH (11) ──
            '11-1'  => ['title' => 'Birth of Sayyida Masooma (SA)', 'type' => 'birth', 'desc' => 'Fatimah bint Musa al-Kadhim, known as Sayyida Masooma, was born in Medina. Her shrine in Qom, Iran, is a major pilgrimage site.'],
            '11-11' => ['title' => 'Birth of Imam Ali al-Ridha (AS)', 'type' => 'birth', 'desc' => 'The 8th Imam, Ali ibn Musa al-Ridha (AS), was born in Medina in 148 AH. His shrine in Mashhad, Iran, is one of the most visited in the world.'],
            '11-25' => ['title' => 'Dahw al-Ard — Spreading of the Earth', 'type' => 'festival', 'desc' => 'The day the earth was spread out from under the Ka\'bah. Also the day the Ka\'bah was built by Prophet Ibrahim (AS) and his son Isma\'il (AS). A recommended day of fasting.'],
            '11-29' => ['title' => 'Martyrdom of Imam Muhammad al-Jawad (AS)', 'type' => 'death', 'desc' => 'The 9th Imam, Muhammad ibn Ali al-Jawad (AS), was poisoned in Baghdad in 220 AH at the age of 25 by his wife Umm al-Fadl, acting on the orders of Caliph Mu\'tasim.'],

            // ── DHUL HIJJAH (12) ──
            '12-1'  => ['title' => 'Marriage of Imam Ali (AS) and Sayyida Fatimah (SA)', 'type' => 'event', 'desc' => 'The marriage of Imam Ali ibn Abi Talib (AS) and Sayyida Fatimah al-Zahra (SA) was conducted in Medina in 2 AH. One of the most blessed unions in Islam.'],
            '12-7'  => ['title' => 'Martyrdom of Imam Muhammad al-Baqir (AS)', 'type' => 'death', 'desc' => 'The 5th Imam, Muhammad ibn Ali al-Baqir (AS), was poisoned by Ibrahim ibn Walid in Medina in 114 AH.'],
            '12-8'  => ['title' => 'Day of Tarwiyah & Uprising of Imam Hussain from Mecca', 'type' => 'event', 'desc' => 'Imam Hussain (AS) left Mecca on this day in 60 AH, refusing to allow bloodshed in the sacred city. Also the first day of Hajj rituals.'],
            '12-9'  => ['title' => 'Day of Arafah', 'type' => 'festival', 'desc' => 'Pilgrims gather at the plain of Arafat during Hajj. Imam Hussain (AS) delivered his famous supplication (Dua Arafah) on this day. A highly recommended day of fasting for non-pilgrims.'],
            '12-10' => ['title' => 'Eid al-Adha — Festival of Sacrifice', 'type' => 'festival', 'desc' => 'Commemorates Prophet Ibrahim\'s (AS) willingness to sacrifice his son Isma\'il (AS) in obedience to God. Animals are sacrificed and the meat is distributed to the poor. One of the two major Eids.'],
            '12-15' => ['title' => 'Birth of Imam Ali al-Hadi (AS)', 'type' => 'birth', 'desc' => 'The 10th Imam, Ali ibn Muhammad al-Hadi (AS), was born in Medina in 212 AH. Also known as al-Naqi (the pure one).'],
            '12-18' => ['title' => 'Eid al-Ghadir', 'type' => 'festival', 'desc' => 'At Ghadir Khumm, Prophet Muhammad (PBUH) declared: "Whomsoever I am his master, Ali is his master." This is considered the appointment of Imam Ali (AS) as his successor. The greatest Eid according to Shia tradition.'],
            '12-24' => ['title' => 'Eid al-Mubahala', 'type' => 'festival', 'desc' => 'The day the Prophet Muhammad (PBUH) challenged the Christians of Najran to a mutual invocation of God\'s curse on the liars. He brought Ali, Fatimah, Hasan, and Hussain — establishing them as the Ahl al-Bayt (People of the House).'],
        ];
    }

    public function index(Request $request)
    {
        $currentHijriYear = $this->approximateCurrentHijriYear();

        $selectedYear  = (int) $request->get('year', $currentHijriYear);
        $selectedMonth = (int) $request->get('month', 1);

        // Clamp values
        $selectedYear  = max(1, min(1500, $selectedYear));
        $selectedMonth = max(1, min(12, $selectedMonth));

        $hijriMonths  = $this->hijriMonths;
        $currentMonth = $hijriMonths[$selectedMonth];
        $daysInMonth  = $this->daysInHijriMonth($selectedYear, $selectedMonth);
        $events       = $this->getIslamicEvents();

        // Build days array with Gregorian conversion
        $days = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $key = $selectedMonth . '-' . $day;
            $gregorian = $this->hijriToGregorian($selectedYear, $selectedMonth, $day);
            $days[$day] = [
                'event'     => $events[$key] ?? null,
                'gregorian' => $gregorian,
            ];
        }

        // Gregorian range for this month
        $gregStart = $days[1]['gregorian'];
        $gregEnd   = $days[$daysInMonth]['gregorian'];

        // Year range for the switcher (show 10 years around current)
        $yearRange = range($currentHijriYear - 5, $currentHijriYear + 5);

        return view('calendar.index', [
            'hijriMonths'     => $hijriMonths,
            'selectedMonth'   => $selectedMonth,
            'selectedYear'    => $selectedYear,
            'currentHijriYear' => $currentHijriYear,
            'currentMonth'    => $currentMonth,
            'daysInMonth'     => $daysInMonth,
            'days'            => $days,
            'gregStart'       => $gregStart,
            'gregEnd'         => $gregEnd,
            'yearRange'       => $yearRange,
        ]);
    }
}
