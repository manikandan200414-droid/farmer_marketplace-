@extends('layouts.farmer_admin')

@section('styles')
<style>
    .welcome-banner {
        background: var(--primary-gradient);
        color: white;
        padding: 50px;
        border-radius: var(--radius-lg);
        margin-bottom: 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: var(--shadow-strong);
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::after {
        content: '';
        position: absolute;
        top: -20%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .welcome-text h1 {
        font-size: 2.5rem;
        font-weight: 800;
        margin: 0 0 10px;
        letter-spacing: -1px;
    }

    .marketplace-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 30px;
        margin-bottom: 50px;
    }

    .stat-card-p {
        background: #fff;
        padding: 30px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-soft);
        transition: var(--transition);
        border: 1px solid rgba(0,0,0,0.02);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .stat-card-p:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-strong);
    }

    .stat-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }

    .stat-value {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 5px;
        letter-spacing: -1px;
    }

    .stat-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .data-grid {
        display: grid;
        grid-template-columns: 1.8fr 1.2fr;
        gap: 30px;
    }

    .premium-card {
        background: #fff;
        padding: 35px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-soft);
        border: 1px solid rgba(0,0,0,0.02);
    }

    .section-title {
        font-size: 1.4rem;
        font-weight: 800;
        margin-bottom: 30px;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .recent-item {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 15px;
        border-radius: 18px;
        transition: var(--transition);
    }

    .recent-item:hover {
        background: #f8fafc;
    }

    .item-icon-p {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #f0f4f8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: var(--primary-color);
    }

    .logistics-box {
        background: #f8fafc;
        padding: 25px;
        border-radius: 20px;
    }

    .logistics-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #edf2f7;
    }

    .logistics-row:last-child { border-bottom: none; }

    .logistics-label { font-weight: 600; color: var(--text-muted); }
    .logistics-val { font-weight: 800; color: var(--primary-color); }
</style>
@endsection

@section('content')
<div class="welcome-banner">
    <div class="welcome-text">
        <h1>Dashboard</h1>
        <p>Real-time overview of your farmer marketplace performance and metrics.</p>
    </div>
    <div class="banner-btn">
        <i class="fa-solid fa-chart-line" style="font-size: 3rem; opacity: 0.8;"></i>
    </div>
</div>

<div class="marketplace-stats">
    <!-- 1. Total Farmers -->
    <div class="stat-card-p">
        <div class="stat-icon-box" style="background: rgba(56, 161, 105, 0.1); color: #38a169;">
            <i class="fa-solid fa-tractor"></i>
        </div>
        <div class="stat-value">{{ $stats['total_farmers'] }}</div>
        <div class="stat-label">Total Farmers</div>
    </div>

    <!-- 2. Total Customers -->
    <div class="stat-card-p">
        <div class="stat-icon-box" style="background: rgba(49, 130, 206, 0.1); color: #3182ce;">
            <i class="fa-solid fa-user-group"></i>
        </div>
        <div class="stat-value">{{ $stats['total_customers'] }}</div>
        <div class="stat-label">Total Customers</div>
    </div>

    <!-- 3. Total Products -->
    <div class="stat-card-p">
        <div class="stat-icon-box" style="background: rgba(221, 107, 32, 0.1); color: #dd6b20;">
            <i class="fa-solid fa-layer-group"></i>
        </div>
        <div class="stat-value">{{ $stats['total_products'] }}</div>
        <div class="stat-label">Total Products</div>
    </div>

    <!-- 4. Total Orders -->
    <div class="stat-card-p">
        <div class="stat-icon-box" style="background: rgba(217, 119, 6, 0.1); color: #d97706;">
            <i class="fa-solid fa-box-archive"></i>
        </div>
        <div class="stat-value">{{ $stats['total_orders'] }}</div>
        <div class="stat-label">Total Orders</div>
    </div>
</div>

<div class="data-grid">
    <div class="premium-card">
        <div class="section-title">
            <i class="fa-solid fa-bolt" style="color: #f59e0b;"></i>
            Recent Market Activity
        </div>
        <div class="recent-list" style="display: flex; flex-direction: column; gap: 10px;">
            @foreach($recent_activity as $order)
            <div class="recent-item">
                <div class="item-icon-p">
                    <i class="fa-solid fa-basket-shopping"></i>
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 700; font-size: 1rem; color: var(--text-dark);">Order {{ $order->order_number }}</div>
                    <div style="font-size: 0.85rem; color: var(--text-muted);">{{ $order->customer->name }} • {{ $order->created_at->diffForHumans() }}</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 1rem; font-weight: 800; color: var(--text-dark);">${{ number_format($order->total_price, 2) }}</div>
                    <div style="font-size: 0.7rem; font-weight: 800; padding: 4px 10px; border-radius: 20px; background: #fffaf0; color: #dd6b20; text-transform: uppercase;">{{ $order->status }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="premium-card">
        <div class="section-title">Logistics Health</div>
        <div class="logistics-box">
            <div class="logistics-row">
                <span class="logistics-label">Cold Chain Delivery</span>
                <span class="logistics-val">98.5%</span>
            </div>
            <div class="logistics-row">
                <span class="logistics-label">Avg. Farm to Door</span>
                <span class="logistics-val">12.4 hrs</span>
            </div>
            <div class="logistics-row">
                <span class="logistics-label">Vendor Response</span>
                <span class="logistics-val">15 mins</span>
            </div>
        </div>
        <div style="margin-top: 30px;">
            <div style="padding: 20px; border-radius: 15px; background: rgba(0, 180, 219, 0.05); border: 1px dashed var(--primary-color);">
                <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin: 0;">
                    <i class="fa-solid fa-circle-info" style="color: var(--primary-color); margin-right: 8px;"></i>
                    Currently tracking <strong>412 trucks</strong> across regional hubs. All sensor nodes reporting steady temperatures.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
