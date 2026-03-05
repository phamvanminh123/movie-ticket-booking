@extends('admin.layout')
@section('title', 'Quản lý lịch chiếu')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between">
        <h5 class="mb-0 fw-bold text-primary">Danh sách lịch chiếu</h5>
        <a href="{{ route('admin.showtimes.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Thêm lịch chiếu</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Phim</th>
                    <th>Rạp / Phòng</th>
                    <th>Ngày chiếu</th>
                    <th>Khung giờ</th>
                    <th>Giá vé</th>
                    <th class="text-end pe-3">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($showtimes as $st)
                <tr>
                    <td class="ps-3 fw-bold">{{ $st->movie->title }}</td>
                    <td>
                        {{ $st->cinema->name }} <br> 
                        <span class="badge bg-secondary">{{ $st->room->name }}</span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($st->date)->format('d/m/Y') }}</td>
                    <td><span class="badge bg-info text-dark fs-6">{{ $st->start_time }} - {{ $st->end_time }}</span></td>
                    <td class="text-danger fw-bold">{{ number_format($st->ticket_price) }}đ</td>
                    <td class="text-end pe-3">
                        <form action="{{ route('admin.showtimes.destroy', $st->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa lịch chiếu này không? Các vé đã đặt có thể bị ảnh hưởng!');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa suất chiếu"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">Chưa có lịch chiếu nào. Hãy thêm mới!</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection