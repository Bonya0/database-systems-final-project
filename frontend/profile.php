<?php
// =========================================================
// profile.php - the user's profile and settings page
//
// There is no database yet. The user's data is kept in the
// PHP session ($_SESSION), so changes are remembered while the
// browser is open. Later, the session is replaced by SQL
// queries to the database (see the "Later:" comments).
// =========================================================

session_start();


// ---------- 1. Get the user's data ----------

// Later: SELECT * FROM user WHERE user_id = ?
if (!isset($_SESSION['user'])) {
    // Test data, used the first time the page is opened
    $_SESSION['user'] = [
        'first_name' => 'Manuel',
        'last_name'  => 'J.',
        'email'      => 'm.jaeckle@example.ch',
        'mobile'     => '+41 79 000 00 00',
        'language'   => 'English',
        'seating'    => 'Middle rows',
        'reminder'   => true,
        'weekly'     => false,
        'specials'   => false,
    ];
}
$user = $_SESSION['user'];


// ---------- 2. Which tab is open? ('profile' or 'settings') ----------

$tab = 'profile';
if (isset($_GET['tab']) && $_GET['tab'] === 'settings') {
    $tab = 'settings';
}

$message = '';   // green text after saving
$error   = '';   // red text if something is wrong


// ---------- 3. The user pressed a "Save" button ----------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- Save profile ---
    if ($_POST['action'] === 'save_profile') {
        $first_name = trim($_POST['first_name']);
        $last_name  = trim($_POST['last_name']);
        $email      = trim($_POST['email']);

        // Check the input before saving
        if ($first_name === '' || $last_name === '') {
            $error = 'Please enter your first and last name.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            // Later: UPDATE user SET first_name = ?, last_name = ?, email = ?,
            //        mobile = ?, language = ?, seating = ? WHERE user_id = ?
            $user['first_name'] = $first_name;
            $user['last_name']  = $last_name;
            $user['email']      = $email;
            $user['mobile']     = trim($_POST['mobile']);
            $user['language']   = $_POST['language'];
            $user['seating']    = $_POST['seating'];
            $_SESSION['user'] = $user;
            $message = 'Profile saved.';
        }
    }

    // --- Save settings ---
    if ($_POST['action'] === 'save_settings') {
        // A checkbox is only sent with the form when it is ticked,
        // so isset() tells us if it is on or off.
        // Later: UPDATE user SET reminder = ?, weekly = ?, specials = ? WHERE user_id = ?
        $user['reminder'] = isset($_POST['reminder']);
        $user['weekly']   = isset($_POST['weekly']);
        $user['specials'] = isset($_POST['specials']);
        $_SESSION['user'] = $user;
        $tab = 'settings';
        $message = 'Settings saved.';
    }
}


// ---------- Small helpers used in the HTML below ----------

// Makes text safe to put in HTML (so a name like <script> is shown as text, not run)
function e($text) {
    return htmlspecialchars($text);
}

// Returns 'selected' if this option is the user's current choice
function selected($current, $option) {
    return $current === $option ? 'selected' : '';
}

// Returns 'checked' if the setting is on
function checked($isOn) {
    return $isOn ? 'checked' : '';
}

