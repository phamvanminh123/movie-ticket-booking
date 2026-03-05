@extends('admin.layout')
@section('title', 'Chỉnh sửa Thể loại')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-3 mt-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h4 class="fw-bold text-warning m-0"><i class="bi bi-pencil-square me-2"></i>Chỉnh sửa Thể loại: <span class="text-dark">{{ $genre->name }}</span></h4>
            </div>
            <div class="card-body p-4">
                
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.genres.update', $genre->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Tên thể loại <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-lg bg-light" value="{{ old('name', $genre->name) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Mô tả chi tiết</label>
                        <textarea name="description" class="form-control bg-light" rows="4">{{ old('description', $genre->description) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <a href="{{ route('admin.genres.index') }}" class="btn btn-light fw-bold px-4 me-2 border">Hủy & Quay lại</a>
                        <button type="submit" class="btn btn-warning fw-bold px-5 text-dark"><i class="bi bi-save me-2"></i>Cập nhật</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection