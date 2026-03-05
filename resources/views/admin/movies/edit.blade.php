@extends('admin.layout')
@section('title', 'Sửa Phim')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-pencil-square me-2"></i>Chỉnh sửa Phim: {{ $movie->name }}</h5>
    </div>
    <div class="card-body">
        
        <form action="{{ route('admin.movies.update', $movie->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tên phim *</label>
                    <input type="text" name="name" class="form-control bg-light" value="{{ $movie->name }}" required>
                </div>
                
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Thời lượng (phút) *</label>
                    <input type="number" name="duration" class="form-control bg-light" value="{{ $movie->duration }}" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Ngày khởi chiếu</label>
                    <input type="date" name="release_date" class="form-control bg-light" value="{{ $movie->release_date }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Đạo diễn</label>
                    <input type="text" name="director" class="form-control bg-light" value="{{ $movie->director }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Ngôn ngữ</label>
                    <input type="text" name="language" class="form-control bg-light" value="{{ $movie->language }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Trạng thái chiếu</label>
                    <select name="status" class="form-select bg-light">
                        <option value="1" {{ $movie->status == 1 ? 'selected' : '' }}>Đang chiếu</option>
                        <option value="0" {{ $movie->status == 0 ? 'selected' : '' }}>Sắp chiếu</option>
                    </select>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Diễn viên</label>
                    <input type="text" name="cast" class="form-control bg-light" value="{{ $movie->cast }}">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Mô tả nội dung phim</label>
                    <textarea name="description" class="form-control bg-light" rows="4">{{ $movie->description }}</textarea>
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold text-primary">Cập nhật Poster mới (Bỏ trống nếu giữ nguyên)</label>
                    <input type="file" name="poster" class="form-control border-primary" accept="image/*">
                    @if($movie->poster)
                        <div class="mt-2 text-secondary small">Ảnh hiện tại: <br> <img src="{{ asset($movie->poster) }}" width="80" class="mt-1 rounded"></div>
                    @endif
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold text-danger">Link Trailer (YouTube)</label>
                    <input type="text" name="trailer" class="form-control border-danger" value="{{ $movie->trailer }}">
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary px-4 me-2">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary fw-bold px-5">Cập Nhật Phim</button>
            </div>
        </form>
    </div>
</div>
@endsection