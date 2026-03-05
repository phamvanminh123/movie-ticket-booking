@extends('frontend.layout')
@section('title', 'Trang Chủ - CINE TICKET')

@section('content')

<div class="container-fluid px-0 mb-5">
    <div id="movieCarousel" class="carousel slide shadow-lg" data-bs-ride="carousel" style="border-radius: 0 0 20px 20px; overflow: hidden;">
        <div class="carousel-inner">
            
            @forelse($bannerMovies as $index => $movie)
            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}" style="height: 550px;">
                @if($movie->poster)
                    <img src="{{ asset($movie->poster) }}" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(0.4);" alt="{{ $movie->name }}">
                @else
                    <div class="d-block w-100 h-100 bg-dark"></div>
                @endif
                
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center h-100 pb-0" style="top: 0;">
                    <span class="badge bg-danger mb-3 px-3 py-2 fs-6 rounded-pill border border-light"><i class="bi bi-fire me-1"></i> PHIM HOT ĐANG CHIẾU</span>
                    
                    <h1 class="fw-bold text-white text-uppercase mb-3 display-4" style="text-shadow: 2px 4px 8px rgba(0,0,0,0.8);">
                        {{ $movie->name }}
                    </h1>
                    
                    <p class="text-light d-none d-md-block mb-4" style="max-width: 700px; font-size: 1.1rem; line-height: 1.6; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">
                        {{ Str::limit($movie->description, 150) }}
                    </p>
                    
                    <div class="d-flex gap-3">
                        <a href="{{ route('movie.details', $movie->id) }}" class="btn btn-primary btn-lg fw-bold px-5 py-3 shadow" style="border-radius: 30px;">
                            <i class="bi bi-ticket-perforated me-2"></i> ĐẶT VÉ NGAY
                        </a>
                        @if($movie->trailer)
                            <a href="{{ $movie->trailer }}" target="_blank" class="btn btn-outline-light btn-lg fw-bold px-4 py-3" style="border-radius: 30px;">
                                <i class="bi bi-play-circle me-2"></i> TRAILER
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="carousel-item active" style="height: 550px;">
                <div class="d-flex align-items-center justify-content-center h-100 bg-dark text-white">
                    <div class="text-center">
                        <i class="bi bi-camera-reels mb-3 d-block text-secondary" style="font-size: 4rem;"></i>
                        <h4>Hệ thống đang cập nhật phim...</h4>
                    </div>
                </div>
            </div>
            @endforelse

        </div>
        
        @if(count($bannerMovies) > 1)
        <button class="carousel-control-prev" type="button" data-bs-target="#movieCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true" style="width: 3.5rem; height: 3.5rem;"></span>
            <span class="visually-hidden">Trước</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#movieCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true" style="width: 3.5rem; height: 3.5rem;"></span>
            <span class="visually-hidden">Sau</span>
        </button>
        @endif
    </div>
</div>

<div class="container mb-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 border-bottom border-secondary pb-3">
        <h3 class="fw-bold text-white m-0 mb-3 mb-md-0"><span class="text-primary">|</span> PHIM ĐANG CHIẾU</h3>
        
        <form action="{{ route('home') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" class="form-control bg-dark text-white border-secondary" style="width: 200px;" placeholder="Tên phim..." value="{{ request('search') }}">
            
            <select name="genre_id" class="form-select bg-dark text-white border-secondary" style="width: 160px;">
                <option value="">Tất cả thể loại</option>
                @if(isset($genres))
                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}" {{ request('genre_id') == $genre->id ? 'selected' : '' }}>{{ $genre->name }}</option>
                    @endforeach
                @endif
            </select>

            <select name="country_id" class="form-select bg-dark text-white border-secondary" style="width: 160px;">
                <option value="">Tất cả quốc gia</option>
                @if(isset($countries))
                    @foreach($countries as $country)
                        <option value="{{ $country->id }}" {{ request('country_id') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                    @endforeach
                @endif
            </select>

            <button type="submit" class="btn btn-primary fw-bold"><i class="bi bi-funnel-fill me-1"></i> Lọc</button>
            
            @if(request('search') || request('genre_id') || request('country_id'))
                <a href="{{ route('home') }}" class="btn btn-outline-danger" title="Xóa bộ lọc"><i class="bi bi-x-lg"></i></a>
            @endif
        </form>
    </div>

    @if(request('search') || request('genre_id') || request('country_id'))
        <div class="alert alert-info bg-dark border-info text-info mb-4">
            Đang hiển thị kết quả lọc...
        </div>
    @endif

    <div class="row g-4">
        @forelse($movies as $movie)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card bg-dark border-0 h-100 movie-card" style="border-radius: 10px; overflow: hidden; background-color: #22272b !important;">
                    
                    <div class="position-relative poster-wrap">
                        @if($movie->poster)
                            <img src="{{ asset($movie->poster) }}" class="card-img-top w-100" style="height: 380px; object-fit: cover;" alt="{{ $movie->name }}">
                        @else
                            <div class="bg-secondary d-flex align-items-center justify-content-center w-100" style="height: 380px;">
                                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                            </div>
                        @endif

                        <div class="position-absolute top-0 start-0 w-100 d-flex justify-content-between p-2 z-2">
                            <span class="badge bg-danger rounded-1 px-2 py-1" style="font-size: 0.75rem;">{{ $movie->language ?? 'TIẾNG VIỆT' }}</span>
                            <span class="badge border border-warning text-warning rounded-pill px-2 py-1 d-flex align-items-center" style="background: rgba(0,0,0,0.6); font-size: 0.8rem;">
                                <i class="bi bi-clock me-1"></i> {{ $movie->duration }}'
                            </span>
                        </div>

                        <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                            <a href="{{ route('movie.details', $movie->id) }}" class="btn btn-primary fw-bold px-4 py-2 rounded-pill shadow" style="background-color: #0d6efd; border: none;">
                                <i class="bi bi-ticket-perforated me-1"></i> MUA VÉ
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body p-3 text-start">
                        <h5 class="card-title text-white fw-bold text-truncate mb-2" title="{{ $movie->name }}">{{ $movie->name }}</h5>
                        <p class="text-secondary small mb-0 text-truncate" style="color: #94a3b8 !important;">
                            <i class="bi bi-person-square me-1"></i> Đạo diễn: {{ $movie->director ?? 'Đang cập nhật' }}
                        </p>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-film text-secondary mb-3 d-block" style="font-size: 4rem;"></i>
                <h5 class="text-white">Không tìm thấy bộ phim nào phù hợp!</h5>
                <p class="text-muted">Vui lòng thử lại với điều kiện lọc khác.</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    /* CS Thiết kế cũ của sếp */
    .movie-card {
        transition: all 0.3s ease;
        border: 2px solid transparent !important;
    }
    
    .poster-wrap .overlay {
        background: rgba(0,0,0,0.6);
        opacity: 0;
        transition: 0.3s;
        z-index: 1;
    }

    .movie-card:hover {
        border-color: #3b82f6 !important; 
        box-shadow: 0 0 15px rgba(59, 130, 246, 0.4) !important;
    }
    .movie-card:hover .poster-wrap .overlay {
        opacity: 1; 
    }
</style>

@endsection