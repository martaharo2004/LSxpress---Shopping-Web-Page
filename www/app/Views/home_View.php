<!--Extending from 'base' layout file. For avoid repeating common elements trough pages-->
<?= $this->extend('base') ?>

<!--CSS file that is applied to this view exclusively-->
<?= $this->section('css') ?>
    <link rel="stylesheet" href="/CSS/home_styles.css">
<?= $this->endSection() ?>

<!--Main content of the page that is exclusive for this view-->
<?= $this->section('content') ?>

    <!--Main container for the elements of the homepage-->
    <div class="all-container">
        <h1><?= esc($welcome_message) ?></h1>

        <!--Container in which the buttons are stored changes if the user is signed in or not-->
        <div class="button-container">
            <!--Default button for all users to go to search page-->
            <button onclick="window.location.href='<?= site_url('/search') ?>'">Go to Search</button>

            <!--Buttons rendered if the user is signed in-->
            <?php if ($home_Buttons === 'user_signedIn'): ?>
                <button onclick="window.location.href='<?= site_url('/sign-in/logout') ?>'">Sign Out</button>
            <!--Buttons rendered if the user is not signed in-->
            <?php else: ?>
                <button onclick="window.location.href='<?= site_url('/sign-up') ?>'">Sign Up</button>
                <button onclick="window.location.href='<?= site_url('/sign-in') ?>'">Sign In</button>
            <?php endif; ?>
        </div>

        <!--Container that stores a friendly welcome image to the user, it changes if the user is signed in or not-->
        <div class="image-container">
            <img src="<?= esc($image_dragon) ?>" alt="Dragon image welcome"
        </div>
    </div>

<?= $this->endSection() ?>