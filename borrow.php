<?php
include 'includes/config.php';
include 'includes/auth.php';

if(!isset($_GET['book_id'])) {
    header("Location: books.php");
    exit();
}

$book_id = $_GET['book_id'];

// Check if book exists and is available
$stmt = $pdo->prepare("SELECT * FROM books WHERE book_id = ? AND availability_status = 'available'");
$stmt->execute([$book_id]);
$book = $stmt->fetch();

if(!$book) {
    $_SESSION['error'] = "Book not available for borrowing";
    header("Location: books.php");
    exit();
}

// Process borrowing
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $borrow_date = date('Y-m-d');
    $return_date = date('Y-m-d', strtotime('+14 days')); // 2 weeks borrowing period
    
    try {
        $pdo->beginTransaction();
        
        // Insert into borrowed_books
        $stmt = $pdo->prepare("INSERT INTO borrowed_books (student_id, book_id, borrow_date, return_date) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $book_id, $borrow_date, $return_date]);
        
        // Update book availability
        $stmt = $pdo->prepare("UPDATE books SET availability_status = 'borrowed' WHERE book_id = ?");
        $stmt->execute([$book_id]);
        
        $pdo->commit();
        
        $_SESSION['success'] = "Book borrowed successfully! Return date: " . $return_date;
        header("Location: dashboard.php");
        exit();
        
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Error borrowing book: " . $e->getMessage();
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">Borrow Book</h3>
                </div>
                <div class="card-body">
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <div class="book-details mb-4">
                        <h5>Book Details:</h5>
                        <p><strong>Title:</strong> <?php echo htmlspecialchars($book['title']); ?></p>
                        <p><strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
                        <p><strong>Category:</strong> <?php echo htmlspecialchars($book['category']); ?></p>
                        <p><strong>Borrow Period:</strong> 14 days</p>
                        <p><strong>Expected Return:</strong> <?php echo date('Y-m-d', strtotime('+14 days')); ?></p>
                    </div>
                    
                    <form method="POST" action="">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Confirm Borrow</button>
                            <a href="books.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>