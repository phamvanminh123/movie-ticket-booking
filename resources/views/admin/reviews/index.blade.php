@extends('admin.layout')
@section('title', 'Quản lý Bình Luận')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark">Kiểm duyệt Bình Luận</h3>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Khách hàng</th>
                        <th>Phim đánh giá</th>
                        <th>Số sao</th>
                        <th style="width: 35%;">Nội dung</th>
                        <th>Ngày đăng</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                    <tr>
                        <td class="ps-4 fw-bold text-primary">{{ $review->user->name ?? 'User ẩn danh' }}</td>
                        <td class="fw-bold">{{ $review->movie->name ?? 'Phim đã xóa' }}</td>
                        <td>
                            <div class="text-warning">
                                @for($i=1; $i<=5; $i++)
                                    <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star text-secondary' }}"></i>
                                @endfor
                            </div>
                        </td>
                        <td><span class="text-muted small">{{ $review->comment }}</span></td>
                        <td><span class="badge bg-light text-dark border">{{ $review->created_at->format('d/m/Y H:i') }}</span></td>
                        <td class="text-end pe-4">
                            <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Sếp chắc chắn muốn xóa bình luận này?')"><i class="bi bi-trash"></i> Xóa</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-5 text-muted">Hệ thống chưa có bình luận nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection