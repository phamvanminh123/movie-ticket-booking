@extends('admin.layout')
@section('title', 'Sửa Khuyến Mãi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark">Sửa Khuyến Mãi: <span class="text-primary">{{ $promotion->title }}</span></h3>
    <a href="{{ route('admin.promotions.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Quay lại</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        
        @if ($errors->any())
            <div class="alert alert-danger shadow-sm mb-4">
                <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Ối, sếp kiểm tra lại thông tin nhé:</div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.promotions.update', $promotion->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Tiêu đề <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ $promotion->title }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Mã Code (Tùy chọn)</label>
                    <input type="text" name="code" class="form-control" value="{{ $promotion->code }}">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Hình ảnh Banner (Để trống nếu không đổi)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    @if($promotion->image)
                        <div class="mt-3">
                            <p class="mb-1 text-muted small">Ảnh hiện tại:</p>
                            <img src="{{ asset($promotion->image) }}" width="200" class="rounded shadow-sm">
                        </div>
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Hạn sử dụng</label>
                    <input type="text" name="end_date" class="form-control" value="{{ $promotion->end_date }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Mô tả chi tiết</label>
                <textarea name="description" class="form-control" rows="4">{{ $promotion->description }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="1" {{ $promotion->status == 1 ? 'selected' : '' }}>Đang chạy (Sẽ hiển thị ngoài web)</option>
                    <option value="0" {{ $promotion->status == 0 ? 'selected' : '' }}>Tạm ẩn</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary fw-bold px-4 py-2"><i class="bi bi-check-circle me-1"></i> CẬP NHẬT</button>
        </form>
    </div>
</div>
@endsection