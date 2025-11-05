<?php
include 'includes/config.php';
include 'includes/auth.php'; // This will check if user is logged in
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <h2>Student Dashboard</h2>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>My Borrowed Books</h5>
                </div>
                <div class="card-body">
                    <?php
                    $stmt = $pdo->prepare("
                        SELECT b.title, b.author, bb.borrow_date, bb.return_date, bb.status 
                        FROM borrowed_books bb 
                        JOIN books b ON bb.book_id = b.book_id 
                        WHERE bb.student_id = ? AND bb.status = 'borrowed'
                    ");
                    $stmt->execute([$_SESSION['user_id']]);
                    $borrowed_books = $stmt->fetchAll();
                    
                    if(empty($borrowed_books)): ?>
                        <p>You haven't borrowed any books yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Borrow Date</th>
                                        <th>Expected Return</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($borrowed_books as $book): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($book['title']); ?></td>
                                        <td><?php echo htmlspecialchars($book['author']); ?></td>
                                        <td><?php echo $book['borrow_date']; ?></td>
                                        <td><?php echo $book['return_date']; ?></td>
                                        <td><span class="badge bg-warning"><?php echo $book['status']; ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5>Quick Actions</h5>
                    <a href="books.php" class="btn btn-primary w-100 mb-2">Browse Books</a>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="admin/dashboard.php" class="btn btn-success w-100 mb-2">Admin Panel</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>