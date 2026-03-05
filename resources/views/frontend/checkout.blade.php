@extends('frontend.layout')
@section('title', 'Thanh Toán Vé & Bắp Nước')

@section('content')
<div class="row justify-content-center mb-5">
    <div class="col-md-10">
        <h2 class="fw-bold text-white mb-4"><span class="text-primary">|</span> THÔNG TIN ĐẶT VÉ</h2>
        
        <div class="row">
            <div class="col-md-7 mb-4 mb-md-0">
                <div class="card bg-dark border-secondary p-4 h-100">
                    <form action="{{ route('booking.store') }}" method="POST" id="paymentForm">
                        @csrf
                        
                        <input type="hidden" name="showtime_id" value="{{ $showtime->id }}">
                        <input type="hidden" name="seats" value="{{ $seats }}">
                        <input type="hidden" name="total_price" id="input_total_price" value="{{ $totalPrice }}">
                        <input type="hidden" name="combos" id="input_combos_summary" value="">

                        <h5 class="text-white fw-bold border-bottom border-secondary pb-3 mb-4">1. Thông tin liên hệ</h5>
                        <div class="mb-3">
                            <label class="form-label text-secondary fw-bold">Họ và Tên *</label>
                            <input type="text" name="customer_name" class="form-control bg-light" placeholder="Nhập họ tên của bạn" value="{{ Auth::check() ? Auth::user()->name : '' }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-secondary fw-bold">Số điện thoại *</label>
                                <input type="text" name="customer_phone" class="form-control bg-light" placeholder="Nhập số điện thoại" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-secondary fw-bold">Email *</label>
                                <input type="email" name="customer_email" class="form-control bg-light" placeholder="Địa chỉ email" value="{{ Auth::check() ? Auth::user()->email : '' }}" required>
                            </div>
                        </div>

                        <h5 class="text-white fw-bold border-bottom border-secondary pb-3 mb-4 mt-5">2. Chọn thêm Bắp & Nước (Tùy chọn)</h5>
                        <div class="combo-list mb-4">
                            @foreach($combos as $item)
                            <div class="combo-item d-flex align-items-center p-3 mb-3 border border-secondary rounded bg-black">
                                <img src="{{ asset($item->image) }}" class="rounded me-3" style="width: 80px; height: 80px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <h6 class="text-white fw-bold mb-1">{{ $item->name }}</h6>
                                    <p class="small text-secondary mb-0">{{ $item->description }}</p>
                                    <span class="text-warning fw-bold">{{ number_format($item->price) }} VNĐ</span>
                                </div>
                                <div class="d-flex align-items-center ms-3">
                                    
                                    <button type="button" class="btn btn-outline-light btn-sm px-2 btn-decrease" data-id="{{ $item->id }}" data-price="{{ $item->price }}" data-name="{{ $item->name }}"><i class="bi bi-dash"></i></button>
                                    
                                    <span class="mx-3 text-white fw-bold fs-5" id="qty_{{ $item->id }}">0</span>
                                    
                                    <button type="button" class="btn btn-outline-primary btn-sm px-2 btn-increase" data-id="{{ $item->id }}" data-price="{{ $item->price }}" data-name="{{ $item->name }}"><i class="bi bi-plus"></i></button>
                                
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <h5 class="text-white fw-bold border-bottom border-secondary pb-3 mb-4 mt-5">3. Phương thức thanh toán</h5>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="pay1" value="Chuyển khoản QR" checked onchange="toggleQR()">
                            <label class="form-check-label text-white fw-bold" for="pay1">Chuyển khoản MB Bank (Quét mã QR)</label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="pay2" value="Momo" onchange="toggleQR()">
                            <label class="form-check-label text-white" for="pay2">Ví điện tử Momo (Bảo trì)</label>
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="radio" name="payment_method" id="pay3" value="Tiền mặt" onchange="toggleQR()">
                            <label class="form-check-label text-white" for="pay3">Thanh toán tại quầy</label>
                        </div>

                        <div id="qr_code_area" class="text-center p-4 border border-secondary rounded bg-light mb-4 shadow" style="display: block;">
                            <p class="fw-bold text-success mb-2 fs-5">Quét mã để thanh toán tự động</p>
                            <img id="vietqr_img" 
                                 src="https://img.vietqr.io/image/MB-0961414297-compact2.png?amount={{ $totalPrice }}&addInfo=Thanh toan ve phim&accountName=PHAM VAN MINH" 
                                 alt="Mã QR MB Bank" 
                                 class="img-fluid border"
                                 style="max-width: 220px; border-radius: 12px;">
                                 
                            <p class="text-dark fw-bold mt-3 fs-5 mb-0">Số tiền: <span class="text-danger" id="qr_amount_text">{{ number_format($totalPrice) }} VNĐ</span></p>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card bg-dark border-primary p-0 overflow-hidden h-100 shadow">
                    <div class="bg-primary text-white text-center py-3 fw-bold fs-5">TÓM TẮT ĐƠN HÀNG</div>
                    <div class="p-4">
                        <h4 class="text-white fw-bold mb-1">{{ $showtime->movie->name }}</h4>
                        <p class="text-secondary mb-4 border-bottom border-secondary pb-2">{{ $showtime->cinema->name }} | {{ $showtime->room->name }}</p>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Thời gian:</span>
                            <span class="text-white fw-bold">{{ \Carbon\Carbon::parse($showtime->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($showtime->date)->format('d/m/Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Ghế đã chọn:</span>
                            <span class="text-warning fw-bold fs-5">{{ $seats }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 border-bottom border-secondary pb-2">
                            <span class="text-secondary">Giá vé gốc:</span>
                            <span class="text-white">{{ number_format($totalPrice) }} đ</span>
                        </div>

                        <div id="selected_combos_area" style="display: none;">
                            <p class="text-secondary small mb-1">Combo bắp nước:</p>
                            <div id="combos_detail_list" class="mb-4"></div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-end mt-4 mb-4">
                            <span class="text-secondary fs-5 fw-bold">TỔNG TIỀN:</span>
                            <span class="text-danger fw-bold fs-2" id="display_total_price">{{ number_format($totalPrice) }} đ</span>
                        </div>

                        <button type="button" class="btn btn-primary btn-lg w-100 py-3 fw-bold shadow" onclick="if(document.getElementById('paymentForm').reportValidity()) { document.getElementById('paymentForm').submit(); }">XÁC NHẬN ĐẶT VÉ</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Đã bọc dấu nháy đơn để trị dứt điểm báo lỗi của VS Code
    let basePrice = parseInt('{{ $totalPrice }}'); 
    let currentComboPrice = 0;
    let selectedCombos = {}; 

    function changeQty(id, change, price, name) {
        let qtySpan = document.getElementById('qty_' + id);
        let currentQty = parseInt(qtySpan.innerText);
        let newQty = currentQty + change;

        if (newQty < 0) return; 

        qtySpan.innerText = newQty;
        currentComboPrice += (change * price);

        if (newQty > 0) {
            selectedCombos[name] = newQty;
        } else {
            delete selectedCombos[name];
        }

        updateUI();
    }

    function updateUI() {
        let finalTotal = basePrice + currentComboPrice;
        
        document.getElementById('display_total_price').innerText = new Intl.NumberFormat('vi-VN').format(finalTotal) + ' đ';
        document.getElementById('qr_amount_text').innerText = new Intl.NumberFormat('vi-VN').format(finalTotal) + ' VNĐ';
        
        document.getElementById('input_total_price').value = finalTotal;

        let summary = [];
        let detailHtml = "";
        for (let name in selectedCombos) {
            summary.push(name + " x" + selectedCombos[name]);
            detailHtml += `<div class="d-flex justify-content-between small text-white">
                                <span>+ ${name} (x${selectedCombos[name]})</span>
                            </div>`;
        }
        document.getElementById('input_combos_summary').value = summary.join(", ");
        
        let area = document.getElementById('selected_combos_area');
        if (summary.length > 0) {
            area.style.display = 'block';
            document.getElementById('combos_detail_list').innerHTML = detailHtml;
        } else {
            area.style.display = 'none';
        }

        let qrImg = document.getElementById('vietqr_img');
        let newQrUrl = `https://img.vietqr.io/image/MB-0961414297-compact2.png?amount=${finalTotal}&addInfo=Thanh toan ve phim&accountName=PHAM VAN MINH`;
        qrImg.src = newQrUrl;
    }

    function toggleQR() {
        var isQR = document.getElementById('pay1').checked;
        document.getElementById('qr_code_area').style.display = isQR ? 'block' : 'none';
    }

    document.addEventListener("DOMContentLoaded", function() {
        toggleQR();

        document.querySelectorAll('.btn-decrease').forEach(function(btn) {
            btn.addEventListener('click', function() {
                changeQty(this.dataset.id, -1, parseInt(this.dataset.price), this.dataset.name);
            });
        });

        document.querySelectorAll('.btn-increase').forEach(function(btn) {
            btn.addEventListener('click', function() {
                changeQty(this.dataset.id, 1, parseInt(this.dataset.price), this.dataset.name);
            });
        });
    });
</script>

<style>
    .combo-item { transition: all 0.3s ease; }
    .combo-item:hover { border-color: #3b82f6 !important; background-color: #111 !important; }
</style>
@endsection