<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Scholarship Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                  url('img.png') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: white;
    }
    .portal-box {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.5);
      animation: fadeIn 1s ease-in-out;
    }
    h1 {
      font-weight: bold;
      font-size: 3rem;
      text-shadow: 2px 2px 10px black;
      color: #ffcc00;
    }
    .lead {
      font-style: italic;
      font-size: 1.3rem;
      margin-bottom: 30px;
    }
    .btn {
      padding: 12px 24px;
      font-size: 1.1rem;
      border-radius: 50px;
      transition: 0.3s;
    }
    .btn:hover {
      transform: scale(1.05);
      box-shadow: 0 5px 15px rgba(0,0,0,0.4);
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="portal-box text-center">
      <h1>Scholarship Portal</h1>
      <p class="lead">"Learn Today , Lead Tomorrow"</p>
      <div>
        <a href="login.php" class="btn btn-primary m-2">🎓 Student Login</a>
        <a href="register.php" class="btn btn-success m-2">📝 Student Register</a>
        <a href="admin_login.php" class="btn btn-dark m-2">⚙️ Admin Login</a>
      </div>
    </div>
  </div>
</body>
</html>
