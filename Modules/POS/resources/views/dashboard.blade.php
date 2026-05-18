@extends('pos::layouts.master')

@section('pos_title', 'POS Dashboard')
@section('pos_header_title', 'POS Dashboard')
@section('pos_header_subtitle', 'Restaurant Panel >> POS')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30" style="background:#ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; padding: 24px;">
        <div class="crancy-customer-filter" style="margin-bottom: 24px;">
            <div class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex align-items-center justify-content-between">
                <h4 class="crancy-product-card__title" style="font-size: 22px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px;">
                    <i class="fas fa-chart-pie me-2" style="color: var(--pos-primary, #ea580c) !important;"></i> POS Dashboard
                </h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('pos.sale.create') }}" class="crancy-btn text-white d-flex align-items-center justify-content-center gap-2" style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%) !important; border: none !important; color:#ffffff !important; font-weight: 700; border-radius: 10px; padding: 12px 20px; box-shadow: 0 4px 14px rgba(249, 115, 22, 0.3);">
                        <i class="fas fa-cash-register"></i> New Sale
                    </a>
                    <a href="{{ route('pos.shift.index') }}" class="crancy-btn text-white d-flex align-items-center justify-content-center gap-2" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important; border: none !important; color:#ffffff !important; font-weight: 700; border-radius: 10px; padding: 12px 20px; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.3);">
                        <i class="fas fa-user-clock"></i> Shift Control
                    </a>
                    <a href="{{ route('pos.reports.index') }}" class="crancy-btn text-white d-flex align-items-center justify-content-center gap-2" style="background: linear-gradient(135deg, #10b981 0%, #047857 100%) !important; border: none !important; color:#ffffff !important; font-weight: 700; border-radius: 10px; padding: 12px 20px; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);">
                        <i class="fas fa-chart-line"></i> Reports Panel
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <!-- Shift Status Card -->
            <div class="col-md-4">
                <div class="p-4 rounded-4 position-relative overflow-hidden" style="background: #f0f9ff; border: 1px solid #bae6fd; border-left: 6px solid #0284c7; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01); transition: all 0.3s ease; border-radius: 14px;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div style="font-size: 11px; text-transform: uppercase; color: #0369a1; font-weight: 800; letter-spacing: 0.5px;">Current Shift</div>
                        <div class="d-flex align-items-center justify-content-center rounded-3" style="width: 38px; height: 38px; background: #e0f2fe; color: #0284c7;">
                            <i class="fas fa-clock" style="font-size: 18px;"></i>
                        </div>
                    </div>
                    @if ($openShift)
                        <div class="fw-bold text-slate-800" style="font-size: 28px; color: #0f172a;">Open</div>
                        <div class="mt-2 d-flex align-items-center gap-2" style="font-size: 12px; color: #0369a1; font-weight: 600;">
                            <span class="badge rounded-pill px-2 py-1" style="background: #e0f2fe; color: #0369a1;"><i class="fas fa-circle text-success" style="font-size: 8px; margin-right: 4px;"></i> Active</span>
                            <span>{{ $openShift->opened_at->format('h:i A') }}</span>
                        </div>
                    @else
                        <div class="fw-bold text-danger" style="font-size: 28px; color: #dc2626 !important;">Closed</div>
                        <div class="mt-2 d-flex align-items-center gap-2" style="font-size: 12px; color: #991b1b; font-weight: 600;">
                            <span class="badge rounded-pill px-2 py-1" style="background: #fee2e2; color: #991b1b;">Closed</span>
                            <span>No open shift</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Today Orders Card -->
            <div class="col-md-4">
                <div class="p-4 rounded-4 position-relative overflow-hidden" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-left: 6px solid #16a34a; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01); transition: all 0.3s ease; border-radius: 14px;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div style="font-size: 11px; text-transform: uppercase; color: #15803d; font-weight: 800; letter-spacing: 0.5px;">Today's Orders</div>
                        <div class="d-flex align-items-center justify-content-center rounded-3" style="width: 38px; height: 38px; background: #dcfce7; color: #16a34a;">
                            <i class="fas fa-shopping-bag" style="font-size: 18px;"></i>
                        </div>
                    </div>
                    <div class="fw-bold text-slate-800" style="font-size: 28px; color: #0f172a;">{{ number_format($todayOrders) }}</div>
                    <div class="mt-2 d-flex align-items-center gap-2" style="font-size: 12px; color: #15803d; font-weight: 600;">
                        <span><i class="fas fa-store"></i> POS channel sales</span>
                    </div>
                </div>
            </div>

            <!-- Today Sales Card -->
            <div class="col-md-4">
                <div class="p-4 rounded-4 position-relative overflow-hidden" style="background: #fffbeb; border: 1px solid #fde68a; border-left: 6px solid #ea580c; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01); transition: all 0.3s ease; border-radius: 14px;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div style="font-size: 11px; text-transform: uppercase; color: #b45309; font-weight: 800; letter-spacing: 0.5px;">Today's Revenue</div>
                        <div class="d-flex align-items-center justify-content-center rounded-3" style="width: 38px; height: 38px; background: #fef3c7; color: #ea580c;">
                            <i class="fas fa-wallet" style="font-size: 18px;"></i>
                        </div>
                    </div>
                    <div class="fw-bold text-slate-800" style="font-size: 28px; color: #0f172a;">
                        <span style="font-size:18px; color:#94a3b8; font-weight:600; margin-right:2px;">$</span>{{ number_format((float)$todaySales, 2) }}
                    </div>
                    <div class="mt-2 d-flex align-items-center gap-2" style="font-size: 12px; color: #b45309; font-weight: 600;">
                        <span><i class="fas fa-chart-line"></i> Total collected sales</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales Chart Card -->
        <div class="p-4 rounded-4 mt-4" style="background: #ffffff; border: 1px solid rgba(226, 232, 240, 0.8); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02); border-radius: 14px;">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width: 36px; height: 36px; background: #fff3e0; color: #ea580c;">
                    <i class="fas fa-chart-line" style="font-size: 16px;"></i>
                </div>
                <div>
                    <h5 class="fw-bold m-0" style="font-size: 16px; color: #1e293b;">POS Sales Trend</h5>
                    <div class="text-muted" style="font-size: 12px;">Revenue over the last 7 days</div>
                </div>
            </div>
            <div style="position: relative; height: 320px; width: 100%;">
                <canvas id="posSalesChart"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('js_section')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rawData = @json($chartData);

            // Extract labels and data
            const labels = rawData.map(item => item.date);
            const salesData = rawData.map(item => item.sales);

            const ctx = document.getElementById('posSalesChart').getContext('2d');

            // Create a gorgeous gradient for the line chart fill matching orange theme
            const gradient = ctx.createLinearGradient(0, 0, 0, 320);
            gradient.addColorStop(0, 'rgba(234, 88, 12, 0.4)');
            gradient.addColorStop(1, 'rgba(234, 88, 12, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Gross Sales',
                        data: salesData,
                        borderColor: '#ea580c',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#ea580c',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4 // Smooth curves for organic look
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleFont: {
                                size: 13,
                                family: 'sans-serif'
                            },
                            bodyFont: {
                                size: 14,
                                weight: 'bold',
                                family: 'sans-serif'
                            },
                            padding: 12,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return '$ ' + Number(context.raw).toFixed(2);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f1f5f9',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#94a3b8',
                                font: {
                                    size: 11
                                },
                                callback: function(value) {
                                    return '$' + value;
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                color: '#94a3b8',
                                font: {
                                    size: 12
                                }
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                }
            });
        });
    </script>
@endpush
