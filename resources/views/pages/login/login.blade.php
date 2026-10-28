<div class="login-page">
    <style>
        .login-page {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f5f7fb;
            padding: 24px;
            font-family: Inter, Arial, sans-serif;
            color: #172033;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: #ffffff;
            border: 1px solid #e6eaf0;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 12px 40px rgba(20, 35, 60, 0.06);
        }

        .login-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 36px;
        }

        .login-brand-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: #2563eb;
            color: #ffffff;
            border-radius: 12px;
            font-size: 22px;
            font-weight: 700;
        }

        .login-brand-name {
            font-size: 20px;
            font-weight: 750;
            letter-spacing: -0.6px;
        }

        .login-heading {
            font-size: 27px;
            font-weight: 750;
            letter-spacing: -1px;
            margin: 0 0 8px;
        }

        .login-subtitle {
            color: #778295;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .login-field {
            margin-bottom: 20px;
        }

        .login-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .login-input {
            width: 100%;
            box-sizing: border-box;
            height: 48px;
            border: 1px solid #dfe5ee;
            border-radius: 10px;
            padding: 0 14px;
            font-size: 14px;
            color: #172033;
            background: #ffffff;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .login-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .login-input::placeholder {
            color: #a0aaba;
        }

        .login-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 4px 0 28px;
            font-size: 13px;
        }

        .login-remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #596579;
            cursor: pointer;
        }

        .login-remember input {
            accent-color: #2563eb;
        }

        .login-button {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: white;
            font-size: 14px;
            font-weight: 650;
            cursor: pointer;
            transition: background 0.2s;
        }

        .login-button:hover {
            background: #1d4ed8;
        }

        .login-button:disabled {
            opacity: 0.65;
            cursor: wait;
        }

        .login-footer {
            margin-top: 28px;
            text-align: center;
            font-size: 12px;
            color: #98a2b3;
        }

        @media (max-width: 480px) {
            .login-page {
                padding: 16px;
            }

            .login-card {
                padding: 28px 22px;
            }
        }
    </style>

    <main class="login-card">
        <div class="login-brand">
            <div class="login-brand-icon">N</div>
            <div class="login-brand-name">NFC Connect</div>
        </div>

        <h1 class="login-heading">Welcome back</h1>
        <p class="login-subtitle">
            Sign in to manage your digital business cards
            and NFC connections.
        </p>

        <form wire:submit="login">
            <div class="login-field">
                <label for="email" class="login-label">
                    Email address
                </label>

                <input
                    id="email"
                    type="email"
                    class="login-input"
                    placeholder="you@example.com"
                    wire:model="email"
                    autocomplete="email"
                    required
                >

                @error('email')
                    <div class="login-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="login-field">
                <label for="password" class="login-label">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    class="login-input"
                    placeholder="Enter your password"
                    wire:model="password"
                    autocomplete="current-password"
                    required
                >

                @error('password')
                    <div class="login-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="login-options">
                <label class="login-remember">
                    <input type="checkbox" wire:model="remember">
                    Remember me
                </label>
            </div>

            <button
                type="submit"
                class="login-button"
                wire:loading.attr="disabled"
                wire:target="login"
            >
                <span wire:loading.remove wire:target="login">
                    Sign in
                </span>

                <span wire:loading wire:target="login">
                    Signing in...
                </span>
            </button>
        </form>

        <p class="login-footer">
            NFC Connect · Digital Business Card Platform
        </p>
    </main>
</div>
