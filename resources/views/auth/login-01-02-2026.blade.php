<x-guest-layout>
    
<div class="login-page-wrap">
        <div class="login-page-content">
            <div class="login-box">
                <div class="item-logo">
                    <img src="{{ url('/') . PUBLIC_URL }}img/logo.png" alt="logo">
                </div>
                <form id="loginForm" method="POST" action="{{ route('login') }}" class="login-form">
                   @csrf

                    <div class="form-group">
                        <label>Username</label>
                        <input type="email"  name="email" id="email" value="{{old('email')}}" placeholder="Enter email" class="form-control input-n">
                        <i class="far fa-envelope"></i>

                    </div>
                     @error('email')
                    <span class="error text-danger" id="emailError">{{ $message }}</span>
                @enderror
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" id="password" placeholder="Password"  class="form-control input-n">
                        <i class="fas fa-lock"></i>
                    </div>
                     @error('password')
                    <span class="error text-danger" id="passwordError">{{ $message }}</span>
                @enderror
                    <div class="form-group d-flex align-items-center justify-content-between">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input"  name="remember" id="remember">
                            <label for="remember" class="form-check-label">Remember Me</label>
                        </div>
                        {{-- <a href="{{ route('password.request') }}" class="forgot-btn">Forgot Password?</a> --}}
                    </div>
                    <div class="form-group">
                        <button type="submit" id="btn_submit" class="login-btn">Login</button>
                    </div>
                </form>
                {{-- <div class="login-social">
                    <p>or sign in with</p>
                    <ul>
                        <li><a href="#" class="bg-fb"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#" class="bg-twitter"><i class="fab fa-twitter"></i></a></li>
                        <li><a href="#" class="bg-gplus"><i class="fab fa-google-plus-g"></i></a></li>
                        <li><a href="#" class="bg-git"><i class="fab fa-github"></i></a></li>
                    </ul>
                </div> --}}
            </div>
            {{-- <div class="sign-up">Don't have an account ? <a href="#">Signup now!</a></div> --}}
        </div>
    </div>
</x-guest-layout>
