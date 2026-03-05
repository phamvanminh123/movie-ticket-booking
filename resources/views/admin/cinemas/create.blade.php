@extends('admin.layout')
@section('title', 'Thêm Rạp Mới')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-plus-circle me-2"></i>Khai Trương Chi Nhánh Rạp Mới</h5>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger">Vui lòng nhập đầy đủ Tên và Địa chỉ rạp!</div>
                @endif

                <form action="{{ route('admin.cinemas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên chi nhánh Rạp *</label>
                        <input type="text" name="name" class="form-control bg-light" placeholder="VD: Cine Ticket Ngã Tư Sở" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Thành phố / Khu vực</label>
                        <input type="text" name="city" class="form-control bg-light" placeholder="VD: Hà Nội">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Địa chỉ chi tiết *</label>
                        <textarea name="address" class="form-control bg-light" rows="3" placeholder="VD: Tầng 4, Vincom Mega Mall, Đống Đa..." required></textarea>
                    </div>

                    <hr class="text-secondary">
                    <div class="d-flex justify-content-end mt-3">
                        <a href="{{ route('admin.cinemas.index') }}" class="btn btn-secondary px-4 me-2">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary fw-bold px-5">Xây Dựng Rạp</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection