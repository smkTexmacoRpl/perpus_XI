<?php
require_once '../config/database.php';
require_once '../controllers/AuthController.php';
require_once '../controllers/BookController.php';
require_once '../controllers/BorrowingController.php';

$database = new Database();
$db = $database->getConnection();

$authController = new AuthController($db);
$authController->requireAuth();

$bookController = new BookController($db);
$borrowingController = new BorrowingController($db);

$page_title = "Dashboard - Perpustakaan";
require_once 'layout/header.php';

// Get statistics
$books = $bookController->index();
$total_books = $books['books']->rowCount();

$borrowings = $borrowingController->index();
$total_borrowings = $borrowings->rowCount();

$overdue = $borrowingController->getOverdue();
$total_overdue = $overdue->rowCount();

if ($_SESSION['user_role'] === 'anggota') {
   $user_borrowings = $borrowingController->userBorrowings($_SESSION['user_id']);
   $user_total_borrowings = $user_borrowings->rowCount();
}
?><div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
   <h1 class="h2">Dashboard</h1>
</div><!-- Statistics -->
<div class="row"><?php if ($_SESSION['user_role'] === 'admin'): ?><div class="col-md-3 mb-4">
         <div class="card text-white bg-primary">
            <div class="card-body">
               <div class="d-flex justify-content-between">
                  <div>
                     <h4><?php echo $total_books; ?></h4>
                     <p>Total Buku</p>
                  </div>
                  <div class="align-self-center"><i class="fas fa-book fa-2x"></i></div>
               </div>
            </div>
         </div>
      </div>

      <div class="col-md-3 mb-4">
         <div class="card text-white bg-success">
            <div class="card-body">
               <div class="d-flex justify-content-between">
                  <div>
                     <h4><?php echo $total_borrowings; ?></h4>
                     <p>Total Peminjaman</p>
                  </div>
                  <div class="align-self-center"><i class="fas fa-handshake fa-2x"></i></div>
               </div>
            </div>
         </div>
      </div>

      <div class="col-md-3 mb-4">
         <div class="card text-white bg-warning">
            <div class="card-body">
               <div class="d-flex justify-content-between">
                  <div>
                     <h4><?php echo $total_overdue; ?></h4>
                     <p>Terlambat</p>
                  </div>
                  <div class="align-self-center"><i class="fas fa-exclamation-triangle fa-2x"></i></div>
               </div>
            </div>
         </div>
      </div><?php else: ?><div class="col-md-4 mb-4">
         <div class="card text-white bg-info">
            <div class="card-body">
               <div class="d-flex justify-content-between">
                  <div>
                     <h4><?php echo $user_total_borrowings; ?></h4>
                     <p>Peminjaman Saya</p>
                  </div>
                  <div class="align-self-center"><i class="fas fa-book-reader fa-2x"></i></div>
               </div>
            </div>
         </div>
      </div><?php endif; ?>
</div><!-- Recent Activities -->
<div class="row mt-4">
   <div class="col-12">
      <div class="card">
         <div class="card-header">
            <h5>Peminjaman Terbaru</h5>
         </div>
         <div class="card-body">
            <div class="table-responsive">
               <table class="table table-striped">
                  <thead>
                     <tr>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Jatuh Tempo</th>
                        <th>Status</th>
                     </tr>
                  </thead>
                  <tbody><?php
                           $recent_borrowings = $_SESSION['user_role'] === 'admin' ?
                              $borrowingController->index() :
                              $borrowingController->userBorrowings($_SESSION['user_id']);

                           $count = 0;
                           while ($count < 5 && ($row = $recent_borrowings->fetch(PDO::FETCH_ASSOC))):
                              $count++;
                           ?><tr>
                           <td><?php echo htmlspecialchars($row['book_title'] ?? $row['title']); ?></td>
                           <td><?php echo $row['borrow_date']; ?></td>
                           <td><?php echo $row['return_due_date']; ?></td>
                           <td><span class="badge bg-<?php echo $row['status'] === 'borrowed' ? 'warning' : 'success'; ?>"><?php echo $row['status'] === 'borrowed' ? 'Dipinjam' : 'Dikembalikan'; ?></span></td>
                        </tr><?php endwhile; ?></tbody>
               </table>
            </div>
         </div>
      </div>
   </div>
</div><?php require_once 'layout/footer.php'; ?>