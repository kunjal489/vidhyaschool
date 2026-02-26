<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#2f2f37; /* Matte dark color */
        }

        .login-container{
            width:520px;              /* Bigger width */
            padding:60px 50px;        /* More spacing */
            background:#3b3b45;       /* Matte box color */
            border-radius:18px;
            box-shadow:0 20px 40px rgba(0,0,0,0.4);
            animation:fadeIn 0.8s ease forwards;
            transform:scale(0.9);
            opacity:0;
        }

        @keyframes fadeIn{
            to{
                transform:scale(1);
                opacity:1;
            }
        }

        .login-container h2{
            text-align:center;
            color:#ffffff;
            margin-bottom:35px;
            font-size:28px;
            font-weight:600;
            letter-spacing:1px;
        }

        .input-group{
            margin-bottom:25px;
        }

        .input-group input{
            width:100%;
            padding:16px 18px;
            border:none;
            outline:none;
            border-radius:10px;
            background:#4a4a55;
            color:#fff;
            font-size:15px;
            transition:0.3s ease;
        }

        .input-group input::placeholder{
            color:#bbb;
        }

        .input-group input:focus{
            background:#555566;
            box-shadow:0 0 0 2px #6c63ff;
        }

        .btn{
            width:100%;
            padding:15px;
            border:none;
            border-radius:10px;
            background:#6c63ff;
            color:#fff;
            font-weight:600;
            font-size:16px;
            cursor:pointer;
            transition:0.3s ease;
        }

        .btn:hover{
            background:#5a52e0;
            transform:translateY(-3px);
            box-shadow:0 10px 20px rgba(0,0,0,0.3);
        }

        .error{
            background:#ff4d4d;
            padding:12px;
            border-radius:8px;
            text-align:center;
            color:#fff;
            margin-bottom:20px;
            font-size:14px;
        }

        @media(max-width:600px){
            .login-container{
                width:90%;
                padding:40px 30px;
            }
        }

    </style>
</head>
<body>

<div class="login-container">
    <h2>Admin Login</h2>

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf

        <div class="input-group">
            <input type="email" name="email" placeholder="Enter Email" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Enter Password" required>
        </div>

        <button type="submit" class="btn">Login</button>
    </form>
</div>

</body>
</html>
