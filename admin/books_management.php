<?php
include '../includes/config.php';
include '../includes/auth.php';

// Check if user is admin
if($_SESSION['role'] != 'admin') {
    header("Location: ../dashboard.php");
    exit();
}

// Handle form submissions
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['add_book'])) {
        $title = trim($_POST['title']);
        $author = trim($_POST['author']);
        $category = trim($_POST['category']);
        
        $stmt = $pdo->prepare("INSERT INTO books (title, author, category) VALUES (?, ?, ?)");
        if($stmt->execute([$title, $author, $category])) {
            $success = "Book added successfully!";
        } else {
            $error = "Error adding book!";
        }
    }
    
    if(isset($_POST['edit_book'])) {
        $book_id = $_POST['book_id'];
        $title = trim($_POST['title']);
        $author = trim($_POST['author']);
        $category = trim($_POST['category']);
        $status = $_POST['status'];
        
        $stmt = $pdo->prepare("UPDATE books SET title = ?, author = ?, category = ?, availability_status = ? WHERE book_id = ?");
        if($stmt->execute([$title, $author, $category, $status, $book_id])) {
            $success = "Book updated successfully!";
        } else {
            $error = "Error updating book!";
        }
    }
    
    if(isset($_POST['delete_book'])) {
        $book_id = $_POST['book_id'];
        
        // Check if book is borrowed
        $stmt = $pdo->prepare("SELECT * FROM borrowed_books WHERE book_id = ? AND status = 'borrowed'");
        $stmt->execute([$book_id]);
        
        if($stmt->rowCount() > 0) {
            $error = "Cannot delete book that is currently borrowed!";
        } else {
            $stmt = $pdo->prepare("DELETE FROM books WHERE book_id = ?");
            if($stmt->execute([$book_id])) {
                $success = "Book deleted successfully!";
            } else {
                $error = "Error deleting book!";
            }
        }
    }
}

// Fetch all books
$stmt = $pdo->query("SELECT * FROM books ORDER BY book_id");
$books = $stmt->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-5">
    <h2>Book Management</h2>
    
    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <!-- Add Book Form -->
    <div class="card mb-4">
        <div class="card-header">
            <h5>Add New Book</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="title" class="form-control" placeholder="Title" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="author" class="form-control" placeholder="Author" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="category" class="form-control" placeholder="Category" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="add_book" class="btn btn-primary w-100">Add Book</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Books Table -->
    <div class="card">
        <div class="card-header">
            <h5>All Books</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($books as $book): ?>
                        <tr>
                            <td><?php echo $book['book_id']; ?></td>
                            <td><?php echo htmlspecialchars($book['title']); ?></td>
                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                            <td><?php echo htmlspecialchars($book['category']); ?></td>
                            <td>
                                <span class="badge <?php echo $book['availability_status'] == 'available' ? 'bg-success' : 'bg-danger'; ?>">
                                    <?php echo ucfirst($book['availability_status']); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $book['book_id']; ?>">Edit</button>
                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $book['book_id']; ?>">Delete</button>
                            </td>
                        </tr>
                        
                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal<?php echo $book['book_id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Book</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Title</label>
                                                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($book['title']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Author</label>
                                                <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($book['author']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Category</label>
                                                <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($book['category']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select" required>
                                                    <option value="available" <?php echo $book['availability_status'] == 'available' ? 'selected' : ''; ?>>Available</option>
                                                    <option value="borrowed" <?php echo $book['availability_status'] == 'borrowed' ? 'selected' : ''; ?>>Borrowed</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" name="edit_book" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Delete Modal -->
                        <div class="modal fade" id="deleteModal<?php echo $book['book_id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Book</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                                            <p>Are you sure you want to delete "<?php echo htmlspecialchars($book['title']); ?>"?</p>
                                            <p class="text-danger">This action cannot be undone.</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" name="delete_book" class="btn btn-danger">Delete</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>