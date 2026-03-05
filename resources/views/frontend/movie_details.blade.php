@extends('frontend.layout')
@section('title', $movie->name)

@section('content')
<div class="row mb-5">
    <div class="col-md-4 mb-4 mb-md-0">
        @if($movie->poster)
            <img src="{{ asset($movie->poster) }}" class="img-fluid rounded shadow w-100" alt="{{ $movie->name }}" style="border: 2px solid #334155;">
        @else
            <div class="bg-secondary rounded d-flex align-items-center justify-content-center w-100" style="height: 500px;">
                <i class="bi bi-image text-white fs-1"></i>
            </div>
        @endif
    </div>

    <div class="col-md-8">
        <h1 class="text-white fw-bold mb-3">{{ $movie->name }}</h1>
        
        <div class="mb-4">
            @if(isset($genreName) && $genreName != 'Đang cập nhật')
                <span class="badge bg-danger fs-6 me-2"><i class="bi bi-tags me-1"></i> {{ $genreName }}</span>
            @endif
            @if(isset($countryName) && $countryName != 'Đang cập nhật')
                <span class="badge border border-info text-info fs-6 me-2"><i class="bi bi-globe me-1"></i> {{ $countryName }}</span>
            @endif

            <span class="badge bg-warning text-dark fs-6 me-2"><i class="bi bi-clock me-1"></i> {{ $movie->duration }} phút</span>
            <span class="badge bg-primary fs-6 me-2"><i class="bi bi-calendar-event me-1"></i> Khởi chiếu: {{ $movie->release_date ? \Carbon\Carbon::parse($movie->release_date)->format('d/m/Y') : 'Đang cập nhật' }}</span>
            <span class="badge bg-success fs-6"><i class="bi bi-translate me-1"></i> {{ $movie->language ?? 'Đang cập nhật' }}</span>
        </div>

        <div class="text-secondary mb-4 fs-5">
            <p class="mb-2"><strong><i class="bi bi-person-video me-2"></i>Đạo diễn:</strong> <span class="text-white">{{ $movie->director ?? 'Đang cập nhật' }}</span></p>
            <p class="mb-2"><strong><i class="bi bi-people me-2"></i>Diễn viên:</strong> <span class="text-white">{{ $movie->cast ?? 'Đang cập nhật' }}</span></p>
        </div>

        <h5 class="text-white fw-bold border-bottom border-secondary pb-2 mb-3">Nội dung phim</h5>
        <p class="text-light fs-6" style="line-height: 1.8;">{{ $movie->description ?? 'Chưa có thông tin mô tả cho phim này.' }}</p>

        @if($movie->trailer)
            <a href="{{ $movie->trailer }}" target="_blank" class="btn btn-danger mt-4 fw-bold px-4 py-2 rounded-pill shadow-sm">
                <i class="bi bi-youtube me-2"></i> Xem Trailer
            </a>
        @endif
    </div>
</div>

