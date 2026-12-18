<?php
require_once __DIR__ . '/movies_data.php';

$days = get_upcoming_days(7);
$selectedDay = get_day_by_value($days, $_GET['date'] ?? $days[0]['value']);

$movieId = isset($_GET['movie_id']) ? (int)$_GET['movie_id'] : 1;
$movie = $MOVIES[$movieId] ?? null;
$showtimes = $movie ? get_showtimes_for_movie_and_day($movie, $selectedDay) : [];

$lowSeatThreshold = 10; // Highlight shows with 10 or fewer seats remaining
$mediumSeatThreshold = 40;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $movie ? escape($movie['title']) . ' — Lumen Cinema' : 'Movie not found — Lumen Cinema' ?></title>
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
      <a href="movies.php" class="nav-active">Movies</a>
      <a href="profile.php">My bookings</a>
      <a href="#" title="Login page coming soon">Sign in</a>
    </nav>
  </header>

  <main class="page-container">
    <?php if (!$movie): ?>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="movies.php">Movies</a> / <span>Not found</span>
      </nav>
      <div class="empty-state">
        <h1>Movie not found</h1>
        <p>We could not find that movie in the current programme.</p>
        <a href="movies.php" class="button button-yellow">Back to movies</a>
      </div>
    <?php else: ?>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="movies.php?date=<?= escape($selectedDay['value']) ?>">Movies</a> /
        <span><?= escape($movie['title']) ?></span>
      </nav>

      <!-- Movie Hero & Metadata (FR-06) -->
      <section class="detail-hero">
        <div class="poster-box detail-poster" style="background-color: <?= escape($movie['poster_color']) ?>;">
          <?php if ($movie['poster_url'] !== ''): ?>
            <img src="<?= escape($movie['poster_url']) ?>" alt="<?= escape($movie['title']) ?> poster">
          <?php else: ?>
            <span class="poster-initial" aria-hidden="true"><?= escape($movie['initial']) ?></span>
          <?php endif; ?>
        </div>

        <div>
          <div class="detail-badges">
            <span class="meta-badge"><?= escape($movie['genre']) ?></span>
            <span class="meta-badge"><?= escape($movie['age_rating']) ?></span>
            <span class="meta-badge"><?= escape($movie['language_code']) ?></span>
          </div>

          <h1 class="detail-title"><?= escape($movie['title']) ?></h1>
          <p class="detail-subtitle">
            <?= (int)$movie['year'] ?> ·
            <?= escape(format_duration_long((int)$movie['duration_min'])) ?> ·
            Directed by <?= escape($movie['director']) ?>
          </p>

          <p class="detail-plot"><?= escape($movie['plot']) ?></p>

          <dl class="detail-facts">
            <div class="fact-item">
              <dt>Cast</dt>
              <dd><?= escape(implode(', ', $movie['cast'])) ?></dd>
            </div>
            <div class="fact-item">
              <dt>Format</dt>
              <dd><?= escape($movie['format']) ?></dd>
            </div>
            <div class="fact-item">
              <dt>Language</dt>
              <dd><?= escape($movie['language']) ?> (<?= escape($movie['language_code']) ?>)</dd>
            </div>
            <div class="fact-item">
              <dt>Price from</dt>
              <dd>CHF <?= escape($movie['price_from']) ?></dd>
            </div>
            <div class="fact-item">
              <dt>Running until</dt>
              <dd><?= escape($movie['last_screening']) ?></dd>
            </div>
          </dl>

          <a href="#showtimes" class="button button-yellow">Choose a showtime</a>
        </div>
      </section>

      <!-- Showtimes Grouped by Selected Day (FR-07) -->
      <section id="showtimes" class="showtimes-section">
        <h2>Showtimes</h2>

        <div class="day-row">
          <nav class="day-tabs" aria-label="Select showtime day">
            <?php foreach ($days as $day): ?>
              <?php $isActive = ($day['value'] === $selectedDay['value']); ?>
              <a
                href="movie_detail.php?movie_id=<?= (int)$movie['id'] ?>&date=<?= escape($day['value']) ?>#showtimes"
                class="day-pill <?= $isActive ? 'active' : '' ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>
              >
                <?= escape($day['label']) ?>
              </a>
            <?php endforeach; ?>
          </nav>
        </div>

        <?php if (empty($showtimes)): ?>
          <div class="empty-state">
            <p>No screenings scheduled for <?= escape($movie['title']) ?> on <?= escape($selectedDay['full']) ?>.</p>
            <a href="movies.php?date=<?= escape($selectedDay['value']) ?>" class="button">Browse all movies that day</a>
          </div>
        <?php else: ?>
          <ul class="showtime-list">
            <?php foreach ($showtimes as $slot): ?>
              <?php
              $free = (int)$slot['free_seats'];
              $isSoldOut = ($free === 0);
              $isLow = (!$isSoldOut && $free <= $lowSeatThreshold);
              $isMedium = (!$isSoldOut && !$isLow && $free <= $mediumSeatThreshold);
              ?>
              <li class="showtime-row <?= $isLow ? 'is-low' : '' ?>">
                <span class="slot-time"><?= escape($slot['time']) ?></span>

                <div>
                  <div class="slot-hall"><?= escape($slot['hall']) ?></div>
                  <div class="slot-format">
                    <?= escape($slot['format']) ?> · <?= escape($slot['language_code']) ?>
                  </div>
                </div>

                <div>
                  <?php if ($isSoldOut): ?>
                    <span class="seats-status seats-soldout">Sold out</span>
                  <?php elseif ($isLow): ?>
                    <span class="seats-status seats-low">Low availability · <?= $free ?> left</span>
                  <?php elseif ($isMedium): ?>
                    <span class="seats-status seats-medium"><?= $free ?> seats left</span>
                  <?php else: ?>
                    <span class="seats-status seats-available"><?= $free ?> seats left</span>
                  <?php endif; ?>
                </div>

                <?php if ($isSoldOut): ?>
                  <button type="button" class="button button-disabled" disabled>Full</button>
                <?php else: ?>
                  <a
                    href="seat_selection.php?showtime_id=<?= (int)$slot['showtime_id'] ?>"
                    class="button button-outline-yellow"
                  >
                    Select seats
                  </a>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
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