<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Daftar Harga - Spider Wash</title>

<style>

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial, sans-serif;
}

body{
  background:#f3f3f3;
  display:flex;
  justify-content:center;
  padding:30px 0;
}

.phone{
  width:412px;
  background:linear-gradient(to bottom,#990000,#c62828);
  border-radius:25px;
  padding:20px;
  position:relative;
}

.logo{
  font-size:22px;
  font-weight:bold;
  margin-bottom:15px;
}

.logo .white{
  color:white;
}

.logo .black{
  color:black;
}

.card{
  background:white;
  border-radius:20px;
  padding:20px;
  width:90%;
  margin:auto;
}

.title{
  font-size:28px;
  font-weight:bold;
  margin-bottom:5px;
}

.sub{
  font-size:14px;
  color:#666;
  margin-bottom:25px;
}

.section{
  margin-bottom:25px;
}

.section h3{
  font-size:18px;
  margin-bottom:12px;
}

.item{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:10px;
}

.item-left{
  display:flex;
  align-items:center;
  gap:10px;
}

.item label{
  font-size:15px;
}

.price{
  font-size:15px;
  font-weight:bold;
}

.service-card{
  background:#fafafa;
  border-radius:15px;
  padding:15px;
  border:1px solid #ddd;
}

.service-option{
  display:block;
  margin-top:12px;
  font-size:14px;
}

.bottom{
  display:flex;
  justify-content:flex-end;
  margin-top:20px;
}

.btn-send{
  width:140px;
  padding:10px;
  border:none;
  border-radius:12px;
  background:white;
  color:black;
  font-size:16px;
  font-weight:bold;
  cursor:pointer;
  transition:0.3s;
}
.back{
  position:absolute;
  bottom:20px;
  left:20px;
  color:white;
  font-size:30px;
  text-decoration:none;
  font-weight:bold;
}
</style>
</head>

<body>

<form action="total.php" method="POST">

  <div class="phone">

   <div class="logo">
  <span class="white">SPIDER</span>
  <span class="black">WASH</span>
</div>

    <!-- CARD -->
    <div class="card">

      <div class="title">DAFTAR HARGA</div>
      <div class="sub">(KARPET, SOFA, SPRINGBED)</div>

      <!-- KARPET -->
     <!-- KARPET -->
<div class="section">

  <h3>KARPET / M2</h3>

  <div class="item">
    <div class="item-left">
      <input type="checkbox"
      name="barang[]"
      value="Karpet Tipis|10000">

      <label>TIPIS</label>
    </div>

    <div class="price">Rp10rb</div>
  </div>

  <div class="item">
    <div class="item-left">
      <input type="checkbox"
      name="barang[]"
      value="Karpet Standar|16000">

      <label>STANDAR</label>
    </div>

    <div class="price">Rp16rb</div>
  </div>

  <div class="item">
    <div class="item-left">
      <input type="checkbox"
      name="barang[]"
      value="Karpet Tebal|22000">

      <label>TEBAL</label>
    </div>

    <div class="price">Rp22rb</div>
  </div>

  <div class="item">
    <div class="item-left">
      <input type="checkbox"
      name="barang[]"
      value="Karpet Premium|26000">

      <label>PREMIUM</label>
    </div>

    <div class="price">Rp26rb</div>
  </div>

</div>

<!-- SOFA -->
<div class="section">

  <h3>SOFA</h3>

  <div class="item">
    <div class="item-left">
      <input type="checkbox"
      name="barang[]"
      value="Sofa Sedang|70000">

      <label>SOFA SEDANG</label>
    </div>

    <div class="price">Rp70rb</div>
  </div>

  <div class="item">
    <div class="item-left">
      <input type="checkbox"
      name="barang[]"
      value="Sofa Besar|75000">

      <label>SOFA BESAR</label>
    </div>

    <div class="price">Rp75rb</div>
  </div>

  <div class="item">
    <div class="item-left">
      <input type="checkbox"
      name="barang[]"
      value="Sofabed|200000">

      <label>SOFABED</label>
    </div>

    <div class="price">Rp200rb</div>
  </div>

</div>

<!-- SPRINGBED -->
<div class="section">

  <h3>SPRINGBED</h3>

  <div class="item">
    <div class="item-left">
      <input type="checkbox"
      name="barang[]"
      value="Springbed Ukuran 90|200000">

      <label>UKURAN 90</label>
    </div>

    <div class="price">Rp200rb</div>
  </div>

  <div class="item">
    <div class="item-left">
      <input type="checkbox"
      name="barang[]"
      value="Springbed Ukuran 120|250000">

      <label>UKURAN 120</label>
    </div>

    <div class="price">Rp250rb</div>
  </div>

  <div class="item">
    <div class="item-left">
      <input type="checkbox"
      name="barang[]"
      value="Springbed Ukuran 160|300000">

      <label>UKURAN 160</label>
    </div>

    <div class="price">Rp300rb</div>
  </div>

</div>

<!-- PENGIRIMAN -->
<div class="section service-card">

  <h3>PENGIRIMAN KARPET</h3>

  <label class="service-option">
    <input type="radio" name="kirim"
    value="Antar Sendiri" required>

    Antar sendiri ke tempat laundry (Gratis)
  </label>

  <label class="service-option">
    <input type="radio" name="kirim"
    value="Dijemput Kurir">

    Dijemput kurir Spider Wash (+Rp2.000/km)
  </label>

</div>

<!-- PENGAMBILAN -->
<div class="section service-card">

  <h3>PENGAMBILAN SETELAH SELESAI</h3>

  <label class="service-option">
    <input type="radio" name="ambil"
    value="Ambil Sendiri" required>

    Ambil sendiri (Gratis)
  </label>

  <label class="service-option">
    <input type="radio" name="ambil"
    value="Diantar Rumah">

    Diantar ke rumah (+Rp2.000/km)
  </label>

</div>
</div>


    <!-- BUTTON DI LUAR CARD -->
    <div class="bottom">

      <button class="btn-send" type="submit">
        Send Order ⟶
      </button>

    </div>
    <a href="cek_ulang.php" class="back">
    <
  </a>

</form>

</body>
</html>