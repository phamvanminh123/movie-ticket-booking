@extends('admin.layout')
@section('title', 'Danh sách Quốc gia')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark m-0">Quản lý Quốc gia</h3>
    <a href="{{ route('admin.countries.create') }}" class="btn btn-primary fw-bold">
        <i class="bi bi-plus-lg me-1"></i> Thêm Quốc gia Mới
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success fw-bold"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 px-4" width="5%">ID</th>
                        <th class="py-3 px-4" width="30%">Tên Quốc gia</th>
                        <th class="py-3 px-4" width="40%">Mô tả</th>
                        <th class="py-3 px-4 text-center" width="25%">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($countries) > 0)
                        @foreach($countries as $item)
                        <tr>
                            <td class="px-4 fw-bold text-secondary">#{{ $item->id }}</td>
                            <td class="px-4 fw-bold text-primary">{{ $item->name }}</td>
                            <td class="px-4 text-muted">{{ $item->description ?? 'Không có mô tả' }}</td>
                            <td class="px-4 text-center">
                                <a href="{{ route('admin.countries.edit', $item->id) }}" class="btn btn-sm btn-warning fw-bold px-3">
                                    <i class="bi bi-pencil-square me-1"></i> Sửa
                                </a>
                                <a href="{{ route('admin.countries.destroy', $item->id) }}" class="btn btn-sm btn-danger fw-bold px-3 ms-1" onclick="return confirm('Sếp có chắc chắn muốn xóa quốc gia này?')">
                                    <i class="bi bi-trash me-1"></i> Xóa
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Chưa có dữ liệu. Hãy thêm quốc gia mới!</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection