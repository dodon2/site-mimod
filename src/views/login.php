<section class="auth-form">
    <h1 class="neon-text">Login</h1>
    <?php if (isset($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <form action="/login" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn-generate">LOGIN</button>
    </form>
    <p>Don't have an account? <a href="/register">Register</a></p>
</section>