$initials = mb_substr($user['first_name'], 0, 1) . mb_substr($user['last_name'], 0, 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile - Lumen Cinema</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- ========== Top bar ========== -->
  <header>
    <a href="#" class="logo"><span class="logo-box"></span>Lumen Cinema</a>
    <nav>
      <a href="#">Movies</a>
      <a href="#">My bookings</a>
      <span class="avatar"><?= e($initials) ?></span>
    </nav>
  </header>

  <main class="profile-page">

    <!-- ========== Menu on the left ========== -->
    <div>
      <h1>Account</h1>
      <a href="profile.php?tab=profile"  class="menu-button <?= $tab === 'profile'  ? 'active' : '' ?>">Profile</a>
      <a href="profile.php?tab=settings" class="menu-button <?= $tab === 'settings' ? 'active' : '' ?>">Settings</a>
    </div>

    <div class="content">

      <!-- Messages after saving -->
      <?php if ($message !== ''): ?>
        <p class="message"><?= e($message) ?></p>
      <?php endif; ?>
      <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
      <?php endif; ?>


      <?php if ($tab === 'profile'): ?>
      <!-- ========== Tab 1: Profile ========== -->
      <form class="card" method="post" action="profile.php?tab=profile">
        <h2>Profile</h2>
        <input type="hidden" name="action" value="save_profile">

        <div class="two-columns">
          <div>
            <label for="first_name">First name</label>
            <input type="text" id="first_name" name="first_name" value="<?= e($user['first_name']) ?>">
          </div>
          <div>
            <label for="last_name">Last name</label>
            <input type="text" id="last_name" name="last_name" value="<?= e($user['last_name']) ?>">
          </div>
          <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($user['email']) ?>">
          </div>
          <div>
            <label for="mobile">Mobile</label>
            <input type="tel" id="mobile" name="mobile" value="<?= e($user['mobile']) ?>">
          </div>
          <div>
            <label for="language">Language</label>
            <select id="language" name="language">
              <option <?= selected($user['language'], 'English') ?>>English</option>
              <option <?= selected($user['language'], 'German') ?>>German</option>
              <option <?= selected($user['language'], 'French') ?>>French</option>
            </select>
          </div>
          <div>
            <label for="seating">Preferred seating</label>
            <select id="seating" name="seating">
              <option <?= selected($user['seating'], 'No preference') ?>>No preference</option>
              <option <?= selected($user['seating'], 'Front rows') ?>>Front rows</option>
              <option <?= selected($user['seating'], 'Middle rows') ?>>Middle rows</option>
              <option <?= selected($user['seating'], 'Back rows') ?>>Back rows</option>
            </select>
          </div>
        </div>

        <br>
        <button type="submit" class="button button-yellow">Save changes</button>
        <!-- "Discard" just opens the page again, so the saved values are shown -->
        <a href="profile.php?tab=profile" class="button">Discard</a>
      </form>
      <?php endif; ?>


      <?php if ($tab === 'settings'): ?>
      <!-- ========== Tab 2: Settings ========== -->
      <form class="card" method="post" action="profile.php?tab=settings">
        <h2>Notifications</h2>
        <input type="hidden" name="action" value="save_settings">

        <div class="setting-row">
          <label for="confirmations">
            Booking confirmations<br>
            <span class="small-text">Email with tickets after every purchase (always on)</span>
          </label>
          <!-- "disabled" = the user cannot turn this one off -->
          <input type="checkbox" id="confirmations" checked disabled>
        </div>

        <div class="setting-row">
          <label for="reminder">
            Reminder before the show<br>
            <span class="small-text">Push or SMS, 2 hours before</span>
          </label>
          <input type="checkbox" id="reminder" name="reminder" <?= checked($user['reminder']) ?>>
        </div>

        <div class="setting-row">
          <label for="weekly">
            Weekly programme<br>
            <span class="small-text">New releases and previews, every Thursday</span>
          </label>
          <input type="checkbox" id="weekly" name="weekly" <?= checked($user['weekly']) ?>>
        </div>

        <div class="setting-row">
          <label for="specials">
            Price drops and specials<br>
            <span class="small-text">Only for movies on your watchlist</span>
          </label>
          <input type="checkbox" id="specials" name="specials" <?= checked($user['specials']) ?>>
        </div>

        <br>
        <button type="submit" class="button button-yellow">Save settings</button>
      </form>

      <br>
      <div class="card">
        <h2>Password</h2>
        <p class="small-text">Forgot your password or want a new one? We'll send you a reset link by email.</p>
        <!-- Takes the user to the reset password page -->
        <a href="reset-password.php" class="button button-yellow">Reset password</a>
      </div>
      <?php endif; ?>

    </div>
  </main>

  <!-- ========== Bottom bar ========== -->
  <footer>
    <span>Lumen Cinema · Zürich</span>
    <span><a href="#">Imprint</a> · <a href="#">Privacy</a> · <a href="#">Terms</a></span>
  </footer>

</body>
</html>
