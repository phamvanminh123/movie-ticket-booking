@extends('admin.layout')
@section('title', 'Danh sách Khuyến Mãi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark">Quản lý Khuyến Mãi</h3>
    <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary fw-bold"><i class="bi bi-plus-lg me-1"></i> Thêm Mới</a>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Hình ảnh</th>
                        <th>Tiêu đề</th>
                        <th>Mã Code</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promotions as $promo)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td>
                            @if($promo->image)
                                <img src="{{ asset($promo->image) }}" width="80" class="rounded shadow-sm" style="object-fit: cover;">
                            @else
                                <span class="text-muted small">Không có ảnh</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $promo->title }}</td>
                        <td>
                            @if($promo->code)
                                <span class="badge bg-warning text-dark border border-warning">{{ $promo->code }}</span>
                            @else
                                <span class="text-muted small">Không có</span>
                            @endif
                        </td>
                        <td>
                            @if($promo->status == 1)
                                <span class="badge bg-success">Đang chạy</span>
                            @else
                                <span class="badge bg-secondary">Đã ẩn</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.promotions.edit', $promo->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="{{ route('admin.promotions.destroy', $promo->id) }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Sếp có chắc chắn muốn xóa khuyến mãi này không?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-5 text-muted">Chưa có khuyến mãi nào. Bấm "Thêm Mới" để tạo ngay!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection