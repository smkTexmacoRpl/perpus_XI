<?php
require_once '../models/BorrowingModel.php';
require_once '../models/BookModel.php';
require_once '../models/UserModel.php';

class BorrowingController {
    private $borrowingModel;
    private $bookModel;
    private $userModel;

    public function __construct($db) {
        $this->borrowingModel = new BorrowingModel($db);
        $this->bookModel = new BookModel($db);
        $this->userModel = new UserModel($db);
    }

    public function index() {
        return $this->borrowingModel->getAllBorrowings();
    }

    public function userBorrowings($user_id) {
        return $this->borrowingModel->getUserBorrowings($user_id);
    }

    public function create() {
        if($_POST) {
            $user_id = $_POST['user_id'] ?? '';
            $book_id = $_POST['book_id'] ?? '';
            $borrow_date = $_POST['borrow_date'] ?? '';
            $return_due_date = $_POST['return_due_date'] ?? '';

            // Check if book is available
            $book = $this->bookModel->getBookById($book_id);
            if($book['stock'] <= 0) {
                $_SESSION['error'] = "Buku tidak tersedia!";
                header("Location: borrowings.php");
                exit;
            }

            if($this->borrowingModel->createBorrowing($user_id, $book_id, $borrow_date, $return_due_date)) {
                // Update book stock
                $new_stock = $book['stock'] - 1;
                $this->bookModel->updateStock($book_id, $new_stock);

                $_SESSION['success'] = "Peminjaman berhasil!";
                header("Location: borrowings.php");
                exit;
            } else {
                $_SESSION['error'] = "Gagal membuat peminjaman!";
            }
        }
    }

    public function returnBook($id) {
        $borrowing = $this->borrowingModel->getBorrowingById($id);

        if($borrowing && $borrowing['status'] === 'borrowed') {
            $return_date = date('Y-m-d');
            $fine = $this->calculateFine($borrowing['return_due_date'], $return_date);

            if($this->borrowingModel->returnBook($id, $return_date, $fine)) {
                // Update book stock
                $book = $this->bookModel->getBookById($borrowing['book_id']);
                $new_stock = $book['stock'] + 1;
                $this->bookModel->updateStock($borrowing['book_id'], $new_stock);

                $_SESSION['success'] = "Buku berhasil dikembalikan!" . ($fine > 0 ? " Denda: Rp " . number_format($fine) : "");
            } else {
                $_SESSION['error'] = "Gagal mengembalikan buku!";
            }
        } else {
            $_SESSION['error'] = "Peminjaman tidak ditemukan atau sudah dikembalikan!";
        }

        header("Location: borrowings.php");
        exit;
    }

    private function calculateFine($due_date, $return_date) {
        $due = new DateTime($due_date);
        $return = new DateTime($return_date);

        if($return > $due) {
            $diff = $return->diff($due);
            $days_late = $diff->days;
            return $days_late * 5000; // Denda Rp 5.000 per hari
        }

        return 0;
    }

    public function getOverdue() {
        return $this->borrowingModel->getOverdueBorrowings();
    }
}
?>