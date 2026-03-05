@extends('admin.layout')
@section('title', 'Thêm lịch chiếu mới')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary">Thêm suất chiếu mới</h5>
                <a href="{{ route('admin.showtimes.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Quay lại</a>
            </div>
            
            <div class="card-body p-4">
                <form action="{{ route('admin.showtimes.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">1. Chọn Phim</label>
                        <select name="movie_id" class="form-select" required>
                            <option value="">-- Vui lòng chọn phim --</option>
                            @foreach($movies ?? [] as $movie)
                                <option value="{{ $movie->id }}">{{ $movie->title }} ({{ $movie->duration ?? 120 }} phút)</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row mb-4 bg-light p-3 rounded">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-bold text-secondary">2. Chọn Rạp chiếu</label>
                            <select name="cinema_id" id="cinemaSelect" class="form-select" required>
                                <option value="">-- Chọn rạp --</option>
                                @foreach($cinemas ?? [] as $cinema)
                                    <option value="{{ $cinema->id }}">{{ $cinema->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">3. Chọn Phòng chiếu</label>
                            <select name="room_id" id="roomSelect" class="form-select border-primary" required>
                                <option value="">-- Vui lòng chọn Rạp trước --</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label fw-bold text-secondary">4. Ngày chiếu</label>
                            <input type="date" name="date" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label fw-bold text-secondary">5. Giờ bắt đầu</label>
                            <input type="time" name="start_time" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary">6. Giá vé (VNĐ)</label>
                            <input type="number" name="ticket_price" class="form-control text-danger fw-bold" value="75000" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"><i class="bi bi-calendar-plus"></i> Lưu Suất Chiếu</button>
                </form>
            </div>
        </div>
    </div>
</div>

<span id="roomsData" data-rooms="{{ json_encode($rooms ?? []) }}" style="display: none;"></span>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Lấy dữ liệu từ thẻ ẩn và dịch sang Javascript thuần (VS Code cực kỳ thích điều này)
        const roomsDataString = document.getElementById('roomsData').getAttribute('data-rooms');
        const allRooms = JSON.parse(roomsDataString);
        
        const cinemaSelect = document.getElementById('cinemaSelect');
        const roomSelect = document.getElementById('roomSelect');

        cinemaSelect.addEventListener('change', function() {
            const selectedCinemaId = this.value;
            roomSelect.innerHTML = '<option value="">-- Chọn phòng --</option>';

            if (selectedCinemaId) {
                const filteredRooms = allRooms.filter(room => room.cinema_id == selectedCinemaId);
                
                filteredRooms.forEach(room => {
                    const option = document.createElement('option');
                    option.value = room.id;
                    const seats = room.total_seats ? room.total_seats : 0; 
                    option.textContent = room.name + ' (' + room.room_type + ' - ' + seats + ' ghế)';
                    roomSelect.appendChild(option);
                });
            } else {
                roomSelect.innerHTML = '<option value="">-- Vui lòng chọn Rạp trước --</option>';
            }
        });
    });
</script>
@endsection