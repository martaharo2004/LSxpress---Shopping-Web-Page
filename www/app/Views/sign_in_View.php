<!DOCTYPE html>
<html>
<head>
    <!--Title and Styles for the page-->
    <title>Sign In</title>
    <link rel="stylesheet" href="/CSS/main_register.css">
</head>
<body>

<!--Configuration for flash messages if the web triggers them-->
<?php $session = session(); ?>
<?php if ($session->getFlashdata('error')): ?>
    <script>
        window.onload = function() {
            alert("<?= $session->getFlashdata('error') ?>");
        };
    </script>
<?php endif; ?>

<!--Form where the user will introduce their data-->
<form action="<?= site_url('/sign-in') ?>" method="post">
    <!--CSRF protection-->
    <?= csrf_field() ?>

    <!--Email field-->
    <label for="email">Email:</label>
    <input type="text" name="email" value="<?= set_value('email') ?>">
    <?= \Config\Services::validation()->showError('email') ?>

    <br><br>

    <!--Password field-->
    <label for="password">Password:</label>
    <input type="password" name="password" value="<?= set_value('password') ?>">
    <?= \Config\Services::validation()->showError('password') ?>

    <br><br>

    <!--Button to send the form-->
    <input type="submit" value="Submit">

    <!--Link to access sign up page-->
    <p class="signup-link">
        Do not have an account?
        <a href="<?= site_url('/sign-up') ?>">Sign up here</a>
    </p>
</form>

</body>
</html>
