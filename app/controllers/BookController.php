<?php
require_once '../models/BookModel.php';
require_once '../models/CategoryModel.php';

class BookController {
    private $bookModel;
    private $categoryModel;

    public function __construct($db) {
        $this->bookModel = new BookModel($db);
        $this->categoryModel = new CategoryModel($db);
    }

    public function index() {
        $books = $this->bookModel->getAllBooks();
        $categories = $this->categoryModel->getAllCategories();
        return ['books' => $books, 'categories' => $categories];
    }

    public function create() {
        if($_POST) {
            $title = $_POST['title'] ?? '';
            $author = $_POST['author'] ?? '';
            $isbn = $_POST['isbn'] ?? '';
            $category_id = $_POST['category_id'] ?? '';
            $stock = $_POST['stock'] ?? 0;

            if($this->bookModel->createBook($title, $author, $isbn, $category_id, $stock)) {
                $_SESSION['success'] = "Buku berhasil ditambahkan!";
                header("Location: books.php");
                exit;
            } else {
                $_SESSION['error'] = "Gagal menambahkan buku!";
            }
        }
    }

    public function edit($id) {
        if($_POST) {
            $title = $_POST['title'] ?? '';
            $author = $_POST['author'] ?? '';
            $isbn = $_POST['isbn'] ?? '';
            $category_id = $_POST['category_id'] ?? '';
            $stock = $_POST['stock'] ?? 0;

            if($this->bookModel->updateBook($id, $title, $author, $isbn, $category_id, $stock)) {
                $_SESSION['success'] = "Buku berhasil diupdate!";
                header("Location: books.php");
                exit;
            } else {
                $_SESSION['error'] = "Gagal mengupdate buku!";
            }
        }

        return $this->bookModel->getBookById($id);
    }

    public function delete($id) {
        if($this->bookModel->deleteBook($id)) {
            $_SESSION['success'] = "Buku berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus buku!";
        }
        header("Location: books.php");
        exit;
    }

    public function search() {
        $keyword = $_GET['search'] ?? '';
        if(!empty($keyword)) {
            return $this->bookModel->searchBooks($keyword);
        }
        return $this->bookModel->getAllBooks();
    }
}
?>