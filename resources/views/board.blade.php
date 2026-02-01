@extends('layouts.app')

@section('body_class', 'board')

@section('content')
    <header class="board-header">
        <div>
            <span class="tag">Cập nhật theo thời gian thực</span>
            <h1 class="board-title">Bảng giá Vàng &amp; Bạc</h1>
        </div>
        <div id="clock" class="board-time">ĐANG TẢI...</div>
    </header>

    <div class="split">
        <section class="panel price-panel gold">
            <div class="panel-head">
                <h2>Giá thầu Vàng</h2>
                <span class="unit">Đơn vị: VND</span>
            </div>
            <div class="price-list" id="gold-list">
                @foreach ($gold as $item)
                    <div class="price-row">
                        <div class="price-name">
                            <span>{{ $item->name }}</span>
                            @if ($item->note)
                                <span class="note">({{ $item->note }})</span>
                            @endif
                        </div>
                        <div class="price-value">
                            <span class="amount" data-value="{{ $item->price }}">{{ number_format($item->price) }}</span>
                            <span class="unit">{{ $item->unit }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="panel price-panel silver">
            <div class="panel-head">
                <h2>Giá thầu Bạc</h2>
                <span class="unit">Đơn vị: VND</span>
            </div>
            <div class="price-list" id="silver-list">
                @foreach ($silver as $item)
                    <div class="price-row">
                        <div class="price-name">
                            <span>{{ $item->name }}</span>
                            @if ($item->note)
                                <span class="note">({{ $item->note }})</span>
                            @endif
                        </div>
                        <div class="price-value">
                            <span class="amount" data-value="{{ $item->price }}">{{ number_format($item->price) }}</span>
                            <span class="unit">{{ $item->unit }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <footer class="board-footer">
        <div style="display: flex; gap: 10px;">
            @if (auth()->user() && auth()->user()->role === 'admin')
                <a class="link" href="{{ route('admin.prices.index') }}">Quản trị giá</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="button alt" type="submit">Đăng xuất</button>
            </form>
        </div>
    </footer>
@endsection

@push('scripts')
    <script>
        const clock = document.getElementById('clock');
        const timeZone = 'Asia/Ho_Chi_Minh';
        const timeFormatter = new Intl.DateTimeFormat('vi-VN', {
            timeZone,
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
        });

        const numberFormatter = new Intl.NumberFormat('vi-VN');

        function formatTime() {
            const parts = timeFormatter.formatToParts(new Date());
            const values = {};
            parts.forEach((part) => {
                if (part.type !== 'literal') {
                    values[part.type] = part.value;
                }
            });

            clock.textContent = `NGÀY ${values.day} THÁNG ${values.month} NĂM ${values.year} – ${values.hour}:${values.minute}`;
        }

        function renderRows(container, items) {
            container.innerHTML = items.map((item) => {
                return `
                    <div class="price-row">
                        <div class="price-name">
                            <span>${item.name}</span>
                            ${item.note ? `<span class="note">(${item.note})</span>` : ''}
                        </div>
                        <div class="price-value">
                            <span class="amount" data-value="${item.price}">${numberFormatter.format(item.price)}</span>
                            <span class="unit">${item.unit}</span>
                        </div>
                    </div>
                `;
            }).join('');
        }

        async function refreshPrices() {
            try {
                const response = await fetch('{{ route('prices.data') }}', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });

                if (!response.ok) {
                    return;
                }

                const data = await response.json();
                const goldList = document.getElementById('gold-list');
                const silverList = document.getElementById('silver-list');

                renderRows(goldList, data.gold || []);
                renderRows(silverList, data.silver || []);
            } catch (error) {
                // Keep current data on screen if refresh fails.
            }
        }

        formatTime();
        setInterval(formatTime, 1000);
        refreshPrices();
        setInterval(refreshPrices, 15000);
    </script>
@endpush
