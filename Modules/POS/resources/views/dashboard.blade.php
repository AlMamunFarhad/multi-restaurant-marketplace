@extends('pos::layouts.master')

@section('pos_title', 'POS Dashboard')
@section('pos_header_title', 'POS Dashboard')
@section('pos_header_subtitle', 'Restaurant Panel >> POS')

@push('style_section')
<style>
    /* Premium Dashboard Styles */
    .dashboard-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .kpi-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 10px 20px -5px rgba(0,0,0,0.05), 0 4px 6px -2px rgba(0,0,0,0.025);
        border: 1px solid rgba(226, 232, 240, 0.8);
        display: flex;
        flex-direction: column;
        justify-content: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(99, 102, 241, 0.1), 0 10px 10px rgba(99, 102, 241, 0.05);
    }

    /* Soft background decorative circles */
    .kpi-card::before {
        content: '';
        position: absolute;
        top: -20px;
        right: -20px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(99,102,241,0.1) 0%, rgba(168,85,247,0.05) 100%);
        z-index: 0;
    }

    .kpi-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        position: relative;
        z-index: 1;
    }

    .kpi-title {
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .kpi-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .icon-indigo { background: #e0e7ff; color: #4f46e5; }
    .icon-emerald { background: #d1fae5; color: #059669; }
    .icon-amber { background: #fef3c7; color: #d97706; }

    .kpi-value {
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
        position: relative;
        z-index: 1;
    }

    .kpi-meta {
        font-size: 13px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 6px;
        position: relative;
        z-index: 1;
    }

    /* Chart Card */
    .chart-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 10px 20px -5px rgba(0,0,0,0.05);
        border: 1px solid rgba(226, 232, 240, 0.8);
        margin-top: 24px;
    }

    .chart-header {
        margin-bottom: 20px;
    }
    
    .chart-title {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
    }
    
    .chart-subtitle {
        font-size: 13px;
        color: #64748b;
        margin-top: 4px;
    }
</style>
@endpush

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">POS Dashboard</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.sale.create') }}" class="crancy-btn" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none; box-shadow: 0 4px 12px rgba(99,102,241,0.3);"><i class="fas fa-cash-register"></i> New Sale</a>
                        <a href="{{ route('pos.shift.index') }}" class="crancy-btn bg-white border text-dark"><i class="fas fa-user-clock text-primary"></i> Shift</a>
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn bg-white border text-dark"><i class="fas fa-chart-line text-success"></i> Reports</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-kpi-grid">
            <!-- Shift Status -->
            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-title">Current Shift</div>
                    <div class="kpi-icon icon-indigo">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                @if($openShift)
                    <div class="kpi-value">Open</div>
                    <div class="kpi-meta"><span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1"><i class="fas fa-circle text-success" style="font-size:8px; margin-right:4px;"></i> Active</span> Opened {{ $openShift->opened_at->format('M d, Y h:i A') }}</div>
                @else
                    <div class="kpi-value text-danger">Closed</div>
                    <div class="kpi-meta"><span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1">Inactive</span> No open shift</div>
                @endif
            </div>

            <!-- Today Orders -->
            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-title">Today's Orders</div>
                    <div class="kpi-icon icon-emerald">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                </div>
                <div class="kpi-value">{{ number_format($todayOrders) }}</div>
                <div class="kpi-meta"><i class="fas fa-store"></i> POS channel orders</div>
            </div>

            <!-- Today Sales -->
            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-title">Today's Sales</div>
                    <div class="kpi-icon icon-amber">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                <div class="kpi-value"><span style="font-size:20px; color:#94a3b8; font-weight:600; margin-right:2px;">$</span>{{ number_format((float)$todaySales, 2) }}</div>
                <div class="kpi-meta"><i class="fas fa-chart-bar"></i> Gross POS sales</div>
            </div>
        </div>

        <!-- Sales Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">Sales Overview (Last 7 Days)</div>
                <div class="chart-subtitle">Revenue trend from POS channel</div>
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
            
            // Create a gorgeous gradient for the line chart fill
            const gradient = ctx.createLinearGradient(0, 0, 0, 320);
            gradient.addColorStop(0, 'rgba(99, 102, 241, 0.4)');
            gradient.addColorStop(1, 'rgba(99, 102, 241, 0.0)');
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Gross Sales',
                        data: salesData,
                        borderColor: '#6366f1',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#6366f1',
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
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleFont: { size: 13, family: 'sans-serif' },
                            bodyFont: { size: 14, weight: 'bold', family: 'sans-serif' },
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
                                font: { size: 11 },
                                callback: function(value) {
                                    return '$' + value;
                                }
                            }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: {
                                color: '#94a3b8',
                                font: { size: 12 }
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
