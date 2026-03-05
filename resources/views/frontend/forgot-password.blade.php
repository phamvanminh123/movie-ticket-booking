@extends('frontend.layout')
@section('title', 'Quên Mật Khẩu')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card bg-dark border-secondary p-4 mt-5">
            <h4 class="text-white fw-bold mb-4 text-center">QUÊN MẬT KHẨU</h4>
            @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
            @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
            
            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <p class="text-secondary small">Vui lòng nhập email của bạn. Chúng tôi sẽ gửi một liên kết để đặt lại mật khẩu.</p>
                <div class="mb-3">
                    <input type="email" name="email" class="form-control bg-light" placeholder="Nhập email..." required>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">GỬI LIÊN KẾT</button>
            </form>
        </div>
    </div>
</div>
@endsection