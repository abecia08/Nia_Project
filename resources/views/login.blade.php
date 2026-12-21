<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>IT-AIMS Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-body">
    <header class="login-header">
        <div class="login-brand">
            <img class="login-brand-logo" src="{{ asset('images/Seal_of_the_Office_of_the_President_of_the_Philippines.svg') }}" alt="Seal of the Office of the President of the Philippines">
            <img class="login-brand-logo" src="{{ asset('images/nia-logo.png') }}" alt="National Irrigation Administration logo">
            <div class="login-office-name">
                <span>Republic of the Philippines</span>
                <strong>OFFICE OF THE PRESIDENT</strong>
                <strong>NATIONAL IRRIGATION ADMINISTRATION</strong>
                <strong>CENTRAL OFFICE</strong>
            </div>
            <img class="login-bagong-logo" src="{{ asset('images/Bagong_Pilipinas_logo.png') }}" alt="Bagong Pilipinas">
        </div>
    </header>

    <main class="login-page">
        <section class="login-card" aria-labelledby="login-title">
            <div class="login-heading">
                <div class="login-heading-brand">
                    <img class="login-product-mark" src="{{ asset('images/nia-x-cims-mark.png') }}" alt="">
                    <h1 id="login-title">IT-AIMS</h1>
                </div>
                <p>IT Assets Inventory Management System</p>
            </div>

            <form class="login-form" action="{{ route('login.store') }}" method="post">
                @csrf
                <div class="login-field">
                    <label for="employee-number">
                        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm-8 8.5c.4-4.1 3.5-6.5 8-6.5s7.6 2.4 8 6.5H4Z"/></svg>
                        <span>Employee Number</span>
                    </label>
                    <input id="employee-number" name="employee_number" type="text" placeholder="Employee Number" value="{{ old('employee_number') }}" autocomplete="username" required @error('employee_number') aria-invalid="true" aria-describedby="employee-number-error" @enderror>
                    <x-alert :message="$errors->first('employee_number')" placement="field" id="employee-number-error" />
                </div>

                <div class="login-field">
                    <label for="password">
                        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M17 9V7a5 5 0 0 0-10 0v2H5v12h14V9h-2Zm-8-2a3 3 0 0 1 6 0v2H9V7Zm4 9.7V19h-2v-2.3a2 2 0 1 1 2 0Z"/></svg>
                        <span>Password</span>
                    </label>
                    <input id="password" name="password" type="password" placeholder="Password" autocomplete="current-password" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    <x-alert :message="$errors->first('password')" placement="field" id="password-error" />
                </div>

                <div class="login-options">
                    <label class="login-remember">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="#">Forgot password?</a>
                </div>

                <button type="submit">
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M10 6H5a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h5v2H5a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h5v2Zm10.7 5.3-4-4-1.4 1.4 1.9 1.8H8v2h9.2l-1.9 1.8 1.4 1.4 4-4a1 1 0 0 0 0-1.4Z"/></svg>
                    <span>Sign in</span>
                </button>
            </form>

            <aside class="login-security-notice" aria-label="Authorized access notice">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2 4 5v6c0 5.1 3.4 9.8 8 11 4.6-1.2 8-5.9 8-11V5l-8-3Zm-1.1 15-3.4-3.4 1.4-1.4 2 2 4.8-4.8 1.4 1.4-6.2 6.2Z"/></svg>
                <strong>Authorized users only.</strong>
                <p>Unauthorized access is prohibited under Republic Act No. 10173 (Data Privacy Act of 2012).</p>
            </aside>

            <footer class="login-footer">
                <p>Having trouble signing in? <a href="#">Contact IT support</a> <span>|</span> <a href="#">Secure access for your organization</a></p>
            </footer>
        </section>
    </main>

    <footer class="login-bottom-bar">
        <span></span>
        <p>NIA - IT Assets Inventory Management System</p>
        <span></span>
    </footer>
</body>
</html>
