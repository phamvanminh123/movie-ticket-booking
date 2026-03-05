@extends('admin.layout')
@section('title', 'Thêm Khuyến Mãi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark">Thêm Khuyến Mãi Mới</h3>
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

        <form action="{{ route('admin.promotions.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Tiêu đề <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required placeholder="VD: Khuyến mãi Thứ 3 vui vẻ">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Mã Code (Tùy chọn)</label>
                    <input type="text" name="code" class="form-control" placeholder="VD: GIAM50K">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Hình ảnh Banner</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Hạn sử dụng</label>
                    <input type="text" name="end_date" class="form-control" placeholder="VD: 31/12/2026">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Mô tả chi tiết</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Nhập thể lệ chương trình..."></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="1">Đang chạy (Sẽ hiển thị ngoài web)</option>
                    <option value="0">Tạm ẩn</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary fw-bold px-4 py-2"><i class="bi bi-save me-1"></i> LƯU KHUYẾN MÃI</button>
        </form>
    </div>
</div>
@endsection