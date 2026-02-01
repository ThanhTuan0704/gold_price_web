@extends('layouts.app')

@section('body_class', 'admin')

@section('content')
    @php
        $nextGoldOrder = ($gold->max('sort_order') ?? 0) + 1;
        $nextSilverOrder = ($silver->max('sort_order') ?? 0) + 1;
    @endphp

    <header class="admin-header">
        <div>
            <span class="tag">Quản trị</span>
            <h1>Chỉnh sửa bảng giá</h1>
        </div>
        <div style="display: flex; gap: 10px;">
            <a class="link" href="{{ route('admin.users.index') }}">Đổi mật khẩu</a>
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

    <div class="split">
        <section class="panel admin-section">
            <h2>Giá thầu Vàng</h2>
            <form method="POST" action="{{ route('admin.prices.store') }}" class="add-form">
                @csrf
                <input type="hidden" name="type" value="gold">
                <label class="field">
                    Tuổi vàng
                    <input type="text" name="name" required>
                </label>
                <label class="field">
                    Giá
                    <input type="text" name="price" placeholder="9,500,000" required>
                </label>
                <label class="field">
                    Đơn vị
                    <input type="text" name="unit" value="VND" required>
                </label>
                <label class="field">
                    Ghi chú
                    <input type="text" name="note" placeholder="Vàng cưới">
                </label>
                <label class="field">
                    Thứ tự
                    <input type="number" name="sort_order" value="{{ $nextGoldOrder }}" min="0">
                </label>
                <button class="button" type="submit">Thêm</button>
            </form>

            <div class="row-stack">
                @foreach ($gold as $item)
                    <div class="row-item">
                        <form method="POST" action="{{ route('admin.prices.update', $item) }}" class="row-form">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="type" value="gold">
                            <label class="field">
                                Tuổi vàng
                                <input type="text" name="name" value="{{ $item->name }}" required>
                            </label>
                            <label class="field">
                                Giá
                                <input type="text" name="price" value="{{ number_format($item->price) }}" required>
                            </label>
                            <label class="field">
                                Đơn vị
                                <input type="text" name="unit" value="{{ $item->unit }}" required>
                            </label>
                            <label class="field">
                                Ghi chú
                                <input type="text" name="note" value="{{ $item->note }}">
                            </label>
                            <label class="field">
                                Thứ tự
                                <input type="number" name="sort_order" value="{{ $item->sort_order }}" min="0">
                            </label>
                            <div class="row-actions">
                                <button class="button" type="submit">Lưu</button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.prices.destroy', $item) }}" class="row-actions">
                            @csrf
                            @method('DELETE')
                            <button class="button danger" type="submit">Xóa</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="panel admin-section">
            <h2>Giá thầu Bạc</h2>
            <form method="POST" action="{{ route('admin.prices.store') }}" class="add-form">
                @csrf
                <input type="hidden" name="type" value="silver">
                <label class="field">
                    Loại bạc
                    <input type="text" name="name" required>
                </label>
                <label class="field">
                    Giá
                    <input type="text" name="price" placeholder="90,000" required>
                </label>
                <label class="field">
                    Đơn vị
                    <input type="text" name="unit" value="VND" required>
                </label>
                <label class="field">
                    Ghi chú
                    <input type="text" name="note" placeholder="trên 1 lượng">
                </label>
                <label class="field">
                    Thứ tự
                    <input type="number" name="sort_order" value="{{ $nextSilverOrder }}" min="0">
                </label>
                <button class="button" type="submit">Thêm</button>
            </form>

            <div class="row-stack">
                @foreach ($silver as $item)
                    <div class="row-item">
                        <form method="POST" action="{{ route('admin.prices.update', $item) }}" class="row-form">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="type" value="silver">
                            <label class="field">
                                Loại bạc
                                <input type="text" name="name" value="{{ $item->name }}" required>
                            </label>
                            <label class="field">
                                Giá
                                <input type="text" name="price" value="{{ number_format($item->price) }}" required>
                            </label>
                            <label class="field">
                                Đơn vị
                                <input type="text" name="unit" value="{{ $item->unit }}" required>
                            </label>
                            <label class="field">
                                Ghi chú
                                <input type="text" name="note" value="{{ $item->note }}">
                            </label>
                            <label class="field">
                                Thứ tự
                                <input type="number" name="sort_order" value="{{ $item->sort_order }}" min="0">
                            </label>
                            <div class="row-actions">
                                <button class="button" type="submit">Lưu</button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.prices.destroy', $item) }}" class="row-actions">
                            @csrf
                            @method('DELETE')
                            <button class="button danger" type="submit">Xóa</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
