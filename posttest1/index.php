<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];
$role = $_SESSION['role'] ?? 'user';

$user_query = $koneksi->query("SELECT role FROM users WHERE username = '$username'");
$user_data = $user_query->fetch_assoc();
$role = $user_data['role'];

$pesan = "";

// CREATE - Tambah Hotel Baru
if (isset($_POST['tambah_hotel'])) {
    $nama_hotel = $koneksi->real_escape_string($_POST['nama_hotel']);
    $lokasi = $koneksi->real_escape_string($_POST['lokasi']);
    $bintang = $_POST['bintang'];
    $harga = $_POST['harga_per_malam'];
    $deskripsi = $koneksi->real_escape_string($_POST['deskripsi']);
    $fasilitas = $koneksi->real_escape_string($_POST['fasilitas']);
    
    $sql = "INSERT INTO hotels (nama_hotel, lokasi, bintang, harga_per_malam, deskripsi, fasilitas) 
            VALUES ('$nama_hotel', '$lokasi', '$bintang', '$harga', '$deskripsi', '$fasilitas')";
    
    if ($koneksi->query($sql) === TRUE) {
        $pesan = "<div class='alert alert-success'>Hotel berhasil ditambahkan!</div>";
    } else {
        $pesan = "<div class='alert alert-danger'>Error: " . $koneksi->error . "</div>";
    }
}

// UPDATE - Edit Hotel
if (isset($_POST['edit_hotel'])) {
    $id = $_POST['id'];
    $nama_hotel = $koneksi->real_escape_string($_POST['nama_hotel']);
    $lokasi = $koneksi->real_escape_string($_POST['lokasi']);
    $bintang = $_POST['bintang'];
    $harga = $_POST['harga_per_malam'];
    $deskripsi = $koneksi->real_escape_string($_POST['deskripsi']);
    $fasilitas = $koneksi->real_escape_string($_POST['fasilitas']);
    $gambar = ''; 
    if ($nama_hotel == 'Hotel Mesra Internasional') {
        $gambar = 'hotel-mesra.jpeg';
    } elseif ($nama_hotel == 'Aston Samarinda') {
        $gambar = 'aston.jpeg';
    } elseif ($nama_hotel == 'Amaris Samarinda') {
        $gambar = 'amaris.jpeg';
    }
    
    $sql = "UPDATE hotels SET 
            nama_hotel = '$nama_hotel', 
            lokasi = '$lokasi', 
            bintang = '$bintang', 
            harga_per_malam = '$harga', 
            deskripsi = '$deskripsi', 
            fasilitas = '$fasilitas' 
            WHERE id = $id";
    
    if ($koneksi->query($sql) === TRUE) {
        $pesan = "<div class='alert alert-success'>Data hotel berhasil diupdate!</div>";
    } else {
        $pesan = "<div class='alert alert-danger'>Error: " . $koneksi->error . "</div>";
    }
}

// DELETE - Hapus Hotel
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM hotels WHERE id = $id";
    
    if ($koneksi->query($sql) === TRUE) {
        $pesan = "<div class='alert alert-success'>Hotel berhasil dihapus!</div>";
    } else {
        $pesan = "<div class='alert alert-danger'>Error: " . $koneksi->error . "</div>";
    }
}

$hotels = $koneksi->query("SELECT * FROM hotels ORDER BY bintang DESC, harga_per_malam ASC");

$hotel_edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $koneksi->query("SELECT * FROM hotels WHERE id = $id");
    $hotel_edit = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HotelKaltim.id | Rekomendasi Hotel Samarinda</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .admin-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .admin-header {
        background: linear-gradient(135deg, #0077cc, #00aaff);
        color: white;
        padding: 2rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        text-align: center;
    }

    .admin-nav {
        background: #333;
        padding: 1rem;
        border-radius: 5px;
        margin-bottom: 2rem;
    }

    .admin-nav ul {
        list-style: none;
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .admin-nav a {
        color: white;
        text-decoration: none;
        padding: 0.5rem 1rem;
        border-radius: 5px;
        transition: background 0.3s;
    }

    .admin-nav a:hover {
        background: #555;
    }

    .alert {
        padding: 1rem;
        border-radius: 5px;
        margin-bottom: 1rem;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .crud-section {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: bold;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
        font-family: inherit;
    }

    .form-group textarea {
        height: 100px;
        resize: vertical;
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1rem;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: #0077cc;
        color: white;
    }

    .btn-primary:hover {
        background: #005fa3;
    }

    .btn-danger {
        background: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background: #c82333;
    }

    .btn-warning {
        background: #ffc107;
        color: #212529;
    }

    .btn-warning:hover {
        background: #e0a800;
    }

    .btn-success {
        background: #28a745;
        color: white;
    }

    .btn-success:hover {
        background: #218838;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    .table th,
    .table td {
        padding: 0.75rem;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .table th {
        background: #f8f9fa;
        font-weight: bold;
    }

    .table tr:hover {
        background: #f8f9fa;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .stars {
        color: #ffc107;
    }

    .admin-badge {
        background: #dc3545;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 3px;
        font-size: 0.8rem;
        margin-left: 0.5rem;
    }

    .admin-toggle {
        background: #ffc107;
        color: #212529;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 5px;
        cursor: pointer;
        margin-bottom: 1rem;
        font-weight: bold;
    }

    .admin-panel {
        display: <?php echo ($role == 'admin') ? 'block' : 'none'; ?>;
    }
  </style>
</head>
<body>

  <header>
    <h1>Selamat Datang, <?php echo htmlspecialchars($username); ?>! 
        <?php if ($role == 'admin'): ?>
            <span class="admin-badge">ADMIN</span>
        <?php endif; ?>
    </h1>
    <a href="logout.php" class="logout-btn" style="float: right; margin-top: -2.5rem;">Logout</a>
    <?php if ($role == 'user'): ?>
      <p>Rekomendasi hotel pilihan dengan harga terbaik dan ulasan terpercaya</p>
    <form class="search-form">
      <div class="form-group">
        <label for="lokasi">Lokasi:</label>
        <input type="text" id="lokasi" name="lokasi" placeholder="Masukkan lokasi...">
      </div>

      <div class="form-group">
        <label for="checkin">Check-in:</label>
        <input type="date" id="checkin" name="checkin">
      </div>

      <div class="form-group">
        <label for="checkout">Check-out:</label>
        <input type="date" id="checkout" name="checkout">
      </div>

      <div class="form-group">
        <label for="tamu">Jumlah tamu:</label>
        <input type="number" id="tamu" name="tamu" min="1" value="1">
      </div>

      <button type="submit" class="btn btn-primary">Cari Hotel</button>
    </form>
    <?php endif; ?>
  </header>

  <nav>
    <ul>
      <li><a href="index.php">Home</a></li>
      <?php if ($role == 'user'): ?>
      <li><a href="#rekomendasi">Rekomendasi</a></li>
      <li><a href="#promo">Promo</a></li>
      <?php endif; ?>
      <?php if ($role == 'admin'): ?>
        <li><a href="#admin-panel">Admin Panel</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <main>
    <?php echo $pesan; ?>
    <?php if ($role == 'admin'): ?>
    <section id="admin-panel" class="admin-panel">
        <div class="crud-section">
            <h2>🏗️ Admin Panel - Kelola Data Hotel</h2>
            <div style="background: #f8f9fa; padding: 2rem; border-radius: 10px; margin-bottom: 2rem;">
                <h3><?php echo $hotel_edit ? '✏️ Edit Hotel' : '➕ Tambah Hotel Baru'; ?></h3>
                <form method="POST" action="">
                    <?php if ($hotel_edit): ?>
                        <input type="hidden" name="id" value="<?php echo $hotel_edit['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="nama_hotel">Nama Hotel</label>
                        <input type="text" id="nama_hotel" name="nama_hotel" 
                               value="<?php echo $hotel_edit ? $hotel_edit['nama_hotel'] : ''; ?>" 
                               placeholder="Masukkan nama hotel" required>
                    </div>

                    <div class="form-group">
                        <label for="lokasi">Lokasi</label>
                        <input type="text" id="lokasi" name="lokasi" 
                               value="<?php echo $hotel_edit ? $hotel_edit['lokasi'] : ''; ?>" 
                               placeholder="Masukkan lokasi hotel" required>
                    </div>

                    <div class="form-group">
                        <label for="bintang">Bintang</label>
                        <select id="bintang" name="bintang" required>
                            <option value="">Pilih Rating Bintang</option>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?php echo $i; ?>" 
                                    <?php echo ($hotel_edit && $hotel_edit['bintang'] == $i) ? 'selected' : ''; ?>>
                                    <?php echo $i; ?> Bintang
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="harga_per_malam">Harga per Malam (Rp)</label>
                        <input type="number" id="harga_per_malam" name="harga_per_malam" 
                               value="<?php echo $hotel_edit ? $hotel_edit['harga_per_malam'] : ''; ?>" 
                               placeholder="Masukkan harga per malam" required min="0">
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" 
                                  placeholder="Masukkan deskripsi hotel" required><?php echo $hotel_edit ? $hotel_edit['deskripsi'] : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="fasilitas">Fasilitas (pisahkan dengan koma)</label>
                        <textarea id="fasilitas" name="fasilitas" 
                                  placeholder="Contoh: WiFi Gratis, Kolam Renang, Restaurant, Parkir" required><?php echo $hotel_edit ? $hotel_edit['fasilitas'] : ''; ?></textarea>
                    </div>

                    <button type="submit" name="<?php echo $hotel_edit ? 'edit_hotel' : 'tambah_hotel'; ?>" 
                            class="btn <?php echo $hotel_edit ? 'btn-warning' : 'btn-success'; ?>">
                        <?php echo $hotel_edit ? 'Update Hotel' : 'Tambah Hotel'; ?>
                    </button>

                    <?php if ($hotel_edit): ?>
                        <a href="index.php" class="btn btn-primary">Batal Edit</a>
                    <?php endif; ?>
                </form>
            </div>

            <div>
                <h3>📋 Daftar Semua Hotel</h3>
                <?php if ($hotels->num_rows > 0): ?>
                    <div style="overflow-x: auto;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama Hotel</th>
                                    <th>Lokasi</th>
                                    <th>Bintang</th>
                                    <th>Harga/Malam</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $hotels->data_seek(0);
                                while ($hotel = $hotels->fetch_assoc()): 
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($hotel['nama_hotel']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($hotel['lokasi']); ?></td>
                                    <td>
                                        <span class="stars">
                                            <?php echo str_repeat('⭐', $hotel['bintang']); ?>
                                        </span>
                                    </td>
                                    <td>Rp <?php echo number_format($hotel['harga_per_malam'], 0, ',', '.'); ?></td>
                                    <td><?php echo substr(htmlspecialchars($hotel['deskripsi']), 0, 50); ?>...</td>
                                    <td class="action-buttons">
                                        <a href="index.php?edit=<?php echo $hotel['id']; ?>#admin-panel" 
                                           class="btn btn-warning">Edit</a>
                                        <a href="index.php?hapus=<?php echo $hotel['id']; ?>" 
                                           class="btn btn-danger" 
                                           onclick="return confirm('Yakin ingin menghapus <?php echo htmlspecialchars($hotel['nama_hotel']); ?>?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 5px;">
                        Belum ada data hotel. Silakan tambah hotel baru.
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Section Rekomendasi Hotel -->
    <?php if ($role == 'user'): ?>
    <section id="rekomendasi">
      <h2>🏨 Rekomendasi Populer</h2>
      <div class="hotel-list">
        <?php 
        $hotels->data_seek(0);
        $count = 0;
        while ($hotel = $hotels->fetch_assoc()):
          $count++;
          $image_file = 'images/hotel-placeholder.jpg';
        
          if (strpos($hotel['nama_hotel'], 'Mesra') !== false) {
              $image_file = 'images/hotel-mesra.jpeg';
          } elseif (strpos($hotel['nama_hotel'], 'Aston') !== false) {
              $image_file = 'images/aston.jpeg';
          } elseif (strpos($hotel['nama_hotel'], 'Amaris') !== false) {
              $image_file = 'images/amaris.jpeg';
          }
        
          if (!file_exists($image_file)) {
            $image_file = 'images/hotel-placeholder.jpg';
          }
        ?>
        <article class="hotel-card card">
          <h3><?php echo htmlspecialchars($hotel['nama_hotel']); ?></h3>
          <img src="<?php echo htmlspecialchars($image_file); ?>" ...>
          <p class="stars"><?php echo str_repeat('⭐', $hotel['bintang']); ?></p>
          <p><strong>Rp <?php echo number_format($hotel['harga_per_malam'], 0, ',', '.'); ?></strong> / malam</p>
          <p><small>📍 <?php echo htmlspecialchars($hotel['lokasi']); ?></small></p>
          <p><?php echo substr(htmlspecialchars($hotel['deskripsi']), 0, 100); ?>...</p>
          <a href="#" class="btn btn-primary">Lihat Detail & Pesan</a>
        </article>
        <?php endwhile; ?>
      </div>
    </section>

    <section>
      <h2>📁 Kategori Hotel</h2>
      <div class="category-list">
        <a href="#" class="btn btn-category">🏨 Hotel Hemat</a>
        <a href="#" class="btn btn-category">👨‍👩‍👧‍👦 Hotel Keluarga</a>
        <a href="#" class="btn btn-category">💼 Hotel Bisnis</a>
        <a href="#" class="btn btn-category">⭐ Hotel Mewah</a>
      </div>
    </section>

    <section>
      <h2>💬 Ulasan Pengguna</h2>
      <blockquote>
        "Lokasi strategis, dekat Mall Lembuswana. Nyaman sekali!" <cite>Nou</cite>
      </blockquote>
      <blockquote>
        "Pelayanan ramah dan bersih. Cocok untuk bisnis trip." <cite>Mazuwa</cite>
      </blockquote>
    </section>

    <section id="promo">
      <h2>🎉 Promo & Diskon</h2>
      <p>Diskon 20% untuk pemesanan weekend!</p><br>
      <a href="#" class="btn btn-promo">Pesan Sekarang</a>
    </section>
    <?php endif; ?>
  </main>

  <footer>
    <p>&copy; 2025 HotelKaltim.id | Semua Hak Dilindungi | 
       Login sebagai: <?php echo htmlspecialchars($username); ?> 
       (<?php echo $role == 'admin' ? 'Administrator' : 'User'; ?>)
    </p>
    <p>Hubungi: 
      <a href="https://www.instagram.com/kyshauliaa" target="_blank">
        <img src="https://upload.wikimedia.org/wikipedia/commons/e/e7/Instagram_logo_2016.svg" 
             alt="Instagram" width="15" style="vertical-align: middle;">
      </a> kyshauliaa | 0812-2345-7890
    </p>
    <a href="https://www.traveloka.com" target="_blank">Referensi</a>
  </footer>
  
  <script src="script.js"></script>
  <script>
    document.querySelectorAll('nav a').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId.startsWith('#')) {
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
  </script>

</body>
</html>