<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body {background:#000;color:white;font-family:Arial;}
.card {margin:60px auto;width:350px;padding:30px;background:#000000d0;border:2px solid gold;box-shadow:0 0 15px gold;border-radius:12px;}
input {width:100%;padding:12px;margin-bottom:15px;background:#000;border:1px solid gold;color:white;}
.btn {background:gold;color:black;padding:12px 20px;border:none;border-radius:8px;width:100%;}
</style>
</head>
<body>

<div class="card">
<h2 style="text-align:center;color:gold;">Admin Login</h2>
<form action="dashboard.php" method="POST">
<input name="username" placeholder="Username">
<input name="password" placeholder="Password" type="password">
<button class="btn">Login</button>
</form>
</div>

</body>
</html>