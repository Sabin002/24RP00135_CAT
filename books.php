<?php
include 'includes/config.php';
include 'includes/auth.php';
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <h2>Available Books</h2>
    
    <!-- Search and Filter -->
    <div class="row mb-4">
        <div class="col-md-6">
            <input type="text" id="searchInput" class="form-control" placeholder="Search books...">
        </div>
        <div class="col-md-3">
            <select id="categoryFilter" class="form-select">
                <option value="">All Categories</option>
                <?php
                $stmt = $pdo->query("SELECT DISTINCT category FROM books ORDER BY category");
                $categories = $stmt->fetchAll();
                foreach($categories as $category): ?>
                <option value="<?php echo $category['category']; ?>"><?php echo $category['category']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select id="availabilityFilter" class="form-select">
                <option value="">All Status</option>
                <option value="available">Available</option>
                <option value="borrowed">Borrowed</option>
            </select>
        </div>
    </div>

    <!-- Books Table -->
    <div class="table-responsive">
        <table class="table table-striped" id="booksTable">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM books ORDER BY title");
                while($book = $stmt->fetch()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($book['title']); ?></td>
                    <td><?php echo htmlspecialchars($book['author']); ?></td>
                    <td><?php echo htmlspecialchars($book['category']); ?></td>
                    <td>
                        <span class="badge <?php echo $book['availability_status'] == 'available' ? 'bg-success' : 'bg-danger'; ?>">
                            <?php echo ucfirst($book['availability_status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if($book['availability_status'] == 'available'): ?>
                        <a href="borrow.php?book_id=<?php echo $book['book_id']; ?>" class="btn btn-primary btn-sm">Borrow</a>
                        <?php else: ?>
                        <button class="btn btn-secondary btn-sm" disabled>Unavailable</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Search and Filter functionality
document.getElementById('searchInput').addEventListener('input', filterBooks);
document.getElementById('categoryFilter').addEventListener('change', filterBooks);
document.getElementById('availabilityFilter').addEventListener('change', filterBooks);

function filterBooks() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const category = document.getElementById('categoryFilter').value;
    const availability = document.getElementById('availabilityFilter').value;
    
    const rows = document.querySelectorAll('#booksTable tbody tr');
    
    rows.forEach(row => {
        const title = row.cells[0].textContent.toLowerCase();
        const author = row.cells[1].textContent.toLowerCase();
        const rowCategory = row.cells[2].textContent;
        const rowAvailability = row.cells[3].textContent.trim().toLowerCase();
        
        const matchesSearch = title.includes(search) || author.includes(search);
        const matchesCategory = !category || rowCategory === category;
        const matchesAvailability = !availability || rowAvailability === availability;
        
        row.style.display = matchesSearch && matchesCategory && matchesAvailability ? '' : 'none';
    });
}
</script>

<?php include 'includes/footer.php'; ?>