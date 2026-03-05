@extends('frontend.layout')
@section('title', 'Đăng ký tài khoản')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-md-5">
        <div class="card bg-dark border-secondary text-white shadow p-4">
            <h3 class="fw-bold text-center mb-4 text-primary">ĐĂNG KÝ</h3>
            
            @if($errors->any())
                <div class="alert alert-danger py-2 mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-secondary">Họ và tên</label>
                    <input type="text" name="name" class="form-control bg-light" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary">Email</label>
                    <input type="email" name="email" class="form-control bg-light" required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-secondary">Mật khẩu</label>
                    <input type="password" name="password" class="form-control bg-light" required minlength="6">
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Đăng Ký Ngay</button>
            </form>
            <div class="text-center mt-3">
                <span class="text-secondary">Đã có tài khoản?</span> <a href="{{ route('login') }}" class="text-primary text-decoration-none">Đăng nhập</a>
            </div>
        </div>
    </div>
</div>
@endsection