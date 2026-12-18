<?php
// Shared dummy data for the Week 12 front-end progress report.
// In Week 13+, replace these arrays with prepared MySQL SELECT queries.

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function format_duration_short(int $minutes): string
{
    $hours = intdiv($minutes, 60);
    $mins = $minutes % 60;
    return sprintf('%dh %02d', $hours, $mins);
}

function format_duration_long(int $minutes): string
{
    return format_duration_short($minutes) . ' min';
}

function text_contains(string $haystack, string $needle): bool
{
    if ($needle === '') {
        return true;
    }
    if (function_exists('mb_stripos')) {
        return mb_stripos($haystack, $needle, 0, 'UTF-8') !== false;
    }
    return stripos($haystack, $needle) !== false;
}

/**
 * FR-02: Today plus the next six days (7 days total).
 */
function get_upcoming_days(int $count = 7): array
{
    $days = [];
    $today = new DateTimeImmutable('today');

    for ($i = 0; $i < $count; $i++) {
        $date = $today->modify("+{$i} days");
        if ($i === 0) {
            $label = 'Today';
        } elseif ($i === 1) {
            $label = 'Tomorrow';
        } else {
            $label = $date->format('D j');
        }

        $days[] = [
            'offset' => $i,
            'value' => $date->format('Y-m-d'),
            'label' => $label,
            'full' => $date->format('D j M Y'),
        ];
    }

    return $days;
}

function get_day_by_value(array $days, string $value): array
{
    foreach ($days as $day) {
        if ($day['value'] === $value) {
            return $day;
        }
    }
    return $days[0];
}

// 8 movies based on Lumen Cinema Mockups 1 & 2.
// "language" matches the 3 categories required in FR-04:
//   - "Original with subtitles"
//   - "German"
//   - "French"
// Note: "last_screening" uses Jan 2027 dates so movies stay active in Dec 2026.
$MOVIES = [
    1 => [
        'id' => 1,
        'title' => 'Nightfall Station',
        'initial' => 'N',
        'poster_color' => '#8898e8',
        'poster_url' => '',
        'year' => 2026,
        'genre' => 'Sci-Fi',
        'duration_min' => 134,
        'age_rating' => '12+',
        'language' => 'Original with subtitles',
        'language_code' => 'E/d/f',
        'format' => '2D · Dolby Atmos',
        'director' => 'Léa Marchand',
        'cast' => ['Nora Keller', 'Samir Haddad', 'Ines Bürki'],
        'plot' => 'A night-shift engineer at a remote rail outpost discovers that the last train through the valley never arrives at the next station. As the timetable unravels, she has one night to find out where it goes.',
        'price_from' => '18.00', // Adult standard rate from mockup (child standard is CHF 12.00)
        'last_screening' => '14 January 2027',
        'day_offsets' => [0, 1, 2, 3, 4, 5, 6],
        'slots' => [
            ['time' => '14:30', 'hall' => 'Hall 2', 'format' => '2D', 'free_seats' => 112],
            ['time' => '17:45', 'hall' => 'Hall 1', 'format' => '2D · Dolby Atmos', 'free_seats' => 38],
            ['time' => '20:30', 'hall' => 'Hall 1', 'format' => '2D · Dolby Atmos', 'free_seats' => 9],
        ],
    ],
    2 => [
        'id' => 2,
        'title' => 'The Quiet Harbour',
        'initial' => 'T',
        'poster_color' => '#5ec2a4',
        'poster_url' => '',
        'year' => 2026,
        'genre' => 'Drama',
        'duration_min' => 112,
        'age_rating' => '8+',
        'language' => 'Original with subtitles',
        'language_code' => 'E/d/f',
        'format' => '2D',
        'director' => 'Henrik Lind',
        'cast' => ['Clara Moser', 'Jonas Frei', 'Maja Nowak'],
        'plot' => 'When a small ferry route closes for the winter, two estranged siblings return to the harbour town where their father kept his boatyard.',
        'price_from' => '18.00',
        'last_screening' => '20 January 2027',
        'day_offsets' => [0, 1, 2, 4, 5, 6],
        'slots' => [
            ['time' => '15:00', 'hall' => 'Hall 3', 'format' => '2D', 'free_seats' => 64],
            ['time' => '19:15', 'hall' => 'Hall 2', 'format' => '2D', 'free_seats' => 24],
        ],
    ],
    3 => [
        'id' => 3,
        'title' => 'Summer in Ticino',
        'initial' => 'S',
        'poster_color' => '#c8b67a',
        'poster_url' => '',
        'year' => 2026,
        'genre' => 'Comedy',
        'duration_min' => 104,
        'age_rating' => '6+',
        'language' => 'German',
        'language_code' => 'DE',
        'format' => '2D',
        'director' => 'Lukas Weber',
        'cast' => ['Sofia Conti', 'Tim Roth', 'Elena Bernasconi'],
        'plot' => 'A retired orchestra conductor books a quiet lakeside villa in southern Switzerland, only to share the garden with a wedding band rehearsing nonstop.',
        'price_from' => '18.00',
        'last_screening' => '10 January 2027',
        'day_offsets' => [0, 1, 2, 3, 5, 6],
        'slots' => [
            ['time' => '14:00', 'hall' => 'Hall 1', 'format' => '2D', 'free_seats' => 95],
            ['time' => '17:00', 'hall' => 'Hall 3', 'format' => '2D', 'free_seats' => 18],
            ['time' => '20:00', 'hall' => 'Hall 2', 'format' => '2D', 'free_seats' => 6],
        ],
    ],
    4 => [
        'id' => 4,
        'title' => 'Paper Lanterns',
        'initial' => 'P',
        'poster_color' => '#d98f92',
        'poster_url' => '',
        'year' => 2026,
        'genre' => 'Animation',
        'duration_min' => 98,
        'age_rating' => '6+',
        'language' => 'French',
        'language_code' => 'FR',
        'format' => '2D · Dolby Atmos',
        'director' => 'Camille Laurent',
        'cast' => ['Hugo Martin', 'Emma Leroy', 'Nadia Benali'],
        'plot' => 'Every autumn a young papermaker sends glowing lanterns down the river to guide lost birds back home—until one night a lantern carries her into the clouds.',
        'price_from' => '12.00',
        'last_screening' => '24 January 2027',
        'day_offsets' => [0, 1, 2, 3, 4, 5, 6],
        'slots' => [
            ['time' => '13:15', 'hall' => 'Hall 2', 'format' => '2D · Dolby Atmos', 'free_seats' => 72],
            ['time' => '16:00', 'hall' => 'Hall 2', 'format' => '2D · Dolby Atmos', 'free_seats' => 0],
        ],
    ],
    5 => [
        'id' => 5,
        'title' => 'The Last Tram',
        'initial' => 'L',
        'poster_color' => '#9ea6b5',
        'poster_url' => '',
        'year' => 2026,
        'genre' => 'Drama',
        'duration_min' => 121,
        'age_rating' => '12+',
        'language' => 'German',
        'language_code' => 'DE',
        'format' => '2D',
        'director' => 'Tobias Meier',
        'cast' => ['Anna Schmid', 'David Baumann', 'Klara Steiner'],
        'plot' => 'On the final evening before an old city tram line is retired, its longtime driver crosses paths with strangers carrying letters from the past.',
        'price_from' => '18.00',
        'last_screening' => '18 January 2027',
        'day_offsets' => [0, 2, 3, 4, 6],
        'slots' => [
            ['time' => '16:30', 'hall' => 'Hall 3', 'format' => '2D', 'free_seats' => 54],
            ['time' => '20:15', 'hall' => 'Hall 3', 'format' => '2D', 'free_seats' => 15],
        ],
    ],
    6 => [
        'id' => 6,
        'title' => 'Orbit',
        'initial' => 'O',
        'poster_color' => '#79aac7',
        'poster_url' => '',
        'year' => 2026,
        'genre' => 'Documentary',
        'duration_min' => 89,
        'age_rating' => '0+',
        'language' => 'Original with subtitles',
        'language_code' => 'E/d/f',
        'format' => '2D · Dolby Atmos',
        'director' => 'Sonia Alvarez',
        'cast' => ['Dr. Marc Vogel', 'Aisha Patel'],
        'plot' => 'Filmed over three years inside European observatories, Orbit follows the engineers mapping distant exoplanets and listening for faint radio signals.',
        'price_from' => '18.00',
        'last_screening' => '12 January 2027',
        'day_offsets' => [0, 1, 3, 4, 5],
        'slots' => [
            ['time' => '18:30', 'hall' => 'Hall 3', 'format' => '2D · Dolby Atmos', 'free_seats' => 48],
        ],
    ],
    7 => [
        'id' => 7,
        'title' => 'Kilometre Zero',
        'initial' => 'K',
        'poster_color' => '#c78a65',
        'poster_url' => '',
        'year' => 2026,
        'genre' => 'Thriller',
        'duration_min' => 125,
        'age_rating' => '16+',
        'language' => 'French',
        'language_code' => 'FR',
        'format' => '2D · Dolby Atmos',
        'director' => 'Mathieu Girard',
        'cast' => ['Julie Moreau', 'Karim Mansour', 'Paul Favre'],
        'plot' => 'A courier tasked with transporting a locked diplomatic case across an alpine pass realizes the checkpoints along his route no longer appear on any map.',
        'price_from' => '18.00',
        'last_screening' => '22 January 2027',
        'day_offsets' => [0, 1, 2, 4, 5, 6],
        'slots' => [
            ['time' => '18:00', 'hall' => 'Hall 1', 'format' => '2D · Dolby Atmos', 'free_seats' => 33],
            ['time' => '21:00', 'hall' => 'Hall 2', 'format' => '2D · Dolby Atmos', 'free_seats' => 7],
        ],
    ],
    8 => [
        'id' => 8,
        'title' => 'Glasshouse',
        'initial' => 'G',
        'poster_color' => '#9f82c9',
        'poster_url' => '',
        'year' => 2026,
        'genre' => 'Horror',
        'duration_min' => 107,
        'age_rating' => '16+',
        'language' => 'Original with subtitles',
        'language_code' => 'E/d/f',
        'format' => '2D · Dolby Atmos',
        'director' => 'Eva Kovacs',
        'cast' => ['Mila Novak', 'Liam O\'Connor', 'Sarah Frei'],
        'plot' => 'A botanical photographer stays overnight in a Victorian conservatory to capture a rare bloom, only to find the glass doors sealed from the outside.',
        'price_from' => '18.00',
        'last_screening' => '15 January 2027',
        'day_offsets' => [0, 2, 3, 5, 6],
        'slots' => [
            ['time' => '21:30', 'hall' => 'Hall 1', 'format' => '2D · Dolby Atmos', 'free_seats' => 29],
            ['time' => '23:15', 'hall' => 'Hall 3', 'format' => '2D', 'free_seats' => 5],
        ],
    ],
];

