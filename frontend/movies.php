<?php
require_once __DIR__ . '/movies_data.php';

$days = get_upcoming_days(7);
$selectedDay = get_day_by_value($days, $_GET['date'] ?? $days[0]['value']);

$search = trim($_GET['q'] ?? '');
$genreFilter = $_GET['genre'] ?? '';
$langFilter = $_GET['language'] ?? '';

$genres = get_unique_genres($MOVIES);
$languages = ['Original with subtitles', 'German', 'French'];

$filteredMovies = get_filtered_movies_for_day($MOVIES, $selectedDay, $search, $genreFilter, $langFilter);
$movieCount = count($filteredMovies);
$hasFilters = ($search !== '' || $genreFilter !== '' || $langFilter !== '');

// Preserve active search/filter params when switching days
function build_day_url(string $dateValue, string $search, string $genre, string $language): string
{
    $params = ['date' => $dateValue];
    if ($search !== '') $params['q'] = $search;
    if ($genre !== '') $params['genre'] = $genre;
    if ($language !== '') $params['language'] = $language;
    return 'movies.php?' . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Movies — Lumen Cinema</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/movies.css">
</head>
<body>

  <header>
    <a href="movies.php" class="logo">
      <span class="logo-box" aria-hidden="true"></span>
      <span>Lumen Cinema</span>
    </a>
    <nav aria-label="Main navigation">
      <a href="movies.php" class="nav-active" aria-current="page">Movies</a>
      <a href="profile.php">My bookings</a>
      <a href="#" title="Login page coming soon">Sign in</a>
    </nav>
  </header>

  <main class="page-container">
    <div class="page-heading">
      <h1>Now showing</h1>
      <p class="page-subtitle">Pick a movie or jump straight into a showtime.</p>
    </div>

    <!-- Search & Filters (FR-03, FR-04) -->
    <form method="GET" action="movies.php" class="filter-bar" role="search">
      <input type="hidden" name="date" value="<?= escape($selectedDay['value']) ?>">

      <div class="filter-search">
        <label for="search-q" class="sr-only">Search by title, actor, or director</label>
        <input
          type="text"
          id="search-q"
          name="q"
          value="<?= escape($search) ?>"
          placeholder="Search title, actor, director"
        >
      </div>

      <div>
        <label for="genre-filter" class="sr-only">Filter by genre</label>
        <select id="genre-filter" name="genre" onchange="this.form.submit()">
          <option value="">All genres</option>
          <?php foreach ($genres as $g): ?>
            <option value="<?= escape($g) ?>" <?= $genreFilter === $g ? 'selected' : '' ?>>
              <?= escape($g) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <label for="language-filter" class="sr-only">Filter by language version</label>
        <select id="language-filter" name="language" onchange="this.form.submit()">
          <option value="">Any language</option>
          <?php foreach ($languages as $lang): ?>
            <option value="<?= escape($lang) ?>" <?= $langFilter === $lang ? 'selected' : '' ?>>
              <?= escape($lang) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="button button-yellow">Search</button>
      <a href="movies.php?date=<?= escape($selectedDay['value']) ?>" class="button">Reset</a>
    </form>

    <!-- Day Switcher: Today + next 6 days (FR-02) -->
    <div class="day-row">
      <span class="day-row-label">Date</span>
      <nav class="day-tabs" aria-label="Select screening day">
        <?php foreach ($days as $day): ?>
          <?php $isActive = ($day['value'] === $selectedDay['value']); ?>
          <a
            href="<?= escape(build_day_url($day['value'], $search, $genreFilter, $langFilter)) ?>"
            class="day-pill <?= $isActive ? 'active' : '' ?>"
            <?= $isActive ? 'aria-current="page"' : '' ?>
          >
            <?= escape($day['label']) ?>
          </a>
        <?php endforeach; ?>
      </nav>
    </div>

    <p class="result-count">
      <?= escape($selectedDay['label']) ?> · <?= $movieCount ?> <?= $movieCount === 1 ? 'movie' : 'movies' ?>
      <?php if ($hasFilters): ?>
        · <a href="movies.php?date=<?= escape($selectedDay['value']) ?>">Clear filters</a>
      <?php endif; ?>
    </p>

    <!-- Movie Grid (FR-01, FR-05) -->
    <?php if ($movieCount === 0): ?>
      <div class="empty-state">
        <p>No movies match your search or selected filters on <?= escape($selectedDay['label']) ?>.</p>
        <a href="movies.php?date=<?= escape($selectedDay['value']) ?>" class="button button-yellow">Reset filters</a>
      </div>
    <?php else: ?>
      <section class="movie-grid" aria-label="Movies showing on <?= escape($selectedDay['full']) ?>">
        <?php foreach ($filteredMovies as $movie): ?>
          <?php $detailUrl = 'movie_detail.php?movie_id=' . (int)$movie['id'] . '&date=' . urlencode($selectedDay['value']); ?>
          <article class="movie-card">
            <a href="<?= escape($detailUrl) ?>" class="poster-link" aria-label="View details for <?= escape($movie['title']) ?>">
              <div class="poster-box" style="background-color: <?= escape($movie['poster_color']) ?>;">
                <?php if ($movie['poster_url'] !== ''): ?>
                  <img src="<?= escape($movie['poster_url']) ?>" alt="<?= escape($movie['title']) ?> poster">
                <?php else: ?>
                  <span class="poster-initial" aria-hidden="true"><?= escape($movie['initial']) ?></span>
                <?php endif; ?>
              </div>
            </a>

            <div class="movie-card-body">
              <h2 class="movie-card-title">
                <a href="<?= escape($detailUrl) ?>"><?= escape($movie['title']) ?></a>
              </h2>
              <p class="movie-meta">
                <?= escape($movie['genre']) ?> ·
                <?= escape(format_duration_short((int)$movie['duration_min'])) ?> ·
                <?= escape($movie['age_rating']) ?> ·
                <?= escape($movie['language_code']) ?>
              </p>

              <!-- Direct link to seat selection (FR-05) -->
              <div class="showtime-pills" aria-label="Showtimes for <?= escape($movie['title']) ?>">
                <?php foreach ($movie['day_showtimes'] as $slot): ?>
                  <?php if ($slot['free_seats'] > 0): ?>
                    <a
                      href="seat_selection.php?showtime_id=<?= (int)$slot['showtime_id'] ?>"
                      class="showtime-pill"
                      aria-label="<?= escape($movie['title']) ?> at <?= escape($slot['time']) ?>, select seats"
                    >
                      <?= escape($slot['time']) ?>
                    </a>
                  <?php else: ?>
                    <span class="showtime-pill sold-out" title="Sold out">
                      <?= escape($slot['time']) ?> (Full)
                    </span>
                  <?php endif; ?>
                <?php endforeach; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </section>

      <p class="programme-note">Showtimes link directly to seat selection.</p>
    <?php endif; ?>
  </main>

  <footer>
    <span>Lumen Cinema · Zürich</span>
    <span>
      <a href="#">Imprint</a> ·
      <a href="#">Privacy</a> ·
      <a href="#">Terms</a>
    </span>
  </footer>

</body>
</html>