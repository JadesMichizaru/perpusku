<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peminjaman Buku</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: #f5f7fa;
      color: #333;
      line-height: 1.6;
    }

    /* Navbar */
    nav {
      background: #2c3e50;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    nav h1 {
      color: #fff;
      font-size: 1.5rem;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 1.5rem;
    }

    nav ul li a {
      color: #ecf0f1;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }

    nav ul li a:hover {
      color: #f39c12;
    }

    /* Hero Section */
    .hero {
      height: 60vh;
      background: linear-gradient(to right, rgba(44,62,80,0.9), rgba(52,152,219,0.6)), url('https://picsum.photos/1200/600?book') center/cover no-repeat;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: #fff;
      padding: 2rem;
    }

    .hero h2 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }

    .hero p {
      font-size: 1.2rem;
      margin-bottom: 1.5rem;
    }

    .hero button {
      background: #f39c12;
      border: none;
      padding: 0.8rem 1.5rem;
      color: #fff;
      font-size: 1rem;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    .hero button:hover {
      background: #d35400;
    }

    /* Book List */
    .books {
      padding: 3rem 2rem;
    }

    .books h3 {
      text-align: center;
      margin-bottom: 2rem;
      font-size: 2rem;
      color: #2c3e50;
    }

    .book-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.5rem;
    }

    .book-card {
      background: #fff;
      padding: 1rem;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }

    .book-card:hover {
      transform: translateY(-5px);
    }

    .book-card img {
      width: 100%;
      border-radius: 8px;
      margin-bottom: 0.8rem;
    }

    .book-card h4 {
      margin-bottom: 0.5rem;
      color: #34495e;
    }

    .book-card p {
      font-size: 0.9rem;
      color: #555;
    }

    /* Borrow Form */
    .form-section {
      background: #ecf0f1;
      padding: 3rem 2rem;
    }

    .form-section h3 {
      text-align: center;
      margin-bottom: 1.5rem;
      font-size: 2rem;
      color: #2c3e50;
    }

    form {
      max-width: 500px;
      margin: 0 auto;
      background: #fff;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    form label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: bold;
    }

    form input, form select {
      width: 100%;
      padding: 0.7rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    form button {
      width: 100%;
      background: #27ae60;
      border: none;
      padding: 0.8rem;
      color: #fff;
      font-size: 1rem;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    form button:hover {
      background: #1e8449;
    }

    /* Footer */
    footer {
      background: #2c3e50;
      color: #fff;
      text-align: center;
      padding: 1rem;
      margin-top: 2rem;
    }

    form { background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #27ae60; color: #fff; padding: 10px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #1e8449; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #2c3e50; color: #fff; }
        .alert { padding: 10px; margin-bottom: 20px; border-radius: 5px; }
        .success { background: #2ecc71; color: white; }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav>
    <h1>PerpusKu</h1>
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#books">Daftar Buku</a></li>
      <li><a href="#form">Peminjaman</a></li>
      <li><a href="#about">Tentang</a></li>
    </ul>
  </nav>

  <!-- Hero -->
  <section class="hero" id="home">
    <div>
      <h2>Selamat Datang di PerpusKu</h2>
      <p>Pinjam buku favoritmu dengan mudah, cepat, dan gratis!</p>
      <button onclick="scrollToForm()">Pinjam Sekarang</button>
    </div>
  </section>

  <!-- Book List -->
  <section class="books" id="books">
    <h3>Daftar Buku</h3>
    <div class="book-grid">
      <div class="book-card">
        <img src="https://picsum.photos/200/300?book1" alt="Buku 1">
        <h4>Belajar JavaScript</h4>
        <p>Panduan lengkap untuk pemula.</p>
      </div>
      <div class="book-card">
        <img src="https://picsum.photos/200/300?book2" alt="Buku 2">
        <h4>Dasar-dasar CSS</h4>
        <p>Desain web lebih menarik dengan CSS.</p>
      </div>
      <div class="book-card">
        <img src="https://picsum.photos/200/300?book3" alt="Buku 3">
        <h4>HTML5 Modern</h4>
        <p>Pemahaman mendalam HTML terbaru.</p>
      </div>
    </div>
  </section>

  <section>
  <h1>Formulir Peminjaman Buku</h1>

@if(session('success'))
    <div class="alert success">{{ session('success') }}</div>
@endif

<!-- <form action="{{ route('peminjaman.store') }}" method="POST"> -->
  <form>
    @csrf
    <label for="nama">Nama Peminjam</label>
    <input type="text" name="nama" required>

    <label for="buku">Pilih Buku</label>
    <select name="buku" required>
        <option value="">-- Pilih Buku --</option>
        <option>Belajar JavaScript</option>
        <option>Dasar-dasar CSS</option>
        <option>HTML5 Modern</option>
    </select>

    <label for="tanggal">Tanggal Peminjaman</label>
    <input type="date" name="tanggal" required>

    <button type="submit">Ajukan Peminjaman</button>
</form>

<h2>Data Peminjaman</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Buku</th>
        <th>Tanggal</th>
        <th>Dibuat</th>
    </tr>
    <!-- @forelse($peminjamans as $p) -->
    <tr>
        <!-- <td>{{ $p->id }}</td>
        <td>{{ $p->nama }}</td>
        <td>{{ $p->buku }}</td>
        <td>{{ $p->tanggal }}</td>
        <td>{{ $p->created_at->format('d-m-Y H:i') }}</td> -->
    </tr>
    <!-- @empty -->
    <tr>
        <td colspan="5">Belum ada data peminjaman.</td>
    </tr>
    <!-- @endforelse -->
</table>
  </section>

  <!-- Footer -->
  <footer id="about">
    <p>&copy; 2025 PerpusKu - Sistem Peminjaman Buku</p>
  </footer>

  <script>
    function scrollToForm() {
      document.getElementById("form").scrollIntoView({behavior: "smooth"});
    }

    document.getElementById("borrowForm").addEventListener("submit", function(e) {
      e.preventDefault();
      let name = document.getElementById("name").value;
      let book = document.getElementById("book").value;
      let date = document.getElementById("date").value;

      if(name && book && date) {
        alert("Peminjaman berhasil!\nNama: " + name + "\nBuku: " + book + "\nTanggal: " + date);
        this.reset();
      }
    });
  </script>
</body>
</html>
