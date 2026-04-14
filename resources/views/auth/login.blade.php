<x-guest-layout>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #e9f6f4;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('{{ url('/').'/assets_new/img/login-bg.jpeg' }}') no-repeat center center/cover;
        }

        .page-wrapper {
            width: 90%;
            max-width: 1100px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;            
        }       

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
        }

        .logo img {
            height: 45px;
        }

        .lang-btn {
            background: #1f7f7a;
            color: #fff;
            border: none;
            padding: 6px 16px;
            border-radius: 20px;
            cursor: pointer;
        }

        .content {
            display: flex;
            padding: 30px 40px 60px;
        }

        .illustration {
            width: 50%;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .circle-bg {
            width: 420px;
            height: 420px;
            background: linear-gradient(135deg, #7fdad3, #4fbdb5);
            border-radius: 50%;
            position: absolute;
        }

        .illustration img {
            width: 280px;
            z-index: 2;
        }

        .login-box {
            width: 46%;
            padding: 30px;
        }

        .welcome-text h2 {
            color: #2ba7a1;
            font-weight: 600;
        }

        .welcome-text p {
            font-size: 14px;
            color: #888;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 13px;
            position: relative;
        }

        .input-group .icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            width: 20px;
            opacity: 0.6;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border-radius: 25px;
            border: 1px solid #ddd;
            outline: none;
            font-size: 14px;
        }

        .input-group input.error {
            border-color: #e74c3c;
        }

        .error-text {
            font-size: 12px;
            color: #e74c3c;
            margin: 5px 0 12px 15px;
            display: none;
        }

        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0 20px;
            font-size: 13px;
        }

        .forgot {
            color: #2ba7a1;
            text-decoration: none;
        }

        .login-btn {
            padding: 12px 40px;
            background: #2ba7a1;
            border: none;
            color: #fff;
            border-radius: 25px;
            font-size: 14px;
            cursor: pointer;
        }

        @media (max-width: 900px) {
            .content {
                flex-direction: column;
            }

            .illustration,
            .login-box {
                width: 100%;
            }
        }

        .navbar {
            display: flex;
            justify-content: flex-end;
            /* moves content to right */
            align-items: center;
            padding: 20px 40px;
        }

        @media (max-width: 900px) {
            .divider {
                display: none;
            }
        }

        .divider {
            width: 2px;
            background: linear-gradient(to bottom,
                    transparent,
                    #b2dfdb,
                    transparent);
            margin: 0 30px;
        }

        /* new css */
        .page-wrapper-n{
            position: relative;
        }
        .page-wrapper-n .login-img-n{
            position: absolute;
            top: 0;
            left: 0;
            width: 50%;
            z-index: 0;
        }
        .content-n{
            position: relative;
            justify-content: end;
        }
        .login-box-n{
            padding: 0;
        }
        .login-box-n .logo{
            padding-bottom: 10px;
        }
        .login-box-n .logo img{
            height: 80px;
        }
        .login-box-n .welcome-text h2{
            margin-bottom: 0;
        }
        .navbar-n{
            padding: 15px 40px 0 0;
        }
        /* new css */
    </style>
    <div class="page-wrapper page-wrapper-n">

        <img src="{{ url('/').'/assets_new/img/login-img.jpeg' }}" alt="" class="login-img-n">

        <!-- <div class="navbar navbar-n">
            <button class="lang-btn">EN</button>
        </div> -->

        <div class="content content-n">

            <!-- <div class="illustration">
                <div class="circle-bg"></div>
                <img src="{{ url('/').'/assets_new/img/login-img.jpeg' }}" alt="">
            </div> -->
            <div class="divider"></div>
            <div class="login-box login-box-n">
                <x-auth-session-status class="mb-4" :status="session('status')" />
                <div class="logo">
                    <img src="{{ url('/').'/assets_new/img/login.png' }}" alt="Logo">
                </div>
                <div class="welcome-text">
                    <h2>Welcome Back</h2>
                    <p>Sign in your peaceful space</p>
                </div>

                <form id="loginForm" method="POST" action="{{ route('login') }}" class="login-form">
 @csrf
                    <div class="input-group">
                        <img class="icon" src="{{ url('/').'/assets_new/img/747376.png' }}">
                        <input class="input-n"  type="text" name="username" value="{{ old('username') }}" id="username" placeholder="Email" required>
                    </div>
                      @error('username')
                        <div class="error  text-danger" id="emailError">{{ $message }}</div>
                    @enderror

                    <div class="input-group">
                        <img class="icon" src="{{ url('/').'/assets_new/img/3064155.png' }}">
                        <input class="input-n"   type="password" name="password" id="password"  placeholder="Password" required>
                    </div>
                     @error('password')
                        <div class="error text-danger" id="passwordError">{{ $message }}</div>
                    @enderror

                    <div class="options-row">
                        <label>
                            <input type="checkbox"  name="remember"> Remember me
                        </label>&nbsp;&nbsp;&nbsp;&nbsp;
                        <a class="forgot" href="{{ route('password.request') }}">Forgot your password?</a>
                    </div>

                    <button type="submit" id="btn_submit" class="login-btn">Login</button>
                </form>

            </div>

        </div>

    </div>

</x-guest-layout>
