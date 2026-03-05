@extends('admin.layout')
@section('title', 'Sơ Đồ Ghế - ' . $room->name)

@section('content')
<style>
    .screen { height: 50px; background: #cbd5e1; border-radius: 50% 50% 0 0; text-align: center; line-height: 50px; font-weight: bold; margin-bottom: 40px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    .seat { width: 35px; height: 35px; background: #3b82f6; color: white; border-radius: 8px 8px 4px 4px; display: inline-flex; justify-content: center; align-items: center; font-size: 14px; font-weight: bold; margin: 4px; cursor: pointer; border-bottom: 4px solid #1d4ed8; }
    .seat.vip { background: #f59e0b; border-bottom-color: #b45309; }
    .seat.broken { background: #ef4444; border-bottom-color: #991b1b; cursor: not-allowed; opacity: 0.5; }
    .row-label { width: 30px; text-align: center; font-weight: bold; font-size: 16px; margin: 0 10px; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-primary"><i class="bi bi-grid-3x3 me-2"></i>Sơ đồ ghế: {{ $room->name }} (Rạp {{ $room->cinema->name }})</h4>
    <a href="{{ route('admin.cinemas.edit', $room->cinema_id) }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Trở lại</a>
</div>

<div class="card border-0 shadow-sm p-4 text-center overflow-auto">
    <div class="screen w-75 mx-auto text-secondary">MÀN HÌNH CHÍNH</div>

    <div class="d-inline-block text-start">
        @foreach($seatsByRow as $row => $seats)
            <div class="d-flex align-items-center justify-content-center mb-2">
                <div class="row-label">{{ $row }}</div>
                <div class="d-flex flex-wrap">
                    @foreach($seats as $seat)
                        <div class="seat {{ $seat->is_active == 0 ? 'broken' : '' }} {{ $seat->seat_type == 'vip' ? 'vip' : '' }}" title="Ghế {{ $seat->seat_name }}">
                            {{ $seat->column }}
                        </div>
                    @endforeach
                </div>
                <div class="row-label">{{ $row }}</div>
            </div>
        @endforeach
    </div>

    <div class="mt-5 pt-3 border-top d-flex justify-content-center gap-4">
        <div><div class="seat d-inline-block" style="width:20px;height:20px;"></div> Ghế Thường</div>
        <div><div class="seat vip d-inline-block" style="width:20px;height:20px;"></div> Ghế VIP</div>
        <div><div class="seat broken d-inline-block" style="width:20px;height:20px;"></div> Ghế Hỏng</div>
    </div>
</div>
@endsection