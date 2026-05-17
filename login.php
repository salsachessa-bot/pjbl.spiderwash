<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Spider Wash</title>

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
  align-items:center;
  min-height:100vh;
  padding:20px;
}

.phone{
  width:412px;
  height:917px;
  background:white;
  position:relative;
  overflow:hidden;
  border-radius:20px;
}
.logo{
  position:absolute;
  top:50px;
  left:5px;
  font-size:15px;
  font-weight:bold;
}

    .logo .red{
      color:red;
    }

    .logo .black{
      color:black;
    }

    /* GAMBAR */
.gambar{
  width: 300px;
  position:absolute;
  top:180px;   
  left:75px;
}

    /* CARD */
    .card{
      width:320px;
      height:520px;
      background:#b30000;
      border-radius:18px;
      position:absolute;
      top:350px;
      left:46px;
      padding:25px;
      color:white;
      text-align:center;
    }

    .card h1{
      font-size:32px;
      margin-top:5px;
      margin-bottom:10px; 
    }

    .card p{
      font-size:12px;
      line-height:18px;
      margin-bottom:30px;
    }

    /* INPUT */
    .input-box{
      margin-bottom:15px;
    }

    .input-box input{
      width:100%;
      height:45px;
      border:none;
      border-radius:4px;
      padding-left:12px;
      font-size:13px;
      outline:none;
    }

    /* BUTTON */
    .btn{
      width:100px;
      height:35px;
      border:none;
      border-radius:20px;
      background:#ff8800;
      color:white;
      font-size:13px;
      cursor:pointer;
      margin-top:10px;
    }

    /* ICON */
    .icon{
      margin-top:12px;
      font-size:15px;
    }

    /* FORGOT */
    .forgot{
      margin-top:55px;
      font-size:10px;
    }

    .forgot a{
      color:white;
      text-decoration:none;
    }

  </style>

</head>

<body>

<div class="phone">

  <div class="logo">
    <span class="red">SPIDER</span><span class="black">WASH</span>
  </div>

  <img 
    src="cuci karpet.webp"
    class="gambar"
  >

  <div class="card">

    <h1>Masuk Akun</h1>

    <p>
      Silahkan login ke Akun kamu<br>
      untuk memesan!
    </p>

    <form action="home page.php" method="POST"> 

      <div class="input-box">
        <input type="email" placeholder="Email">
      </div>

      <div class="input-box">
        <input type="password" placeholder="Password">
      </div>

     <button type="submit" class="btn">
  Login
</button>
    </form>

    <div class="icon">
      ✉
    </div>

    <div class="forgot">
      <a href="#">
        forgot password?
      </a>
    </div>
  </div>

</div>

</body>
</html>