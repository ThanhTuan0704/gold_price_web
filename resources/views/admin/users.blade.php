@extends('layouts.app')

@section('body_class', 'admin')

@section('content')
    <header class="admin-header">
        <div>
            <span class="tag">Quản trị</span>
            <h1>Đổi mật khẩu tài khoản</h1>
        </div>
        <div style="display: flex; gap: 10px;">
            <a class="link" href="{{ route('admin.prices.index') }}">Quản trị giá</a>
            <a class="link" href="{{ route('board') }}">Xem bảng giá</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="button alt" type="submit">Đăng xuất</button>
            </form>
        </div>
    </header>

    @if (session('status'))
        <div class="notice" style="margin-bottom: 16px;">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="notice error" style="margin-bottom: 16px;">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="panel admin-section">
        <h2>Danh sách tài khoản</h2>
        <div class="row-stack">
            @foreach ($users as $user)
                <div class="row-item">
                    <form method="POST" action="{{ route('admin.users.password', $user) }}" class="row-form">
                        @csrf
                        @method('PUT')
                        <label class="field">
                            Username
                            <input type="text" value="{{ $user->username }}" readonly>
                        </label>
                        <label class="field">
                            Vai trò
                            <input type="text" value="{{ strtoupper($user->role) }}" readonly>
                        </label>
                        <label class="field">
                            Mật khẩu mới
                            <input type="password" name="password" required>
                        </label>
                        <label class="field">
                            Xác nhận
                            <input type="password" name="password_confirmation" required>
                        </label>
                        <div class="row-actions">
                            <button class="button" type="submit">Cập nhật</button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    </section>
@endsection