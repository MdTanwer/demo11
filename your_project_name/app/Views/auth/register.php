<?= $this->extend('layout/auth') ?>

<?= $this->section('content') ?>
<div class="auth-card">
    <!-- Header -->
    <div class="auth-header text-center mb-4">
        <h2 class="fw-bold">Create Account</h2>
        <p class="text-muted">Join our community today</p>
    </div>

    <!-- Body -->
    <div class="auth-body">
        <!-- Display Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Registration Form -->
        <?= form_open(base_url('register'), ['id' => 'registerForm', 'class' => 'needs-validation', 'novalidate' => '']); ?>
            <?= csrf_field() ?>
            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input 
                        type="text" 
                        class="form-control <?= session('errors.name') ? 'is-invalid' : '' ?>" 
                        id="name" 
                        name="name" 
                        value="<?= old('name') ?>"
                        required
                        minlength="3"
                        maxlength="100"
                        pattern="^[a-zA-Z0-9_ ]+$"
                    >
                </div>
              
                <?php if (session('errors.name')): ?>
                    <div class="invalid-feedback d-block">
                        <?= session('errors.name') ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input 
                        type="email" 
                        class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>" 
                        id="email" 
                        name="email" 
                        value="<?= old('email') ?>"
                        required
                    >
                </div>
                <?php if (session('errors.email')): ?>
                    <div class="invalid-feedback d-block">
                        <?= session('errors.email') ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input 
                        type="password" 
                        class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>" 
                        id="password" 
                        name="password" 
                        required
                        minlength="8"
                    >
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password','togglePasswordIcon')">
                        <i class="fas fa-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
                <?php if (session('errors.password')): ?>
                    <div class="invalid-feedback d-block">
                        <?= session('errors.password') ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Submit Button -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-auth">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </div>
        <?= form_close() ?>

        <!-- Footer -->
        <div class="auth-footer">
            Already have an account? <a href="<?= base_url('formlogin') ?>">Login here</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Toggle password visibility
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }

    // Bootstrap validation
    (function () {
        'use strict';
        const form = document.getElementById('registerForm');
        
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            
            if (!form.checkValidity()) {
                event.stopPropagation();
                form.classList.add('was-validated');
            } else {
                // Submit the form if valid
                form.submit();
            }
        }, false);
        
        // Validate on input for better UX
        form.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('input', function() {
                if (input.checkValidity()) {
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid');
                } else {
                    input.classList.remove('is-valid');
                    input.classList.add('is-invalid');
                }
            });
        });
    })();
</script>
<?= $this->endSection() ?>
