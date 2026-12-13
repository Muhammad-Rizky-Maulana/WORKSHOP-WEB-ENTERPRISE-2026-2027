
@extends('layouts.app')

@section('content')

<style>
    .bp-register {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 35px 16px;
        background: #f7f3ed;
        border-radius: 20px;
    }

    .bp-register *,
    .bp-register *::before,
    .bp-register *::after {
        box-sizing: border-box;
    }

    .bp-register-card {
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        width: 100%;
        max-width: 960px;
        overflow: hidden;
        background: #fff;
        border: 1px solid #eee6de;
        border-radius: 24px;
        box-shadow: 0 18px 55px rgba(55, 36, 23, .10);
    }

    .bp-register-side {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 620px;
        padding: 38px;
        color: #fff;
        background:
            linear-gradient(
                180deg,
                rgba(38, 25, 18, .55),
                rgba(38, 25, 18, .94)
            ),
            url('https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=1000&q=85')
            center / cover;
    }

    .bp-register-logo {
        font-size: 25px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .bp-register-logo span {
        color: #e8bd8b;
    }

    .bp-register-tag {
        display: inline-block;
        padding: 8px 13px;
        margin-bottom: 20px;
        border: 1px solid rgba(255,255,255,.4);
        border-radius: 30px;
        color: #f2d7b9;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
    }

    .bp-register-side h2 {
        margin: 0 0 17px;
        color: #fff;
        font-size: 36px;
        line-height: 1.25;
    }

    .bp-register-side p {
        color: #eee0d3;
        font-size: 14px;
        line-height: 1.9;
    }

    .bp-register-content {
        padding: 42px 40px;
    }

    .bp-register-heading {
        margin: 0 0 9px;
        color: #34251c;
        font-size: 29px;
        font-weight: 800;
    }

    .bp-register-description {
        margin: 0 0 28px;
        color: #898078;
        font-size: 13px;
        line-height: 1.8;
    }

    .bp-register-field {
        margin-bottom: 18px;
    }

    .bp-register-field label {
        display: block;
        margin-bottom: 8px;
        color: #49372b;
        font-size: 13px;
        font-weight: 700;
    }

    .bp-register-field input {
        display: block;
        width: 100%;
        padding: 14px 15px;
        border: 1px solid #e8e0d8;
        border-radius: 11px;
        background: #fcfaf8;
        color: #34251c;
        font: inherit;
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .bp-register-field input:focus {
        border-color: #8b6246;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(139, 98, 70, .10);
    }

    .bp-register-field input::placeholder {
        color: #b3aaa2;
    }

    .bp-register-button {
        width: 100%;
        padding: 15px;
        margin-top: 5px;
        border: 0;
        border-radius: 11px;
        background: #6f4e37;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .bp-register-button:hover {
        background: #523824;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(82, 56, 36, .16);
    }

    .bp-register-login {
        margin-top: 23px;
        color: #898078;
        font-size: 13px;
        text-align: center;
    }

    .bp-register-login a {
        color: #6f4e37;
        font-weight: 800;
        text-decoration: none;
    }

    .bp-register-login a:hover {
        text-decoration: underline;
    }

    .bp-register-errors {
        padding: 13px 16px;
        margin-bottom: 20px;
        border: 1px solid #fecaca;
        border-radius: 10px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13px;
    }

    .bp-register-errors ul {
        margin: 0;
        padding-left: 18px;
    }

    @media (max-width: 720px) {
        .bp-register {
            padding: 12px 0;
        }

        .bp-register-card {
            grid-template-columns: 1fr;
        }

        .bp-register-side {
            min-height: 260px;
            padding: 25px;
        }

        .bp-register-side h2 {
            margin-top: 35px;
            font-size: 29px;
        }

        .bp-register-content {
            padding: 30px 24px;
        }

        .bp-register-heading {
            font-size: 25px;
        }
    }
</style>

<div class="bp-register">
    <div class="bp-register-card">

        <section class="bp-register-side">
            <div class="bp-register-logo">
                Brew<span>Point.</span>
            </div>

            <div>
                <span class="bp-register-tag">
                    YOUR DAILY COFFEE
                </span>

                <h2>
                    Good Coffee,<br>
                    Good Mood.
                </h2>

                <p>
                    Temukan kopi favoritmu, nikmati waktu
                    santai, dan jadikan setiap hari lebih
                    istimewa bersama BrewPoint.
                </p>
            </div>

            <p style="font-size:12px; margin-bottom:0;">
                Coffee • Comfort • Connection
            </p>
        </section>

        <section class="bp-register-content">
            <h1 class="bp-register-heading">
                Buat Akun
            </h1>

            <p class="bp-register-description">
                Bergabung dengan BrewPoint dan pesan
                menu favoritmu dengan mudah.
            </p>

            @if ($errors->any())
                <div class="bp-register-errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('register.store') }}"
                method="POST"
            >
                @csrf

                <div class="bp-register-field">
                    <label for="name">Nama Lengkap</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="bp-register-field">
                    <label for="email">Alamat Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="bp-register-field">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="bp-register-field">
                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="bp-register-button"
                >
                    Daftar Sekarang &rarr;
                </button>
            </form>

            <div class="bp-register-login">
                Sudah punya akun?
                <a href="{{ route('login') }}">
                    Masuk di sini
                </a>
            </div>
        </section>

    </div>
</div>

@endsection