@extends('layouts.app')

@section('title', 'Pemesanan Berhasil - Sound System Pro')

@section('content')
<section style="padding: 100px 0; min-height: 80vh; background: #f8fafc;">
    <div class="container" style="max-width: 800px;">
        <div style="background: white; border-radius: 20px; padding: 50px; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.05);">
            <div style="font-size: 80px; margin-bottom: 20px; color: #10b981;">✅</div>
            <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; margin-bottom: 15px;">PESANAN BERHASIL!</h2>
            <p style="color: #64748b; margin-bottom: 40px; font-size: 18px;">Terima kasih atas kepercayaan Anda. Pesanan Anda telah diterima dan sedang diproses.</p>

            <div style="background: #f8fafc; border-radius: 15px; padding: 30px; margin-bottom: 40px; text-align: left;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <span style="color: #64748b;">Nomor Invoice:</span>
                    <span style="font-weight: 700; color: #0f172a;">{{ $order->invoice->invoice_number }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <span style="color: #64748b;">Total Pembayaran:</span>
                    <span style="font-weight: 800; color: #0ea5e9; font-size: 20px;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <span style="color: #64748b;">Status:</span>
                    <span style="padding: 4px 12px; background: #fef3c7; color: #92400e; border-radius: 20px; font-size: 12px; font-weight: 700;">BELUM DIBAYAR</span>
                </div>
            </div>

            <div style="text-align: left; background: #eff6ff; border-radius: 15px; padding: 30px; margin-bottom: 40px; border-left: 5px solid #0ea5e9;">
                <h4 style="color: #1e3a8a; margin-bottom: 15px;">💳 Instruksi Pembayaran:</h4>
                <p style="color: #3b82f6; font-size: 14px; margin-bottom: 10px;">Silakan transfer ke salah satu rekening berikut:</p>
                <div style="display: flex; gap: 40px; margin-top: 15px;">
                    <div>
                        <p style="font-weight: 700; color: #1e3a8a; margin-bottom: 5px;">Bank BCA</p>
                        <p style="color: #1e3a8a;">1234 5678 90</p>
                        <p style="font-size: 12px; color: #1e3a8a;">A/N Sound System Pro</p>
                    </div>
                    <div>
                        <p style="font-weight: 700; color: #1e3a8a; margin-bottom: 5px;">Bank Mandiri</p>
                        <p style="color: #1e3a8a;">0987 6543 21</p>
                        <p style="font-size: 12px; color: #1e3a8a;">A/N Sound System Pro</p>
                    </div>
                </div>
                <p style="margin-top: 25px; font-size: 14px; color: #1e3a8a;">Setelah transfer, silakan konfirmasi melalui WhatsApp dengan melampirkan bukti transfer.</p>
            </div>

            <div style="display: flex; gap: 15px; justify-content: center;">
                <a href="https://wa.me/6281234567890?text=Halo,%20saya%20sudah%20bayar%20invoice%20{{ $order->invoice->invoice_number }}" target="_blank" class="btn btn-primary" style="padding: 15px 40px;">Konfirmasi via WhatsApp</a>
                <a href="{{ route('home') }}" class="btn btn-secondary" style="border: 1px solid #e2e8f0;">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</section>
@endsection
