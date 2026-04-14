<x-guest-layout>

        <form id="loginForm" method="POST" action="{{ route('login') }}" accept-charset="utf-8">
                   @csrf                                                                              
            <div class="form-group ">
                <div class="input-group input-group-icon">
                    <span class="input-group-addon">
                        <span class="icon">
                            <i class="far fa-user"></i>
                        </span>
                    </span>
                    <input type="text" class="form-control" name="email" id="email" value="{{old('email')}}" placeholder="Username" />
                </div>
                @error('email')
                    <span class="error" id="emailError">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group ">
                <div class="input-group input-group-icon">
                    <span class="input-group-addon">
                        <span class="icon"><i class="fas fa-unlock-alt"></i></span>
                    </span>
                    <input type="password" class="form-control input-rounded" name="password" id="password" placeholder="Password" />
                </div>
                @error('password')
                    <span class="error" id="passwordError">{{ $message }}</span>
                @enderror
            </div>

            <div class="forgot-text">
                <div class="checkbox-replace">
                    <label class="i-checks"><input type="checkbox" name="remember" id="remember"><i></i> Remember</label>
                </div>
                <div class="">
                    <a href="{{ route('password.request') }}">Lose Your Password?</a>
                </div>
            </div>
            <div class="form-group">
                <button type="submit" id="btn_submit" class="btn btn-block btn-round">
                    <i class="fas fa-sign-in-alt"></i> <span class="btn-text">{{ __('Log in') }}</span>  <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span></button>
            </div>
            <div class="sign-footer">
                <p>© {{date('Y')}} School Management - Developed by Hemant Sharma</p>
            </div>
        </form>                       
</x-guest-layout>