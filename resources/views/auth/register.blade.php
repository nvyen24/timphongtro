<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            display: flex;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            overflow: hidden;
            width: 800px;
            max-width: 95%;
        }
   
        .left {
    flex: 1;
    overflow: hidden;
}

.left img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

        .right {
            flex: 1;
            padding: 40px;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }
        .input-group input {
            width: 100%;
            padding: 12px 40px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }
        .input-group i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }
        .btn {
            width: 100%;
            background: #e53935;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn:hover {
            background: #d32f2f;
        }
        .terms {
            font-size: 12px;
            color: #555;
            margin-top: 15px;
        }
        .terms a {
            color: #e53935;
            text-decoration: none;
        }
        .login {
            margin-top: 15px;
        }
        .login a {
            color: #e53935;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="left">
         <img src="{{ asset('assets/background.jpg') }}" alt="Welcome Image">
    </div>
    <div class="right">
        <h2>Xin chào bạn<br>Đăng ký tài khoản mới</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="input-group">
                <i class="fa fa-user"></i>
                <input type="text" name="fullname" placeholder="Nhập họ và tên" required>
            </div>
            <div class="input-group">
                <i class="fa fa-envelope"></i>
                <input type="email" name="email" placeholder="Nhập email" required>
            </div>
            <div class="input-group">
                <i class="fa fa-phone"></i>
                <input type="text" name="phone_number" placeholder="Nhập số điện thoại" required>
            </div>
            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" placeholder="Nhập mật khẩu" required>
            </div>

            <button type="submit" class="btn">Tiếp tục</button>
        </form>

        <div class="terms">
            Bằng việc tiếp tục, bạn đồng ý với 
            <a href="#">Điều khoản sử dụng</a>, 
            <a href="#">Chính sách bảo mật</a>, 
            <a href="#">Quy chế</a>, 
            <a href="#">Chính sách</a> của chúng tôi.
        </div>
        <div class="login">
            Đã có tài khoản? <a href="/login">Đăng nhập tại đây</a>
        </div>
    </div>
</div>
</body>
</html>
