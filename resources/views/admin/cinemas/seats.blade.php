@extends('admin.layout')

@section('title', 'Sơ đồ ghế ngồi - ' . $room->name)

@section('content')
<style>
    .screen {
        background-color: #e2e8f0; height: 45px; border-radius: 50% 50% 0 0 / 100% 100% 0 0;
        text-align: center; line-height: 45px; font-weight: bold; color: #475569;
        margin-bottom: 40px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); letter-spacing: 5px;
    }
    .seat {
        width: 35px; height: 35px; border-radius: 6px 6px 4px 4px; display: flex;
        align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold;
        cursor: pointer; color: white; transition: transform 0.1s, opacity 0.2s;
        box-shadow: inset 0 -3px 0 rgba(0,0,0,0.2);
    }
    .seat:hover { transform: scale(1.15); z-index: 10; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
    
    .seat-regular { background-color: #3b82f6; } 
    .seat-vip { background-color: #f59e0b; } 
    .seat-couple { background-color: #ec4899; width: 78px; } 
    .seat-disabled { background-color: #94a3b8; color: #cbd5e1; box-shadow: none; } 
    
    .row-label { width: 30px; font-weight: bold; color: #64748b; display: flex; align-items: center; justify-content: center; }
</style>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4 shadow-sm" role="alert">
        <i class="bi bi-magic"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Sơ đồ ghế: <span class="text-primary">{{ $room->name }}</span></h5>
        <a href="{{ route('admin.cinemas.edit', $room->cinema_id) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Quay lại</a>
    </div>
    <div class="card-body p-5 overflow-auto text-center">
        <div class="row justify-content-center mb-5"><div class="col-md-8 col-lg-6"><div class="screen">MÀN HÌNH</div></div></div>

        <div class="d-inline-block">
            @foreach($seatsByRow as $row => $seats)
                <div class="d-flex justify-content-center mb-2">
                    <div class="row-label me-2">{{ $row }}</div>
                    <div class="d-flex gap-2">
                        @foreach($seats as $seat)
                            <div class="seat {{ $seat->is_active ? 'seat-'.$seat->seat_type : 'seat-disabled' }}" 
                                 title="Ghế {{ $seat->seat_name }}"
                                 data-bs-toggle="modal" 
                                 data-bs-target="#editSeatModal"
                                 data-id="{{ $seat->id }}"
                                 data-name="{{ $seat->seat_name }}"
                                 data-type="{{ $seat->seat_type }}"
                                 data-active="{{ $seat->is_active }}">
                                {{ $seat->seat_name }}
                            </div>
                        @endforeach
                    </div>
                    <div class="row-label ms-2">{{ $row }}</div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center flex-wrap gap-4 mt-5 pt-4 border-top">
            <div class="d-flex align-items-center gap-2"><div class="seat seat-regular" style="width:25px;height:25px;font-size:0px;"></div> Ghế thường</div>
            <div class="d-flex align-items-center gap-2"><div class="seat seat-vip" style="width:25px;height:25px;font-size:0px;"></div> Ghế VIP</div>
            <div class="d-flex align-items-center gap-2"><div class="seat seat-couple" style="width:50px;height:25px;font-size:0px;"></div> Ghế Couple</div>
            <div class="d-flex align-items-center gap-2"><div class="seat seat-disabled" style="width:25px;height:25px;font-size:0px;"></div> Bảo trì</div>
        </div>
    </div>
</div>

<div class="modal fade" id="editSeatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Thiết lập ghế <span id="modalSeatName" class="text-danger fs-4"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editSeatForm" action="" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-bold">Loại ghế</label>
                        <select class="form-select" name="seat_type" id="modalSeatType">
                            <option value="regular">Ghế Thường</option>
                            <option value="vip">Ghế VIP</option>
                            <option value="couple">Ghế Couple</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-bold">Trạng thái</label>
                        <select class="form-select" name="is_active" id="modalSeatActive">
                            <option value="1">Hoạt động bình thường</option>
                            <option value="0">Đang bảo trì / Khóa</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button type="submit" class="btn btn-primary w-100">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var editSeatModal = document.getElementById('editSeatModal');
        editSeatModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget; 
            
            // Lấy dữ liệu từ chiếc ghế vừa click
            var seatId = button.getAttribute('data-id');
            var seatName = button.getAttribute('data-name');
            var seatType = button.getAttribute('data-type');
            var isActive = button.getAttribute('data-active');

            // Gắn dữ liệu lên Popup
            document.getElementById('modalSeatName').textContent = seatName;
            document.getElementById('modalSeatType').value = seatType;
            document.getElementById('modalSeatActive').value = isActive;

            // Đổi đường link lưu của form cho đúng với ghế này
            document.getElementById('editSeatForm').action = '/admin/seats/' + seatId + '/update';
        });
    });
</script>
@endsection