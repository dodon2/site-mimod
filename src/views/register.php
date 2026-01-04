<section class="auth-form">
    <h1 class="neon-text">Register</h1>
    <form action="/register" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn-generate">REGISTER</button>
    </form>
    <p>Already have an account? <a href="/login">Login</a></p>
</section>
