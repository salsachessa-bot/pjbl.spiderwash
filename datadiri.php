   <?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $_SESSION['order_data'] = $_POST;

    header("Location: cek_ulang.php");
    exit();
}

$data = $_SESSION['order_data'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alamat Pemesanan</title>
  <link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<link rel="stylesheet"
href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css"/>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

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
  align-items:flex-start;
  min-height:100vh;
  padding:20px 0;
  overflow-y:auto;
}

.phone{
  width:412px;
  min-height:100vh;
  background:#990000;
  position:relative;
  border-radius:20px;
  padding-bottom:30px;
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

    /* CARD */
    .card{
      width:360px;
      background:#990000;
      border-radius:20px;
      margin:auto;
      margin-top:70px;
      padding:22px;
    }
    .card {
  position: relative;
  z-index: 1;
}

    /* INPUT */
    .input-box{
      margin-bottom:18px;
    }

    .input-box label{
      display:block;
      margin-bottom:8px;
      color:white;
      font-size:14px;
      font-weight:bold;
    }

    .input-box input,
    .input-box textarea,
    .input-box select{
      width:100%;
      padding:14px;
      border:none;
      border-radius:10px;
      background:white;
      font-size:14px;
      outline:none;
    }

    textarea{
      resize:none;
      height:80px;
    }

 #map{
  height:180px;
  width:100%;
  border-radius:15px;
  margin-top:15px;
}

.map iframe {
  pointer-events: none;
}
.btn-lokasi{
  width:100%;
  height:45px;
  border:none;
  border-radius:12px;
  background:#ffffff;
  color:#990000;
  font-size:16px;
  font-weight:bold;
  margin-bottom:20px;
  cursor:pointer;
}

  .bottom{
  position:absolute;
  bottom:15px;
  right: 20px;
}

.btn-send{
  background:white;
  color:black;
  border:none;
  border-radius:10px;
  padding:10px 10px;
  font-weight:bold;
  cursor:pointer;
}
.back{
  position:absolute;
  bottom:-10px;
  left:10px;
  color:white;
  font-size:20px;
  text-decoration:none;
}
  </style>
</head>

<body>

<div class="phone">

  <div class="logo">
    <span class="red">SPIDER</span>
    <span class="black">WASH</span>
  </div>

  <!-- CARD -->
  <div class="card">
<div id="notif" class="notif" style="display:none;">
  Cek ulang identitas!
</div>
    <form action="cek_ulang.php" method="POST">

      <div class="input-box">
  <label>Nama</label>
  <input type="text" name="nama"
  value="<?php echo $data['nama'] ?? ''; ?>"
  placeholder="Masukkan nama">
</div>

<div class="input-box">
  <label>No Telepon</label>
  <input type="text" name="nohp"
  value="<?php echo $data['nohp'] ?? ''; ?>"
  placeholder="Masukkan nomor">
</div>

<div class="input-box">
  <label>Kota / Kecamatan</label>
  <input type="text" name="kota"
  value="<?php echo $data['kota'] ?? ''; ?>"
  placeholder="Masukkan kota">
</div>

<div class="input-box">
  <label>Nama Jalan / Gedung / No Rumah</label>

  <textarea name="alamat"
  placeholder="Masukkan alamat lengkap"><?php echo $data['alamat'] ?? ''; ?></textarea>
</div>

<div class="input-box">
  <label>Jenis Barang</label>

  <select name="barang">

    <option value="Karpet"
    <?php if(($data['barang'] ?? '') == 'Karpet') echo 'selected'; ?>>
      Karpet
    </option>

    <option value="Sofa"
    <?php if(($data['barang'] ?? '') == 'Sofa') echo 'selected'; ?>>
      Sofa
    </option>

    <option value="Springbed"
    <?php if(($data['barang'] ?? '') == 'Springbed') echo 'selected'; ?>>
      Springbed
    </option>

  </select>
</div>

<div class="input-box">
  <label>Detail Barang</label>

  <textarea name="detail"
  placeholder="Contoh: kira kira tebal karpet"><?php echo $data['detail'] ?? ''; ?></textarea>
</div>

<div id="map"></div>

<input type="hidden" name="lat" id="lat">
<input type="hidden" name="lng" id="lng">

<style>

#map{
  height:180px;
  width:100%;
  border-radius:15px;
  margin-top:15px;
  margin-bottom:20px;
}

.bottom{
  position:absolute;
  bottom:15px;
  right:20px;
}

</style>

<script>

var semarangBounds = [
  [-7.50, 110.00],
  [-6.70, 110.80]
];

var map = L.map('map', {
  maxBounds: semarangBounds,
  maxBoundsViscosity:1.0
}).setView([-6.9904, 110.4229], 12);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution:'© OpenStreetMap'
}).addTo(map);

var marker;

// JIKA SUDAH ADA LOKASI TERSIMPAN
var savedLat = "<?php echo $data['lat'] ?? ''; ?>";
var savedLng = "<?php echo $data['lng'] ?? ''; ?>";

if(savedLat && savedLng){

  marker = L.marker([savedLat, savedLng]).addTo(map);

  map.setView([savedLat, savedLng], 15);

  document.getElementById('lat').value = savedLat;
  document.getElementById('lng').value = savedLng;
}

L.Control.geocoder({
  defaultMarkGeocode:false
})
.on('markgeocode', function(e){

  var center = e.geocode.center;

  map.setView(center, 15);

  if(marker){
    map.removeLayer(marker);
  }

  marker = L.marker(center).addTo(map);

  document.getElementById('lat').value = center.lat;
  document.getElementById('lng').value = center.lng;

})
.addTo(map);

</script>

<div class="bottom">
  <button class="btn-send" type="submit">
    Send Order ⟶
  </button>
</div>
 <a href="home page.php" class="back">
    <
  </a>


</form>

</body>
</html>