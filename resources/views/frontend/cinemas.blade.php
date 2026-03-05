@extends('frontend.layout')
@section('title', 'Hệ Thống Rạp')

@section('content')
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-3">
        <h2 class="fw-bold text-white m-0"><span class="text-primary">|</span> HỆ THỐNG RẠP CỦA CHÚNG TÔI</h2>
    </div>

    <div class="row g-4">
        @forelse($cinemas as $cinema)
            <div class="col-md-6 col-lg-4">
                <div class="card bg-dark border-secondary h-100 cinema-card shadow-sm" style="border-radius: 12px; transition: 0.3s;">
                    <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 200px; border-radius: 12px 12px 0 0;">
                        <i class="bi bi-shop text-muted" style="font-size: 4rem;"></i>
                    </div>
                    
                    <div class="card-body p-4">
                        <h4 class="card-title text-warning fw-bold mb-3">{{ $cinema->name }}</h4>
                        
                        <p class="text-light small mb-2 d-flex align-items-start">
                            <i class="bi bi-geo-alt-fill text-danger me-2 mt-1"></i>
                            <span>{{ $cinema->address ?? 'Đang cập nhật địa chỉ chi tiết...' }}</span>
                        </p>
                        
                        <p class="text-light small mb-4 d-flex align-items-center">
                            <i class="bi bi-telephone-fill text-success me-2"></i>
                            <span>{{ $cinema->hotline ?? '1900 1000' }}</span>
                        </p>
                        
                        <a href="{{ route('cinemas.details', $cinema->id) }}" class="btn btn-outline-primary w-100 fw-bold py-2 rounded-pill">
                            <i class="bi bi-calendar3 me-2"></i> XEM LỊCH CHIẾU
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 bg-dark rounded border border-secondary">
                <i class="bi bi-shop-window text-secondary mb-3 d-block" style="font-size: 4rem;"></i>
                <h5 class="text-white">Hệ thống đang cập nhật danh sách rạp...</h5>
            </div>
            @endforelse
    </div>
</div>

<style>
    .cinema-card:hover {
        border-color: #3b82f6 !important; 
        transform: translateY(-8px); 
        box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3) !important;
    }
</style>
@endsection