@extends('admin.layout')
@section('title', 'Bảng Điều Khiển')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold text-dark">Bảng điều khiển (Dashboard)</h3>
    <p class="text-muted">Dữ liệu thống kê thời gian thực của CINE TICKET</p>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white h-100" style="border-radius: 12px;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 text-uppercase fw-bold mb-2 small">Tổng Phim</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($totalMovies ?? 0) }}</h2>
                </div>
                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <i class="bi bi-film fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-warning text-dark h-100" style="border-radius: 12px;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-dark text-opacity-50 text-uppercase fw-bold mb-2 small">Tổng Rạp</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($totalCinemas ?? 0) }}</h2>
                </div>
                <div class="bg-dark bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <i class="bi bi-shop fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-info text-white h-100" style="border-radius: 12px;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 text-uppercase fw-bold mb-2 small">Suất Chiếu</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($totalShowtimes ?? 0) }}</h2>
                </div>
                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <i class="bi bi-calendar-check fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white h-100" style="border-radius: 12px;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 text-uppercase fw-bold mb-2 small">Doanh Thu</h6>
                    <h4 class="fw-bold mb-0">{{ number_format($totalRevenue ?? 0, 0, ',', '.') }} đ</h4>
                </div>
                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <i class="bi bi-cash-stack fs-2"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-header bg-white py-3 border-0">
        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-graph-up-arrow me-2"></i>Tình hình doanh thu 7 ngày qua</h5>
    </div>
    <div class="card-body p-4">
        <div style="height: 350px;">
            <canvas id="revenueChart" 
                data-days='@json($days ?? [])' 
                data-revenues='@json($revenues ?? [])'>
            </canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chartElement = document.getElementById('revenueChart');
        if (!chartElement) return;

        const daysLabel = JSON.parse(chartElement.getAttribute('data-days') || '[]');
        const revenuesData = JSON.parse(chartElement.getAttribute('data-revenues') || '[]');

        const ctx = chartElement.getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: daysLabel,
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: revenuesData,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.08)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#0d6efd',
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(context.parsed.y);
                            }
                        }
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('vi-VN') + ' đ';
                            }
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endsection