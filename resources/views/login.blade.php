<!DOCTYPE html>
<html>
<head>
    <title>Foodpanda Login</title>
</head>
<style>
body{background:#f4f6f9;font-family:sans-serif}
.card{width:350px;margin:100px auto;padding:30px;background:white;border-radius:10px;box-shadow:0 5px 20px #ccc}
input{width:100%;padding:10px;margin:10px 0}
button{background:#007bff;color:white;padding:10px;width:100%;border:none}
</style>
<body>
    <div class="card">
        <h2>Login</h2>
         @if(session('error'))
            <p style="color:red">{{ session('error') }}</p>
        @endif

        <form method="POST" action="/login">
            @csrf
            <input type="email" name="email" placeholder="Email" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
