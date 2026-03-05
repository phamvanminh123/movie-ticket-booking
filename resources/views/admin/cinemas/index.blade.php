@extends('admin.layout')
@section('title', 'Quản lý Cụm Rạp')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-buildings me-2"></i>Danh Sách Cụm Rạp</h5>
        <a href="{{ route('admin.cinemas.create') }}" class="btn btn-primary fw-bold">
            <i class="bi bi-plus-lg me-1"></i> Xây Rạp Mới
        </a>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Tên Rạp</th>
                    <th>Khu Vực</th>
                    <th>Địa Chỉ Chi Tiết</th>
                    <th>Số Phòng Chiếu</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cinemas as $cinema)
                <tr>
                    <td class="fw-bold text-primary">#{{ $cinema->id }}</td>
                    <td class="fw-bold fs-5 text-dark">{{ $cinema->name }}</td>
                    <td><span class="badge bg-secondary">{{ $cinema->city ?? 'Đang cập nhật' }}</span></td>
                    <td class="text-muted">{{ $cinema->address }}</td>
                    <td>
                        <span class="badge bg-info text-dark fs-6">{{ $cinema->rooms->count() }} phòng</span>
                    </td>
                    <td>
                        <a href="#" class="btn btn-sm btn-outline-primary" title="Sửa rạp"><i class="bi bi-pencil-square"></i></a>
                        <a href="{{ route('admin.cinemas.edit', $cinema->id) }}" class="btn btn-sm btn-success fw-bold"><i class="bi bi-door-open me-1"></i> Quản lý Phòng</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-shop fs-1 d-block mb-3 text-secondary"></i>
                        <h5>Chưa có cụm rạp nào. Hãy xây dựng chi nhánh đầu tiên!</h5>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection