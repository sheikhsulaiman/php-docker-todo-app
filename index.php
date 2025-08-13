<?php
require_once 'config/database.php';

// Redirect to dashboard if user is logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$pageTitle = 'Welcome - Todo App';
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="text-center mb-5">
            <h1 class="display-4 text-primary">
                <i class="fas fa-tasks me-3"></i>Welcome to Todo App
            </h1>
            <p class="lead">Organize your tasks and boost your productivity!</p>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-list-check fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Manage Tasks</h5>
                        <p class="card-text">Create, update, and organize your daily tasks efficiently.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Secure & Private</h5>
                        <p class="card-text">Your tasks are protected with email and password authentication.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <h3>Get Started</h3>
            <div class="d-grid gap-2 d-md-block">
                <a href="register.php" class="btn btn-primary btn-lg me-3">
                    <i class="fas fa-user-plus me-2"></i>Create Account
                </a>
                <a href="login.php" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>