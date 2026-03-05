@extends('admin.layout')
@section('title', 'Quản lý Phòng Chiếu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-primary"><i class="bi bi-building me-2"></i>Rạp: {{ $cinema->name }}</h4>
    <a href="{{ route('admin.cinemas.index') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Quay lại danh sách</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-success text-white py-3 fw-bold">
                <i class="bi bi-plus-circle me-2"></i>Xây Thêm Phòng Chiếu
            </div>
            <div class="card-body">
                <form action="{{ route('admin.cinemas.storeRoom', $cinema->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên phòng *</label>
                        <input type="text" name="name" class="form-control bg-light" placeholder="VD: Phòng 1, Phòng IMAX..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Loại phòng</label>
                        <select name="type" class="form-select bg-light">
                            <option value="2D">Phòng Tiêu Chuẩn (2D)</option>
                            <option value="3D">Phòng Cao Cấp (3D)</option>
                            <option value="IMAX">Phòng IMAX</option>
                            <option value="VIP">Phòng Giường Nằm (VIP)</option>
                        </select>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <label class="form-label fw-bold">Số hàng dọc (A-Z) *</label>
                            <input type="number" name="total_rows" class="form-control bg-light" value="10" min="1" max="26" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold">Số ghế ngang *</label>
                            <input type="number" name="total_columns" class="form-control bg-light" value="12" min="1" max="50" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-bold">Thêm Phòng</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 fw-bold text-dark border-bottom">
                <i class="bi bi-list-ul me-2"></i>Danh Sách Phòng Chiếu Hiện Tại
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Tên Phòng</th>
                            <th>Loại Phòng</th>
                            <th>Số Lượng Ghế</th>
                            <th>Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cinema->rooms as $room)
                        <tr>
                            <td class="ps-4 fw-bold fs-5 text-primary">{{ $room->name }}</td>
                            <td><span class="badge bg-secondary">{{ $room->type }}</span></td>
                            <td>
                                <span class="badge bg-warning text-dark">{{ $room->seats->count() }} ghế</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.rooms.seats', $room->id) }}" class="btn btn-sm btn-outline-primary fw-bold">
                                    <i class="bi bi-grid-3x3 me-1"></i> Lắp Ghế (Bản Đồ)
                                </a>
                                <a href="#" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                Rạp này hiện chưa có phòng chiếu nào. Hãy xây phòng ở form bên trái nhé!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection