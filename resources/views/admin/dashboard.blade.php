@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1 style="font-size: 32px; font-weight: 800; color: #0f172a; margin-bottom: 30px;">Admin Dashboard</h1>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <div style="background: #ef4444; padding: 30px; border-radius: 12px; color: white; box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);">
            <p style="font-size: 14px; text-transform: uppercase; font-weight: 700; opacity: 0.9;">Total Order</p>
            <h2 style="font-size: 48px; font-weight: 900; margin-top: 10px;">{{ $orders }}</h2>
        </div>
        
        <div style="background: #10b981; padding: 30px; border-radius: 12px; color: white; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);">
            <p style="font-size: 14px; text-transform: uppercase; font-weight: 700; opacity: 0.9;">Revenue</p>
            <h2 style="font-size: 40px; font-weight: 900; margin-top: 10px;">Rp {{ number_format($revenue) }}</h2>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="margin-top: 40px; background: white; padding: 30px; border-radius: 12px; border: 1px solid #e2e8f0;">
        <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 20px;">Quick Actions</h3>
        <div style="display: flex; gap: 15px;">
            <a href="{{ route('home') }}" class="btn btn-primary">Lihat Web Utama</a>
            <button onclick="alert('Fitur segera hadir!')" class="btn btn-secondary" style="border: 1px solid #e2e8f0;">Pengaturan</button>
        </div>
    </div>
</div>
@endsection
