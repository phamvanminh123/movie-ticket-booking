@extends('admin.layout')
@section('title', 'Sửa Combo')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-3 mt-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h4 class="fw-bold text-warning m-0"><i class="bi bi-pencil-square me-2"></i>Sửa Combo: <span class="text-dark">{{ $combo->name }}</span></h4>
            </div>
            <div class="card-body p-4">
                
                @if($errors->any())
                    <div class="alert alert-danger shadow-sm">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.combos.update', $combo->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold text-dark">Tên Combo <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-lg bg-light" value="{{ old('name', $combo->name) }}" required>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold text-danger">Giá bán (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control form-control-lg border-danger bg-light" value="{{ old('price', $combo->price) }}" required min="0">
                        </div>

                        <div class="col-md-12 mb-4">
                            <label class="form-label fw-bold text-dark">Mô tả chi tiết</label>
                            <textarea name="description" class="form-control bg-light" rows="3">{{ old('description', $combo->description) }}</textarea>
                        </div>

                        <div class="col-md-8 mb-4">
                            <label class="form-label fw-bold text-primary">Ảnh minh họa (Up ảnh mới để thay đổi)</label>
                            <input type="file" name="image" class="form-control border-primary" accept="image/*">
                            @if($combo->image)
                                <div class="mt-2">
                                    <small class="text-muted d-block mb-1">Ảnh hiện tại:</small>
                                    <img src="{{ asset($combo->image) }}" class="img-thumbnail" width="100">
                                </div>
                            @endif
                        </div>

                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-bold text-dark">Trạng thái</label>
                            <select name="status" class="form-select bg-light">
                                <option value="1" {{ old('status', $combo->status) == '1' ? 'selected' : '' }}>Đang bán</option>
                                <option value="0" {{ old('status', $combo->status) == '0' ? 'selected' : '' }}>Hết hàng</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-2 pt-3 border-top">
                        <a href="{{ route('admin.combos.index') }}" class="btn btn-light fw-bold px-4 me-2 border">Hủy & Quay lại</a>
                        <button type="submit" class="btn btn-warning fw-bold px-5 text-dark"><i class="bi bi-save me-2"></i>Cập nhật</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection