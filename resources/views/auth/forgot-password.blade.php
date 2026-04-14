<x-guest-layout>

    <style>
        /* ---------------- General Styles ---------------- */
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
        }

        .page-wrapper {
            width: 90%;
            max-width: 420px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        /* Headings & text */
        h2 {
            text-align: center;
            color: #2ba7a1;
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            font-size: 14px;
            color: #777;
            margin-bottom: 25px;
        }

        /* Input & buttons */
        .input-group {
            margin-bottom: 15px;
            position: relative;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border-radius: 25px;
            border: 1px solid #ddd;
            font-size: 14px;
            outline: none;
        }

        .input-group input.error {
            border-color: #e74c3c;
        }

        .error-text {
            font-size: 12px;
            color: #e74c3c;
            margin-left: 15px;
            display: none;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #2ba7a1;
            border: none;
            color: #fff;
            border-radius: 25px;
            font-size: 14px;
            cursor: pointer;
            margin-top: 10px;
        }

        /* ---------------- Slide animation ---------------- */
        .fade-slide {
            animation: slideFade 0.4s ease forwards;
        }

        @keyframes slideFade {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* OTP timer & resend */
        .timer-text {
            font-size: 13px;
            color: #777;
            margin: 10px 0;
        }

        .resend-btn {
            background: transparent;
            border: none;
            color: #2ba7a1;
            font-size: 13px;
            cursor: pointer;
            padding: 0;
        }

        .resend-btn:disabled {
            color: #aaa;
            cursor: not-allowed;
        }

        /* OTP confirmed message */
        #otpConfirmed {
            text-align: center;
            margin-top: 15px;
            color: #2ba7a1;
            font-weight: 600;
        }

        #otpConfirmed svg {
            margin-bottom: 8px;
        }

        /* Final confirmation */
        #finalConfirmation {
            text-align: center;
            color: #2ba7a1;
            font-weight: 600;
            margin-top: 30px;
        }

        #finalConfirmation svg {
            margin-bottom: 10px;
        }

        #finalConfirmation button {
            margin-top: 20px;
            max-width: 200px;
        }
        .logo{
            width: 100%;
            text-align: center;
            margin-bottom: 20px;
        }
        .logo img{
            width:260px;
        }
    </style>

    <div class="page-wrapper">
    <x-auth-session-status class="mb-4" :status="session('status')" />
     <div class="logo">
                    <img src="{{ url('/').'/assets_new/img/login.png' }}" alt="Logo">
                </div>
        <h2>Forgot Password</h2>
        <p>Verify your Email</p>
        <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- MOBILE NUMBER -->
        <div class="input-group" id="mobileInputGroup">
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
 autofocus required />
            {{-- <input class="input-n" type="tel" id="mobile" placeholder="Registered Mobile Number" /> --}}
        </div>
            <x-input-error :messages="$errors->get('email')"  id="mobileError" class="mt-2 text-danger" />

        {{-- <div class="error-text" id="mobileError">Mobile number not linked to any account</div> --}}

        <button class="btn" id="sendOtpBtn" type="submit">Send Reset Link</button>


    </div>
    <!-- Session Status -->

    {{-- <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form> --}}
</x-guest-layout>
