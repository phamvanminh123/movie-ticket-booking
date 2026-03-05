@extends('admin.layout')
@section('title', 'Thêm Combo Mới')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-3 mt-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h4 class="fw-bold text-primary m-0"><i class="bi bi-plus-circle me-2"></i>Thêm Combo Bắp Nước</h4>
            </div>
            <div class="card-body p-4">
                
                @if($errors->any())
                    <div class="alert alert-danger shadow-sm">
                        <p class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Lỗi rồi sếp ơi:</p>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.combos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold text-dark">Tên Combo <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-lg bg-light" placeholder="VD: Combo Couple 1" value="{{ old('name') }}" required>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold text-danger">Giá bán (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control form-control-lg border-danger bg-light" placeholder="VD: 85000" value="{{ old('price') }}" required min="0">
                        </div>

                        <div class="col-md-12 mb-4">
                            <label class="form-label fw-bold text-dark">Mô tả chi tiết</label>
                            <textarea name="description" class="form-control bg-light" rows="3" placeholder="VD: 1 Bắp phô mai lớn + 2 Nước ngọt cỡ vừa">{{ old('description') }}</textarea>
                        </div>

                        <div class="col-md-8 mb-4">
                            <label class="form-label fw-bold text-primary">Ảnh minh họa (Tối đa 5MB)</label>
                            <input type="file" name="image" class="form-control border-primary" accept="image/*">
                        </div>

                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-bold text-dark">Trạng thái</label>
                            <select name="status" class="form-select bg-light">
                                <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Đang bán</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Hết hàng</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-2 pt-3 border-top">
                        <a href="{{ route('admin.combos.index') }}" class="btn btn-light fw-bold px-4 me-2 border">Hủy & Quay lại</a>
                        <button type="submit" class="btn btn-primary fw-bold px-5"><i class="bi bi-save me-2"></i>Lưu Combo</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection