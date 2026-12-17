<!DOCTYPE html>
<html lang="en" dir="ltr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign In</title>
<style>body{margin:0;font-family:Tahoma;background:#18283a;display:grid;place-items:center;height:100vh;color:#243342}.box{background:white;width:min(380px,90%);padding:30px;border-radius:16px}.box h1{margin-top:0}.box h1 span{color:#bd2f32}.field{margin:12px 0}.field input{width:100%;padding:12px;border:1px solid #ddd;border-radius:8px}.btn{width:100%;padding:12px;border:0;border-radius:8px;background:#bd2f32;color:white;font-weight:bold}.error{background:#fee;color:#a22;padding:10px;border-radius:8px}.hint{font-size:12px;color:#777;text-align:center}</style></head>
<body><div class="box"><h1>Al Haramin <span>Butcher Shop</span></h1><p>Shop and Sales Management System</p>
@if($errors->any())<div class="error">{{ $errors->first() }}</div>@endif
<form method="POST">@csrf<div class="field"><label>Email Address</label><input type="email" name="email" value="{{ old('email') }}" required></div><div class="field"><label>Password</label><input type="password" name="password" required></div><button class="btn">Sign In</button></form>
<p class="hint">Manager: manager@butcher.test<br>Worker: worker@butcher.test<br>Password: password</p></div></body></html>