function get_unique_genres(array $movies): array
{
    $genres = array_values(array_unique(array_column($movies, 'genre')));
    sort($genres);
    return $genres;
}

function get_showtimes_for_movie_and_day(array $movie, array $day): array
{
    if (!in_array($day['offset'], $movie['day_offsets'], true)) {
        return [];
    }

    $result = [];
    foreach ($movie['slots'] as $index => $slot) {
        // Generate deterministic showtime IDs (1000+ series) for linking to seat_selection.php
        $showtimeId = ($movie['id'] * 1000) + ($day['offset'] * 10) + ($index + 1);

        // Slightly shift availability on later days so switching tabs feels realistic
        $freeSeats = $slot['free_seats'];
        if ($freeSeats > 0 && $day['offset'] > 0) {
            $freeSeats = max(4, $freeSeats + ($day['offset'] * 7) % 25);
        }

        $result[] = [
            'showtime_id' => $showtimeId,
            'date' => $day['value'],
            'time' => $slot['time'],
            'hall' => $slot['hall'],
            'format' => $slot['format'],
            'language_code' => $movie['language_code'],
            'free_seats' => $freeSeats,
        ];
    }

    return $result;
}

function get_filtered_movies_for_day(
    array $movies,
    array $day,
    string $search = '',
    string $genre = '',
    string $language = ''
): array {
    $filtered = [];

    foreach ($movies as $movie) {
        $showtimes = get_showtimes_for_movie_and_day($movie, $day);
        if (empty($showtimes)) {
            continue;
        }
        if ($genre !== '' && $movie['genre'] !== $genre) {
            continue;
        }
        if ($language !== '' && $movie['language'] !== $language) {
            continue;
        }
        if ($search !== '') {
            $searchable = $movie['title'] . ' ' . $movie['director'] . ' ' . implode(' ', $movie['cast']);
            if (!text_contains($searchable, $search)) {
                continue;
            }
        }

        $movie['day_showtimes'] = $showtimes;
        $filtered[] = $movie;
    }

    return $filtered;
}