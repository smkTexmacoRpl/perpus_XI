<?php
require_once 'config/database.php';
require_once 'app/controllers/AuthController.php';
require_once 'app/controllers/BookController.php';

$database = new Database();
$db = $database->getConnection();

$authController = new AuthController($db);
$authController->requireAuth();

$bookController = new BookController($db);

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

switch($action) {
    case 'create':
        if($_SESSION['user_role'] === 'admin') {
            $bookController->create();
        }
        break;
    case 'edit':
        if($_SESSION['user_role'] === 'admin' && $id) {
            $book = $bookController->edit($id);
        }
        break;
    case 'delete':
        if($_SESSION['user_role'] === 'admin' && $id) {
            $bookController->delete($id);
        }
        break;
}

$page_title = "Manajemen Buku - Perpustakaan";
require_once 'app/views/layout/header.php';

// Display alertsif(isset($_SESSION['success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">' . $_SESSION['success'] . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    unset($_SESSION['success']);
}

if(isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . $_SESSION['error'] . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    unset($_SESSION['error']);
}

$data = $bookController->index();
$books = $data['books'];
$categories = $data['categories'];
?><div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"><h1 class="h2">Manajemen Buku</h1><?php if($_SESSION['user_role'] === 'admin'): ?><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBookModal"><i class="fas fa-plus"></i> Tambah Buku
    </button><?php endif; ?></div><!-- Search Form --><form method="GET" class="row g-3 mb-4"><div class="col-md-6"><input type="text" name="search" class="form-control" placeholder="Cari buku..." value="<?php echo $_GET['search'] ?? ''; ?>"></div><div class="col-md-2"><button type="submit" class="btn btn-outline-primary w-100">Cari</button></div><div class="col-md-2"><a href="books.php" class="btn btn-outline-secondary w-100">Reset</a></div></form><!-- Books Table --><div class="table-responsive"><table class="table table-striped"><thead><tr><th>Judul</th><th>Penulis</th><th>ISBN</th><th>Kategori</th><th>Stok</th><th>Tanggal Ditambahkan</th><?php if($_SESSION['user_role'] === 'admin'): ?><th>Aksi</th><?php endif; ?></tr></thead><tbody><?php while($row = $books->fetch(PDO::FETCH_ASSOC)): ?><tr><td><?php echo htmlspecialchars($row['title']); ?></td><td><?php echo htmlspecialchars($row['author']); ?></td><td><?php echo htmlspecialchars($row['isbn']); ?></td><td><?php echo htmlspecialchars($row['category_name']); ?></td><td><span class="badge bg-<?php echo $row['stock'] > 0 ? 'success' : 'danger'; ?>"><?php echo $row['stock']; ?></span></td><td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td><?php if($_SESSION['user_role'] === 'admin'): ?><td><button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editBookModal"data-id="<?php echo $row['id']; ?>"data-title="<?php echo htmlspecialchars($row['title']); ?>"data-author="<?php echo htmlspecialchars($row['author']); ?>"data-isbn="<?php echo htmlspecialchars($row['isbn']); ?>"data-category="<?php echo $row['category_id']; ?>"data-stock="<?php echo $row['stock']; ?>"><i class="fas fa-edit"></i></button><a href="books.php?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"onclick="return confirm('Yakin ingin menghapus buku ini?')"><i class="fas fa-trash"></i></a></td><?php endif; ?></tr><?php endwhile; ?></tbody></table></div><!-- Add Book Modal --><?php if($_SESSION['user_role'] === 'admin'): ?><div class="modal fade" id="addBookModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="POST" action="books.php?action=create"><div class="modal-header"><h5 class="modal-title">Tambah Buku Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="mb-3"><label class="form-label">Judul</label><input type="text" class="form-control" name="title" required></div><div class="mb-3"><label class="form-label">Penulis</label><input type="text" class="form-control" name="author" required></div><div class="mb-3"><label class="form-label">ISBN</label><input type="text" class="form-control" name="isbn" required></div><div class="mb-3"><label class="form-label">Kategori</label><select class="form-select" name="category_id" required><option value="">Pilih Kategori</option><?php while($cat = $categories->fetch(PDO::FETCH_ASSOC)): ?><option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option><?php endwhile; ?></select></div><div class="mb-3"><label class="form-label">Stok</label><input type="number" class="form-control" name="stock" min="0" required></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div></form></div></div></div><!-- Edit Book Modal --><div class="modal fade" id="editBookModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="POST" action="books.php?action=edit&id=" id="editForm"><div class="modal-header"><h5 class="modal-title">Edit Buku</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="mb-3"><label class="form-label">Judul</label><input type="text" class="form-control" name="title" id="editTitle" required></div><div class="mb-3"><label class="form-label">Penulis</label><input type="text" class="form-control" name="author" id="editAuthor" required></div><div class="mb-3"><label class="form-label">ISBN</label><input type="text" class="form-control" name="isbn" id="editIsbn" required></div><div class="mb-3"><label class="form-label">Kategori</label><select class="form-select" name="category_id" id="editCategory" required><option value="">Pilih Kategori</option><?php
                            $categories->execute();// Reset pointerwhile($cat = $categories->fetch(PDO::FETCH_ASSOC)):
                            ?><option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option><?php endwhile; ?></select></div><div class="mb-3"><label class="form-label">Stok</label><input type="number" class="form-control" name="stock" id="editStock" min="0" required></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Update</button></div></form></div></div></div><script>
// Edit modal handlervar editBookModal = document.getElementById('editBookModal');
editBookModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-id');
    var title = button.getAttribute('data-title');
    var author = button.getAttribute('data-author');
    var isbn = button.getAttribute('data-isbn');
    var category = button.getAttribute('data-category');
    var stock = button.getAttribute('data-stock');

    var form = document.getElementById('editForm');
    form.action = 'books.php?action=edit&id=' + id;

    document.getElementById('editTitle').value = title;
    document.getElementById('editAuthor').value = author;
    document.getElementById('editIsbn').value = isbn;
    document.getElementById('editCategory').value = category;
    document.getElementById('editStock').value = stock;
});
</script><?php endif; ?><?php require_once 'app/views/layout/footer.php'; ?>