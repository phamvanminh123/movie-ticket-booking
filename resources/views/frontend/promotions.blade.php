@extends('frontend.layout')
@section('title', 'Chương Trình Khuyến Mãi')

@section('content')
<div class="container mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-white text-uppercase"><span class="text-primary">|</span> SIÊU ƯU ĐÃI TỪ CINE TICKET <span class="text-primary">|</span></h2>
        <p class="text-secondary">Đừng bỏ lỡ những chương trình khuyến mãi hấp dẫn nhất dành riêng cho bạn!</p>
    </div>

    <div class="row g-4">
        @forelse($promotions as $promo)
            <div class="col-md-6 col-lg-4">
                <div class="card bg-dark border-secondary h-100 promo-card shadow" style="border-radius: 12px; overflow: hidden;">
                    <div style="height: 220px; overflow: hidden;">
                        @if($promo->image)
                            <img src="{{ asset($promo->image) }}" class="card-img-top w-100 h-100 promo-img" style="object-fit: cover;" alt="{{ $promo->title }}">
                        @else
                            <div class="bg-secondary d-flex align-items-center justify-content-center h-100 w-100">
                                <i class="bi bi-gift text-muted" style="font-size: 4rem;"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="card-title text-warning fw-bold mb-3">{{ $promo->title }}</h5>
                        <p class="card-text text-light small mb-4 flex-grow-1">{{ $promo->description }}</p>
                        
                        <div class="mt-auto">
                            @if($promo->code)
                                <div class="d-flex justify-content-between align-items-center bg-black p-2 rounded border border-secondary mb-3">
                                    <span class="text-secondary small">Mã Code:</span>
                                    <strong class="text-success fs-5 user-select-all">{{ $promo->code }}</strong>
                                </div>
                            @endif
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-danger">HSD: {{ $promo->end_date ?? 'Không thời hạn' }}</span>
                                <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-3">ĐẶT VÉ NGAY</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 bg-dark rounded border border-secondary">
                <i class="bi bi-box2-heart text-secondary mb-3 d-block" style="font-size: 4rem;"></i>
                <h4 class="text-white">Hiện chưa có chương trình khuyến mãi nào.</h4>
                <p class="text-muted">Bạn hãy quay lại sau nhé!</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    .promo-card { transition: all 0.3s ease; }
    .promo-card:hover { 
        transform: translateY(-10px); 
        box-shadow: 0 15px 30px rgba(59, 130, 246, 0.2) !important; 
        border-color: #3b82f6 !important; 
    }
    .promo-img { transition: transform 0.5s ease; }
    .promo-card:hover .promo-img { transform: scale(1.05); }
</style>
@endsection