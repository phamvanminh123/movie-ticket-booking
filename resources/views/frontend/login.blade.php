@extends('frontend.layout')
@section('title', 'Đăng nhập')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-md-5">
        <div class="card bg-dark border-secondary text-white shadow p-4">
            <h3 class="fw-bold text-center mb-4 text-primary">ĐĂNG NHẬP</h3>
            
            @if(session('success'))
                <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-secondary">Email</label>
                    <input type="email" name="email" class="form-control bg-light" required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-secondary">Mật khẩu</label>
                    <input type="password" name="password" class="form-control bg-light" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Đăng Nhập</button>
            </form>
            
            <div class="text-center mt-4">
                <a href="{{ route('password.request') }}" class="text-primary text-decoration-none fw-bold">Quên mật khẩu?</a>
            </div>

            <div class="text-center mt-2">
                <span class="text-secondary">Chưa có tài khoản?</span> <a href="{{ route('register') }}" class="text-primary text-decoration-none">Đăng ký mới</a>
            </div>
        </div>
    </div>
</div>
@endsection