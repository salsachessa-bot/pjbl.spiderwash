<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home Spider Wash</title>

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
  height:917px;
  background:#990000;
  position:relative;
  overflow-y:auto;
  border-radius:20px;
}

    .logo{
      position:absolute;
      top:10px;
      left:10px;
      font-size:15px;
      font-weight:bold;
      z-index:10;
    }

    .logo .red{
      color:white;
    }

    .logo .black{
      color:black;
    }

    /* ICON */
    .notif{
      position:absolute;
      top:15px;
      right:15px;
      width:22px;
      height:22px;
      border:2px solid white;
      border-radius:4px;
    }

.hello{ position:absolute;
 top:55px; width:100%; 
 text-align:center; 
 color:white; 
 font-size:16px; }

 .menu-card{
      width:320px;
      height:150px;
      background:#d9d9d9;
      border-radius:12px;
      margin:auto;
      margin-top:100px;
      position:relative;
      overflow:hidden;
    }

    .menu-card img{
      width:100%;
      height:100%;
      object-fit:cover;
    }

   .menu-text{
  position:absolute;
  bottom:18px;
  left:18px;
  color:white;
  font-size:18px;
  font-weight:bold;
}

    /* STATUS */
    .status-card{
      width:320px;
      height:150px;
      background:#d9d9d9;
      border-radius:12px;
      margin:auto;
      margin-top:20px;
      position:relative;
      overflow:hidden;
    }

    .status-card img{
      width:100%;
      height:100%;
      object-fit:cover;
    }

   .status-text{
  position:absolute;
  bottom:18px;
  left:18px;
  color:white;
  font-size:18px;
  font-weight:bold;
}


    /* TESTIMONI */
    .judul{
      text-align:center;
      color:white;
      margin-top:18px;
      font-size:15px;
    }

    .review{
      width:300px;
      background:white;
      border-radius:10px;
      padding:15px;
      margin:auto;
      margin-top:5px;
    }

.bintang{ color:black;
 font-size:14px; 
 margin-bottom:10px; }
 
 .review h3{
  font-size:20px;
  margin-top:5px;
  margin-bottom:12px;
}
.review p{ font-size:12px; 
color:#555;
 margin-bottom:15px; } 
 
 .user{ display:flex; 
 align-items:center; 
 gap:10px; } 

.user img{ width:35px;
 height:35px; 
 border-radius:50%; } 
 
 .nama{ font-size:12px; } 

.footer { width: 100%; 
height: auto;
 min-height: 80px;
 background: #7a0000; 
 position: absolute; 
 bottom: 0; color: white; 
 display: flex; 
 justify-content: center; 
 align-items: center; 
 text-align: center; 
 padding: 15px 0; }

.footer div { font-size: 13px; 
line-height: 1.6; 
font-weight: normal; }


  </style>

</head>
<body>

<div class="phone">


  <div class="logo">
    <span class="red">SPIDER</span>
    <span class="black">WASH</span>
  </div>

  <div class="notif"></div>
  <div class="hello">
    Halo, Agus!
  </div>
 <a href="datadiri.php" class="link-card">

  <div class="menu-card">

    <img src="pel.avif">

    <div class="menu-text">
      MEMBUAT PESANAN
    </div>

  </div>

</a>

  <div class="status-card">
    <img src="keluarga.avif">

    <div class="status-text">
      STATUS
    </div>

  </div>

  <div class="judul">
    BUKTI PEKERJAAN
  </div>

  <div class="review">

    <div class="bintang">
      ☆☆☆☆☆
    </div>

    <h3>SANGAT BAGUS!!</h3>

    <p>
      Hasilnya dan wangi!
    </p>

    <div class="user">

      <img src="user.png">

      <div class="nama">
        Ninyktoko<br>
        1-12, 2009
      </div>

    </div>

  </div>
  <div class="review">

    <div class="bintang">
      ☆☆☆☆☆
    </div>

    <h3>Saya menyukai hasilnya</h3>

    <p>
      Noda benar benar hilang, sangat di rekomendasikan.
    </p>

    <div class="user">

      <img src="user.png">

      <div class="nama">
        Alltopglobal<br>
        10-27, 2009
      </div>

    </div>

  </div>

  <div class="footer">

  <div>
    Bikin karpet fresh dan wangi?<br>
    Laundry kami solusinya!<br><br>

    Karpet anda wangi, hidup juga rapi!
  </div>

</div>

</div>
</div>

</body>
</html>