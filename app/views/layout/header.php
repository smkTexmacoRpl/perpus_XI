<!DOCTYPE html>
<html lang="id">

<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title><?php echo $page_title ?? 'Perpustakaan'; ?></title>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
 <style>
  .sidebar {
   min-height: calc(100vh - 56px);
  }

  .main-content {
   margin-left: 0;
  }

  @media (min-width: 768px) {
   .main-content {
    margin-left: 250px;
   }
  }
 </style>
</head>

<body><?php if (isset($_SESSION['logged_in'])): ?><nav class="navbar navbar-expand-lg navbar-dark bg-dark">
   <div class="container-fluid"><a class="navbar-brand" href="dashboard.php"><i class="fas fa-book"></i> Perpustakaan
    </a>
    <div class="navbar-nav ms-auto"><span class="navbar-text me-3"><i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?></span><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout
     </a></div>
   </div>
  </nav>
  <div class="container-fluid">
   <div class="row">
    <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
     <div class="position-sticky pt-3">
      <ul class="nav flex-column">
       <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard
        </a></li>
       <li class="nav-item"><a class="nav-link" href="books.php"><i class="fas fa-book"></i> Buku
        </a></li>
       <li class="nav-item"><a class="nav-link" href="borrowings.php"><i class="fas fa-handshake"></i> Peminjaman
        </a></li><?php if ($_SESSION['user_role'] === 'admin'): ?><li class="nav-item"><a class="nav-link" href="categories.php"><i class="fas fa-tags"></i> Kategori
         </a></li>
        <li class="nav-item"><a class="nav-link" href="users.php"><i class="fas fa-users"></i> Pengguna
         </a></li><?php endif; ?>
      </ul>
     </div>
    </nav>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content"><?php endif; ?>