<x-app-layouts title="Login Elearning">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

/* BACKGROUND FULL CENTER */
body{
    min-height:100vh;
    background:linear-gradient(120deg,#071c3c,#0c2d63);
    display:flex;
    align-items:center;
    justify-content:center;
}

/* WRAPPER LEBIH KECIL */
.login-container{
    width:720px; /* diperkecil */
    max-width:95%;
    min-height:430px;
    display:flex;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 35px 80px rgba(0,0,0,.35);
}

/* ================= LEFT ================= */
.left-side{
    width:50%;
    background:linear-gradient(160deg,#081a35,#0c2d63);
    color:white;
    padding:45px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    position:relative;
}

.left-side::before{
    content:"";
    position:absolute;
    inset:0;
    background:url('https://www.transparenttextures.com/patterns/cubes.png');
    opacity:.15;
}

.left-side small{
    letter-spacing:2px;
    opacity:.8;
    font-weight:500;
}

.left-side h1{
    font-size:34px;
    margin:16px 0;
    font-weight:700;
}

.left-side p{
    opacity:.9;
    line-height:1.6;
    font-weight:500;
    font-size:14px;
}

/* ================= RIGHT ================= */
.right-side{
    width:50%;
    background:#f1f5ff; /* hilangkan putih mencolok */
    padding:40px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.right-side h2{
    font-weight:700;
    margin-bottom:25px;
    color:#1e3a8a;
}

/* INPUT */
.input-group{
    position:relative;
    margin-bottom:16px;
}

.input-group i{
    position:absolute;
    left:16px;
    top:16px;
    color:#6b7280;
}

.form-control{
    width:100%;
    height:48px;
    border-radius:10px;
    border:1px solid #cbd5e1;
    padding-left:45px;
    font-weight:500;
    outline:none;
    background:#fff;
}

.form-control:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,.2);
}

/* ROW */
.login-row{
    display:flex;
    justify-content:space-between;
    font-size:13px;
    margin:8px 0 20px;
}

/* BUTTON LOGIN */
.btn-login{
    width:100%;
    height:46px;
    border:none;
    border-radius:25px;
    background:linear-gradient(90deg,#2563eb,#1d4ed8);
    color:white;
    font-weight:700;
    letter-spacing:1px;
    transition:.3s;
}
.btn-login:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(0,0,0,.25);
}

/* COPYRIGHT */
.copyright{
    text-align:center;
    font-size:12px;
    margin-top:18px;
    color:#777;
}

/* RESPONSIVE */
@media(max-width:760px){
    .login-container{
        flex-direction:column;
        width:420px;
    }
    .left-side{
        width:100%;
        text-align:center;
        padding:35px 25px;
    }
    .right-side{
        width:100%;
        padding:35px 25px;
    }
}
</style>

<div class="login-container">

    <!-- LEFT -->
    <div class="left-side">
        <small>E-LEARNING PORTAL</small>
        <h1>WELCOME BACK</h1>
        <p>
            E-Learning SMK Bina Patria 1 Sukoharjo.  
            Silakan login untuk melanjutkan pembelajaran.
        </p>
    </div>

    <!-- RIGHT -->
    <div class="right-side">
        <h2>Login Account</h2>

        <x-alert />

        <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" class="form-control"
                   placeholder="Email Address" required autofocus>
        </div>

        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" class="form-control"
                   placeholder="Password" required>
        </div>

        <div class="login-row">
            <label><input type="checkbox" name="remember"> Remember me</label>
            <a href="{{ route('forgot.password') }}">Forgot password?</a>
        </div>

        <button type="submit" class="btn-login">LOGIN</button>

        <div class="copyright">
            © 2026 SMK Bina Patria 1 Sukoharjo
        </div>

        </form>
    </div>

</div>

</x-app-layouts>