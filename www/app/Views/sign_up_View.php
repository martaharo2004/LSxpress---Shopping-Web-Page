<!DOCTYPE html>
<html>
<head>
    <!--Title and Styles for the page-->
    <title>Sign Up</title>
    <link rel="stylesheet" href="/CSS/main_register.css">
</head>
<body>

<!--Form where the user will introduce their data-->
<form action="<?= site_url('/sign-up') ?>" method="post">
    <!--CSRF protection-->
    <?= csrf_field() ?>

    <!--Email field-->
    <label for="email">Email:</label>
    <input type="text" name="email" value="<?= set_value('email') ?>">
    <?= \Config\Services::validation()->showError('email') ?>

    <br><br>

    <!--Password field-->
    <label for="password">Password:</label>
    <input type="password" name="password" value="">
    <?= \Config\Services::validation()->showError('password') ?>

    <br><br>

    <!--Password confirmation field-->
    <label for="password_Repeated">Repeat Password:</label>
    <input type="password" name="password_Repeated" value="">
    <?= \Config\Services::validation()->showError('password_Repeated') ?>

    <br><br>

    <!--Money field-->
    <label for="money">Money:</label>
    <input type="text" name="money" value="<?= set_value('money') ?>">
    <?= \Config\Services::validation()->showError('money') ?>

    <br><br>

    <!--Button to send the form-->
    <input type="submit" value="Submit">

    <!--Link to access sign in page-->
    <p class="signin-link">
        Already have an account?
        <a href="<?= site_url('/sign-in') ?>">Sign in here</a>
    </p>
</form>

</body>
</html>
