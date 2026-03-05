@extends('admin.layout')
@section('title', 'Quản lý Phim')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-film me-2"></i>Danh sách Phim</h5>
        <a href="{{ route('admin.movies.create') }}" class="btn btn-primary fw-bold">
            <i class="bi bi-plus-lg me-1"></i> Thêm phim mới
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
                    <th>Poster</th>
                    <th>Tên phim</th>
                    <th>Thời lượng</th>
                    <th>Ngày thêm</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movies as $movie)
                <tr>
                    <td>{{ $movie->id }}</td>
                    <td>
                        @if($movie->poster)
                            <img src="{{ asset($movie->poster) }}" alt="Poster" style="width: 50px; height: 70px; object-fit: cover; border-radius: 5px;">
                        @else
                            <span class="badge bg-secondary">Chưa có ảnh</span>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $movie->name }}</td>
                    <td>{{ $movie->duration }} phút</td>
                    <td>{{ $movie->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.movies.edit', $movie->id) }}" class="btn btn-sm btn-outline-primary" title="Sửa">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="{{ route('admin.movies.destroy', $movie->id) }}" class="btn btn-sm btn-outline-danger" title="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa bộ phim này không?');">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Chưa có phim nào trong hệ thống.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection