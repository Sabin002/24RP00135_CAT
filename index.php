<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <div class="hero-section text-center mb-5">
        <h1 class="display-4 text-primary">Welcome to RP Karongi Library</h1>
        <p class="lead">Digital Library Management System</p>
        <?php if(!isset($_SESSION['user_id'])): ?>
        <a href="register.php" class="btn btn-primary btn-lg me-2">Get Started</a>
        <a href="login.php" class="btn btn-outline-primary btn-lg">Login</a>
        <?php endif; ?>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100 feature-card">
                <div class="card-body text-center">
                    <h5 class="card-title">Easy Registration</h5>
                    <p class="card-text">Register with your student ID and start borrowing books immediately.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 feature-card">
                <div class="card-body text-center">
                    <h5 class="card-title">Browse Books</h5>
                    <p class="card-text">Search and filter through our extensive collection of books.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 feature-card">
                <div class="card-body text-center">
                    <h5 class="card-title">Track Borrowing</h5>
                    <p class="card-text">Monitor your borrowed books and return dates from your dashboard.</p>
                </div>
            </div>
        </div>
    </div>

    <section id="contact" class="mt-5">
        <h2 class="text-center mb-4">Contact Us</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form>
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>