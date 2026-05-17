<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['order_data'] = $_POST;
}

$data = $_SESSION['order_data'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SPIDER WASH</title>

<style>

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial, sans-serif;
}

body{
  background:#ffffff;
  display:flex;
  justify-content:center;
  padding:20px 0;
}

.phone{
  width:412px;
  min-height:100vh;
  background:#990000;
  border-radius:20px;
  position:relative;
  padding:80px 20px 30px;
}

 /* LOGO */
    .logo{
      position:absolute;
      top:12px;
      left:12px;
      font-size:15px;
      font-weight:bold;
    }

    .logo .red{
      color:white;
    }

    .logo .black{
      color:black;
    }

/* FORM */
.card{
   margin-top:5px;
}

.input-box{
  margin-bottom:18px;
}

.input-box label{
  display:block;
  color:white;
  margin-bottom:8px;
  font-size:14px;
  font-weight:bold;
}

.input-box input,
.input-box textarea,
.input-box select{
  width:100%;
  padding:14px;
  border:none;
  border-radius:12px;
  background:white;
  outline:none;
  font-size:14px;
}
.input-box select:disabled{
  background:white;
  color:black;
  opacity:1;
}

textarea{
  resize:none;
  height:80px;
}

.map{
  width:100%;
  height:170px;
  border-radius:15px;
  overflow:hidden;
  margin-top:10px;
  margin-bottom:20px;
}

.map iframe{
  width:100%;
  height:170px;
  border:0;
}


/* POPUP */
.popup{
  position:absolute;
  top:50%;
  left:50%;
  transform:translate(-50%, -50%);
  width:320px;
  background:white;
  border-radius:22px;
  padding:20px;
  box-shadow:0 10px 25px rgba(0,0,0,0.25);
}

.popup-icon{
  width:35px;
  height:35px;
  border:2px solid #999;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  color:#999;
  font-weight:bold;
  margin-bottom:10px;
}

.popup h2{
  font-size:34px;
  line-height:35px;
  color:#444;
  margin-bottom:10px;
}

.popup p{
  color:#888;
  font-size:15px;
  margin-bottom:20px;
}

.back{
  position:absolute;
  bottom:10px;
  left:20px;
  color:white;
  font-size:24px;
  text-decoration:none;
}
.btn-area{
  margin-top:15px;
}

.btn-lanjut{
  width:50%;
  padding:8px;
  background:#767676;
  color:black;
  border:none;
  border-radius:10px;
  font-size:16px;
  font-weight:bold;
  cursor:pointer;
}

</style>
</head>

<body>

<div class="phone">

   <div class="logo">
    <span class="red">SPIDER</span>
    <span class="black">WASH</span>
  </div>


  <!-- POPUP -->
  <div class="popup">

    <div class="popup-icon">
      i
    </div>

    <h2>
      CEK ULANG <br>
      IDENTITAS!
    </h2>

    <p>
  Cek ulang sebelum anda mulai memesan!
</p>

<div class="btn-area">
  <form action="daftarharga.php" method="POST">
    <button type="submit" class="btn-lanjut">
      lanjut
    </button>
  </form>
</div>

</div> <!-- PENUTUP POPUP -->

<!-- FORM -->
<div class="card">
  <div class="input-box">
    <label>Nama</label>
    <input type="text"
    value="<?php echo $data['nama']; ?>"
    readonly>
  </div>

  <div class="input-box">
    <label>No Telepon</label>
    <input type="text"
    value="<?php echo $data['nohp']; ?>"
    readonly>
  </div>

  <div class="input-box">
    <label>Kota / Kecamatan</label>
    <input type="text"
    value="<?php echo $data['kota']; ?>"
    readonly>
  </div>

  <div class="input-box">
    <label>Alamat</label>
    <textarea readonly><?php echo $data['alamat']; ?></textarea>
  </div>

  <div class="input-box">
    <label>Jenis Barang</label>

    <select disabled>
      <option>
        <?php echo $data['barang']; ?>
      </option>
    </select>
  </div>

  <div class="input-box">
    <label>Detail Barang</label>

    <textarea readonly><?php echo $data['detail']; ?></textarea>
  </div>

  <div class="map">

<iframe
width="100%"
height="170"
style="border:0; border-radius:15px;"
loading="lazy"
src="https://maps.google.com/maps?q=<?php echo $data['lat']; ?>,
<?php echo $data['lng']; ?>&z=15&output=embed">
</iframe>

</div>

  <a href="datadiri.php" class="back">
    <
  </a>

</div>
</body>
</html>