<div class="row mb-5">
    <div class="col-12">
        <h3 class="fw-bold text-white mb-4"><span class="text-primary">|</span> LỊCH CHIẾU & ĐẶT VÉ</h3>
        
        @if($showtimes->isEmpty())
            <div class="alert alert-dark border-secondary text-center py-5 text-muted">
                <i class="bi bi-calendar-x fs-1 d-block mb-3"></i>
                <h5 class="text-secondary">Hiện chưa có lịch chiếu cho phim này. Vui lòng quay lại sau!</h5>
            </div>
        @else
            @foreach($showtimes as $date => $dailyShowtimes)
                <div class="card bg-dark border-secondary mb-4 shadow-sm">
                    <div class="card-header bg-secondary bg-opacity-25 border-bottom border-secondary py-3">
                        <h5 class="mb-0 text-white fw-bold">
                            <i class="bi bi-calendar3 text-primary me-2"></i>Ngày chiếu: {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-3">
                            @foreach($dailyShowtimes as $show)
                                <a href="{{ route('booking.seats', $show->id) }}" class="btn btn-outline-primary text-start px-4 py-2">
                                    <span class="fw-bold fs-5">{{ \Carbon\Carbon::parse($show->start_time)->format('H:i') }}</span>
                                    <div class="small text-light mt-1">{{ $show->cinema->name }}</div>
                                    <div class="small text-secondary">{{ $show->room->name }}</div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>

<div class="row mb-5">
    <div class="col-12">
        <h3 class="fw-bold text-white mb-4 border-bottom border-secondary pb-3"><span class="text-warning">|</span> ĐÁNH GIÁ TỪ NGƯỜI XEM</h3>
        
        <div class="card bg-dark border-secondary mb-5 shadow-sm" style="border-radius: 12px;">
            <div class="card-body p-4">
                @auth
                    <h5 class="text-white mb-3"><i class="bi bi-pencil-square text-primary me-2"></i>Gửi đánh giá của bạn</h5>
                    
                    @if(session('success'))
                        <div class="alert alert-success bg-success text-white border-0">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('reviews.store', $movie->id) }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label text-light fw-bold me-3">Chấm điểm phim:</label>
                            <div class="rating-css d-inline-block">
                                <div class="star-icon text-warning fs-4" style="cursor: pointer;">
                                    <input type="radio" value="1" name="rating" checked id="rating1" class="d-none">
                                    <label for="rating1"><i class="bi bi-star-fill"></i></label>
                                    
                                    <input type="radio" value="2" name="rating" id="rating2" class="d-none">
                                    <label for="rating2"><i class="bi bi-star-fill"></i></label>
                                    
                                    <input type="radio" value="3" name="rating" id="rating3" class="d-none">
                                    <label for="rating3"><i class="bi bi-star-fill"></i></label>
                                    
                                    <input type="radio" value="4" name="rating" id="rating4" class="d-none">
                                    <label for="rating4"><i class="bi bi-star-fill"></i></label>
                                    
                                    <input type="radio" value="5" name="rating" id="rating5" class="d-none">
                                    <label for="rating5"><i class="bi bi-star-fill"></i></label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <textarea name="comment" class="form-control bg-secondary text-white border-secondary" rows="3" placeholder="Chia sẻ cảm nhận của bạn về bộ phim này..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary fw-bold px-4 rounded-pill">Gửi Đánh Giá</button>
                    </form>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const stars = document.querySelectorAll('.star-icon label');
                            const radios = document.querySelectorAll('.star-icon input');
                            
                            stars.forEach((star, index) => {
                                star.addEventListener('click', () => {
                                    radios[index].checked = true;
                                    // Đổi màu các sao trước nó thành vàng, sau nó thành xám
                                    stars.forEach((s, i) => {
                                        if(i <= index) {
                                            s.innerHTML = '<i class="bi bi-star-fill text-warning"></i>';
                                        } else {
                                            s.innerHTML = '<i class="bi bi-star text-secondary"></i>';
                                        }
                                    });
                                });
                            });
                        });
                    </script>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-lock text-secondary fs-1 d-block mb-3"></i>
                        <h5 class="text-white">Bạn cần đăng nhập để đánh giá phim này</h5>
                        <p class="text-muted">Chia sẻ cảm nhận của bạn với cộng đồng yêu phim.</p>
                        <a href="{{ route('login') }}" class="btn btn-outline-primary fw-bold px-4 rounded-pill mt-2">Đăng Nhập Ngay</a>
                    </div>
                @endauth
            </div>
        </div>

        @php
            // Lấy danh sách bình luận của phim này (Mẹo: Có thể chuyển việc lấy dữ liệu này về Controller cho chuẩn MVC)
            $reviews = \App\Models\Review::with('user')->where('movie_id', $movie->id)->orderBy('created_at', 'desc')->get();
        @endphp

        @if($reviews->count() > 0)
            <div class="d-flex flex-column gap-3">
                @foreach($reviews as $review)
                    <div class="card bg-dark border-secondary border-opacity-50 shadow-sm" style="border-radius: 10px;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 45px; height: 45px; font-size: 1.2rem;">
                                        {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <h6 class="text-white fw-bold mb-0">{{ $review->user->name ?? 'Người dùng ẩn danh' }}</h6>
                                        <small class="text-muted">{{ $review->created_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                </div>
                                
                                <div class="text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="bi bi-star-fill"></i>
                                        @else
                                            <i class="bi bi-star text-secondary"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            <p class="text-light mt-3 mb-0" style="font-size: 0.95rem;">{{ $review->comment }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-muted py-4">
                <i class="bi bi-chat-square-dots fs-3 d-block mb-2"></i>
                Chưa có đánh giá nào. Hãy là người đầu tiên nhận xét về bộ phim này!
            </div>
        @endif

    </div>
</div>

@endsection