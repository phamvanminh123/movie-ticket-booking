@extends('admin.layout')
@section('title', 'Quản lý Đơn Hàng / Vé Đã Bán')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-receipt-cutoff me-2"></i>Danh Sách Vé Đã Bán</h5>
        <button class="btn btn-outline-success fw-bold">
            <i class="bi bi-file-earmark-excel me-1"></i> Xuất Excel
        </button>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Mã Vé</th>
                        <th>Khách Hàng</th>
                        <th>Phim & Rạp</th>
                        <th>Suất Chiếu</th>
                        <th>Ghế</th>
                        <th>Tổng Tiền</th>
                        <th>Ngày Đặt</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                    <tr>
                        <td class="ps-4 fw-bold text-primary">#{{ sprintf('%06d', $booking->id) }}</td>
                        <td>
                            <div class="fw-bold">{{ $booking->customer_name }}</div>
                            <div class="small text-muted"><i class="bi bi-telephone me-1"></i>{{ $booking->customer_phone }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-truncate" style="max-width: 200px;" title="{{ $booking->showtime->movie->name ?? 'Phim đã xóa' }}">
                                {{ $booking->showtime->movie->name ?? 'Phim đã xóa' }}
                            </div>
                            <div class="small text-muted">
                                {{ $booking->showtime->cinema->name ?? 'N/A' }} ({{ $booking->showtime->room->name ?? 'N/A' }})
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-info">{{ \Carbon\Carbon::parse($booking->showtime->start_time)->format('H:i') }}</div>
                            <div class="small text-muted">{{ \Carbon\Carbon::parse($booking->showtime->date)->format('d/m/Y') }}</div>
                        </td>
                        <td><span class="badge bg-dark fs-6">{{ $booking->seats }}</span></td>
                        <td class="text-danger fw-bold">{{ number_format($booking->total_price) }}đ</td>
                        <td class="small">{{ $booking->created_at->format('H:i d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-box-seam fs-1 d-block mb-3"></i>
                            Chưa có vé nào được bán ra. Hãy quảng cáo phim thêm nhé!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection