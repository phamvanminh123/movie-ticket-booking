@extends('admin.layout')
@section('title', 'Danh sách Combo Bắp Nước')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark m-0"><i class="bi bi-cup-straw me-2 text-warning"></i>Quản lý Combo Bắp Nước</h3>
    <a href="{{ route('admin.combos.create') }}" class="btn btn-primary fw-bold">
        <i class="bi bi-plus-lg me-1"></i> Thêm Combo Mới
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success fw-bold shadow-sm"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 px-4" width="5%">ID</th>
                        <th class="py-3 px-4" width="15%">Hình ảnh</th>
                        <th class="py-3 px-4" width="25%">Tên Combo</th>
                        <th class="py-3 px-4" width="15%">Giá bán</th>
                        <th class="py-3 px-4" width="15%">Trạng thái</th>
                        <th class="py-3 px-4 text-center" width="25%">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($combos) > 0)
                        @foreach($combos as $item)
                        <tr>
                            <td class="px-4 fw-bold text-secondary">#{{ $item->id }}</td>
                            <td class="px-4">
                                @if($item->image)
                                    <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                @else
                                    <span class="badge bg-secondary">Chưa có ảnh</span>
                                @endif
                            </td>
                            <td class="px-4 fw-bold text-primary">{{ $item->name }}</td>
                            <td class="px-4 fw-bold text-danger">{{ number_format($item->price, 0, ',', '.') }} VNĐ</td>
                            <td class="px-4">
                                @if($item->status == 1)
                                    <span class="badge bg-success">Đang bán</span>
                                @else
                                    <span class="badge bg-danger">Hết hàng</span>
                                @endif
                            </td>
                            <td class="px-4 text-center">
                                <a href="{{ route('admin.combos.edit', $item->id) }}" class="btn btn-sm btn-warning fw-bold px-3">
                                    <i class="bi bi-pencil-square me-1"></i> Sửa
                                </a>
                                <a href="{{ route('admin.combos.destroy', $item->id) }}" class="btn btn-sm btn-danger fw-bold px-3 ms-1" onclick="return confirm('Sếp chắc chắn muốn xóa Combo này không?')">
                                    <i class="bi bi-trash me-1"></i> Xóa
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Chưa có combo nào. Sếp thêm ngay để tăng doanh thu nhé!</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection