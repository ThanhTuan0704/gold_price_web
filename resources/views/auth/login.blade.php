@extends('layouts.app')

@section('body_class', 'auth')

@section('content')
    <div class="panel auth-card">
        <span class="tag">Đăng nhập bắt buộc</span>
        <h1>Bảng giá Vàng - Bạc</h1>
        <p style="margin: 0 0 22px; color: var(--muted);">Vui lòng đăng nhập để xem bảng giá.</p>

        @if ($errors->any())
            <div class="notice error" style="margin-bottom: 16px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" style="display: grid; gap: 14px;">
            @csrf
            <label class="field">
                Tên đăng nhập
                <input type="text" name="username" value="{{ old('username') }}" required autofocus>
            </label>
            <label class="field">
                Mật khẩu
                <input type="password" name="password" required>
            </label>
            <button class="button" type="submit">Đăng nhập</button>
        </form>
    </div>
@endsection
