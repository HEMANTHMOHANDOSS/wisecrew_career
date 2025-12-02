<?php
require_once __DIR__ . '/../includes/header.php';

if (isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/pages/candidate-dashboard.php');
    exit;
}
?>

<main class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto mt-12">
        <div class="glass-effect p-8 fade-in">
            <h1 class="text-3xl font-bold mb-8 text-center">Candidate Portal</h1>

            <div id="auth-tabs" class="flex gap-4 mb-6 border-b border-white/20">
                <button class="tab-btn active pb-3 px-4 border-b-2 border-blue-500" data-tab="login">Login</button>
                <button class="tab-btn pb-3 px-4" data-tab="register">Register</button>
            </div>

            <!-- Login Form -->
            <form id="login-form" class="tab-content active" method="POST" action="<?php echo BASE_URL; ?>/api/auth-login.php">
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Email</label>
                    <input type="email" name="email" class="form-input" placeholder="your@email.com" required>
                </div>
                <div class="mb-6">
                    <label class="block font-semibold mb-2">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>
                <button type="submit" class="glass-button primary w-full py-3 font-semibold">Login</button>
                <p class="text-center mt-4 opacity-75"><a href="#" class="text-blue-500 hover:underline">Forgot password?</a></p>
            </form>

            <!-- Register Form -->
            <form id="register-form" class="tab-content" method="POST" action="<?php echo BASE_URL; ?>/api/auth-register.php">
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Full Name</label>
                    <input type="text" name="full_name" class="form-input" placeholder="John Doe" required>
                </div>
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Email</label>
                    <input type="email" name="email" class="form-input" placeholder="your@email.com" required>
                </div>
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>
                <div class="mb-6">
                    <label class="block font-semibold mb-2">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-input" placeholder="••••••••" required>
                </div>
                <button type="submit" class="glass-button primary w-full py-3 font-semibold">Create Account</button>
            </form>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tabName = this.getAttribute('data-tab');

            tabButtons.forEach(btn => {
                btn.classList.remove('active', 'border-b-2', 'border-blue-500');
            });

            tabContents.forEach(content => {
                content.classList.remove('active');
            });

            this.classList.add('active', 'border-b-2', 'border-blue-500');
            document.getElementById(tabName + '-form').classList.add('active');
        });
    });

    document.getElementById('login-form').addEventListener('submit', handleAuthSubmit);
    document.getElementById('register-form').addEventListener('submit', handleAuthSubmit);
});

function handleAuthSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            setTimeout(() => {
                window.location.href = '<?php echo BASE_URL; ?>/pages/candidate-dashboard.php';
            }, 1500);
        } else {
            showAlert(data.message, 'error');
        }
    })
    .catch(error => {
        showAlert('An error occurred. Please try again.', 'error');
    });
}
</script>

<style>
.tab-btn {
    position: relative;
    background: none;
    border: none;
    cursor: pointer;
    color: var(--text-dark);
    font-weight: 600;
    transition: all 0.3s ease;
    opacity: 0.6;
}

.tab-btn.active {
    opacity: 1;
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
    animation: fadeIn 0.3s ease;
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
