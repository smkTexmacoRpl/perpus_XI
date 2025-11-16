<?php
require_once 'config/database.php';
require_once 'app/controllers/AuthController.php';
require_once 'app/controllers/BorrowingController.php';
require_once 'app/controllers/BookController.php';
require_once 'app/controllers/UserModel.php';

$database = new Database();
$db = $database->getConnection();

$authController = new AuthController($db);
$authController->requireAuth();

$borrowingController = new BorrowingController($db);
$bookModel = new BookModel($db);
$userModel = new UserModel($db);

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

switch($action) {
    case 'create':
        if($_SESSION['user_role'] === 'admin') {
            $borrowingController->create();
        }
        break;
    case 'return':
        if($_SESSION['user_role'] === 'admin' && $id) {
            $borrowingController->returnBook($id);
        }
        break;
}

$page_title = "Peminjaman - Perpustakaan";
require_once 'app/views/layout/header.php';

// Display alertsif(isset($_SESSION['success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">' . $_SESSION['success'] . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    unset($_SESSION['success']);
}

if(isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . $_SESSION['error'] . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    unset($_SESSION['error']);
}

$borrowings = $_SESSION['user_role'] === 'admin' ?
    $borrowingController->index() :
    $borrowingController->userBorrowings($_SESSION['user_id']);

$books = $bookModel->getAllBooks();
$users = $userModel->getAllUsers();
?><div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"><h1 class="h2">Manajemen Peminjaman</h1><?php if($_SESSION['user_role'] === 'admin'): ?><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBorrowingModal"><i class="fas fa-plus"></i> Tambah Peminjaman
    </button><?php endif; ?></div><!-- Borrowings Table --><div class="table-responsive"><table class="table table-striped"><thead><tr><?php if($_SESSION['user_role'] === 'admin'): ?><th>Peminjam</th><?php endif; ?><th>Judul Buku</th><th>Tanggal Pinjam</th><th>Tanggal Jatuh Tempo</th><th>Tanggal Kembali</th><th>Denda</th><th>Status</th><?php if($_SESSION['user_role'] === 'admin'): ?><th>Aksi</th><?php endif; ?></tr></thead><tbody><?php while($row = $borrowings->fetch(PDO::FETCH_ASSOC)):
                $is_overdue = $row['status'] === 'borrowed' && strtotime($row['return_due_date']) < time();
            ?><tr><?php if($_SESSION['user_role'] === 'admin'): ?><td><?php echo htmlspecialchars($row['user_name']); ?></td><?php endif; ?><td><?php echo htmlspecialchars($row['book_title'] ?? $row['title']); ?></td><td><?php echo date('d/m/Y', strtotime($row['borrow_date'])); ?></td><td class="<?php echo $is_overdue ? 'text-danger fw-bold' : ''; ?>"><?php echo date('d/m/Y', strtotime($row['return_due_date'])); ?></td><td><?php echo $row['return_date'] ? date('d/m/Y', strtotime($row['return_date'])) : '-'; ?></td><td>Rp <?php echo number_format($row['fine']); ?></td><td><span class="badge bg-<?php echo $row['status'] === 'borrowed' ? 'warning' : 'success'; ?>"><?php echo $row['status'] === 'borrowed' ? 'Dipinjam' : 'Dikembalikan'; ?></span></td><?php if($_SESSION['user_role'] === 'admin' && $row['status'] === 'borrowed'): ?><td><a href="borrowings.php?action=return&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success"onclick="return confirm('Yakin buku sudah dikembalikan?')"><i class="fas fa-check"></i> Kembalikan
                    </a></td><?php elseif($_SESSION['user_role'] === 'admin'): ?><td>-</td><?php endif; ?></tr><?php endwhile; ?></tbody></table></div><!-- Add Borrowing Modal --><?php if($_SESSION['user_role'] === 'admin'): ?><div class="modal fade" id="addBorrowingModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="POST" action="borrowings.php?action=create"><div class="modal-header"><h5 class="modal-title">Tambah Peminjaman</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="mb-3"><label class="form-label">Peminjam</label><select class="form-select" name="user_id" required><option value="">Pilih Peminjam</option><?php while($user = $users->fetch(PDO::FETCH_ASSOC)): ?><option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['name']); ?></option><?php endwhile; ?></select></div><div class="mb-3"><label class="form-label">Buku</label><select class="form-select" name="book_id" required><option value="">Pilih Buku</option><?php while($book = $books->fetch(PDO::FETCH_ASSOC)):
                                if($book['stock'] > 0): ?><option value="<?php echo $book['id']; ?>"><?php echo htmlspecialchars($book['title']); ?> (Stok: <?php echo $book['stock']; ?>)
                            </option><?php endif; endwhile; ?></select></div><div class="mb-3"><label class="form-label">Tanggal Pinjam</label><input type="date" class="form-control" name="borrow_date" value="<?php echo date('Y-m-d'); ?>" required></div><div class="mb-3"><label class="form-label">Tanggal Jatuh Tempo</label><input type="date" class="form-control" name="return_due_date"value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>" required></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div></form></div></div></div><?php endif; ?><?php require_once 'app/views/layout/footer.php'; ?>