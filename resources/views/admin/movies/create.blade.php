@extends('admin.layout')
@section('title', 'Thêm Phim Mới')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-film me-2"></i>Thêm Phim Mới (Full Option)</h5>
    </div>
    <div class="card-body">
        
        @if($errors->any())
            <div class="alert alert-danger shadow-sm">
                <p class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Hệ thống báo lỗi, sếp kiểm tra lại nhé:</p>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.movies.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <h6 class="text-secondary fw-bold mb-3 border-bottom pb-2">1. Thông tin cơ bản</h6>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Tên phim *</label>
                    <input type="text" name="name" class="form-control bg-light" required placeholder="VD: Avenger: Hồi kết" value="{{ old('name') }}">
                </div>
                
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold text-primary">Thể loại *</label>
                    <select name="genre_id" class="form-select border-primary bg-light" required>
                        <option value="">-- Chọn thể loại --</option>
                        @if(isset($genres) && count($genres) > 0)
                            @foreach($genres as $genre)
                                <option value="{{ $genre->id }}" {{ old('genre_id') == $genre->id ? 'selected' : '' }}>{{ $genre->name }}</option>
                            @endforeach
                        @else
                            <option value="" disabled>Chưa có dữ liệu. Hãy thêm ở Quản lý Thể loại!</option>
                        @endif
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold text-success">Quốc gia *</label>
                    <select name="country_id" class="form-select border-success bg-light" required>
                        <option value="">-- Chọn quốc gia --</option>
                        @if(isset($countries) && count($countries) > 0)
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                            @endforeach
                        @else
                            <option value="" disabled>Chưa có dữ liệu. Hãy thêm ở Quản lý Quốc gia!</option>
                        @endif
                    </select>
                </div>

                <div class="col-md-2 mb-3">
                    <label class="form-label fw-bold">Thời lượng *</label>
                    <input type="number" name="duration" class="form-control bg-light" required placeholder="Phút" value="{{ old('duration') }}">
                </div>

                <h6 class="text-secondary fw-bold mb-3 mt-3 border-bottom pb-2">2. Ê-kíp & Ngôn ngữ</h6>

                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Ngày khởi chiếu</label>
                    <input type="date" name="release_date" class="form-control bg-light" value="{{ old('release_date') }}">
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Đạo diễn</label>
                    <input type="text" name="director" class="form-control bg-light" placeholder="VD: Trấn Thành" value="{{ old('director') }}">
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Ngôn ngữ</label>
                    <input type="text" name="language" class="form-control bg-light" placeholder="VD: Tiếng Việt" value="{{ old('language') }}">
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Trạng thái chiếu</label>
                    <select name="status" class="form-select bg-light">
                        <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Đang chiếu</option>
                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Sắp chiếu</option>
                    </select>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Diễn viên (Cách nhau bằng dấu phẩy)</label>
                    <input type="text" name="cast" class="form-control bg-light" placeholder="VD: Phương Anh Đào, Tuấn Trần..." value="{{ old('cast') }}">
                </div>

                <h6 class="text-secondary fw-bold mb-3 mt-3 border-bottom pb-2">3. Hình ảnh & Truyền thông</h6>

                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Mô tả nội dung phim</label>
                    <textarea name="description" class="form-control bg-light" rows="4" placeholder="Nhập nội dung tóm tắt của phim...">{{ old('description') }}</textarea>
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold text-primary">Poster phim (Tải ảnh lên)</label>
                    <input type="file" name="poster" class="form-control border-primary" accept="image/*">
                    <small class="text-muted">Chỉ hỗ trợ file jpg, jpeg, png, webp. Tối đa 10MB.</small>
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold text-danger">Link Trailer (YouTube)</label>
                    <input type="text" name="trailer" class="form-control border-danger" placeholder="VD: https://youtube.com/watch?v=..." value="{{ old('trailer') }}">
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary px-4 me-2">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary fw-bold px-5">Lưu Phim Vàng</button>
            </div>
        </form>
    </div>
</div>
@endsection