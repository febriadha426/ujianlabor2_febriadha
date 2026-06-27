<style>
  body {
    margin: 0;
    padding: 0;
    font-family: 'Trebuchet MS', Arial, sans-serif;
    background: #f5f5f5;
  }

  /* Container Menu - Dibuat lebih elegan dengan border-radius kapsul */
  .menu {
    width: 90%;
    margin: 20px auto 0;
    background: rgba(255, 255, 255, 0.9);
    padding: 10px;
    border-radius: 50px; 
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    border: 1px solid rgba(255, 255, 255, 0.5);
  }

  .menu ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    align-items: center;
    gap: 8px; /* Memberikan jarak antar tombol agar terlihat berdiri sendiri */
  }

  /* Gaya Tombol Umum - Dibuat melengkung penuh */
  .menu ul li a {
    display: block;
    padding: 10px 25px;
    text-decoration: none;
    color: #333;
    background: #ffffff;
    border: 1px solid #dcdcdc;
    border-radius: 25px; /* Efek visual tombol melengkung */
    font-size: 14px;
    transition: all 0.3s ease;
  }

  /* Efek Hover - Memberikan kesan tombol yang "terangkat" */
  .menu ul li a:hover {
    background: #3498db;
    color: #ffffff;
    border-color: #3498db;
    transform: translateY(-3px);
    box-shadow: 0 5px 10px rgba(52, 152, 219, 0.3);
  }

  /* Menu Aktif */
  .menu ul li a.active {
    background: #7daeea;
    color: #fff;
    border-color: #5d9cec;
    font-weight: bold;
  }

  /* Push tombol Logout ke kanan */
  .menu ul li.right {
    margin-left: auto;
  }

  /* Gaya Tombol Keluar */
  .menu ul li.right a {
    background: #fff;
    color: #e74c3c;
    border: 1px solid #e74c3c;
  }

  .menu ul li.right a:hover {
    background: #e74c3c;
    color: white;
    border-color: #e74c3c;
  }
</style>

<div class="menu">
  <ul>
    <li><a class="active" href="home.php">Home</a></li>
    <li><a href="pengguna.php">Pengguna</a></li>
    <li><a href="jabatan.php">Jabatan</a></li>
    <li><a href="karyawan.php">Karyawan</a></li>
    <li><a href="transaksi.php">Transaksi</a></li>
    <li><a href="laporan.php">Laporan</a></li>
    <li class="right"><a href="logout.php">Keluar</a></li>
  </ul>
</div>