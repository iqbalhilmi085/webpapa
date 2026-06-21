@extends('layouts.app')

@section('title', 'Keranjang Sewa - Sound System Pro')

@section('content')
<section style="padding: 100px 0; min-height: 80vh; background: #f8fafc;">
    <div class="container">
        <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; margin-bottom: 10px; text-align: center;">KERANJANG SEWA</h2>
        <p style="text-align: center; color: #64748b; margin-bottom: 40px;">Tinjau pesanan Anda sebelum melakukan konfirmasi</p>

        @if($cartItems->count() > 0)
        <div style="background: white; border-radius: 15px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #f1f5f9; text-align: left;">
                        <th style="padding: 15px; color: #0f172a;">Paket</th>
                        <th style="padding: 15px; color: #0f172a;">Harga Satuan</th>
                        <th style="padding: 15px; color: #0f172a;">Jumlah</th>
                        <th style="padding: 15px; color: #0f172a;">Subtotal</th>
                        <th style="padding: 15px; color: #0f172a;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px;">
                            <h4 style="margin: 0; color: #003d66;">{{ $item->product->name }}</h4>
                            <p style="margin: 5px 0 0; font-size: 12px; color: #64748b;">{{ $item->product->watt }} Watt</p>
                        </td>
                        <td style="padding: 15px; color: #003d66; font-weight: 600;">Rp {{ number_format($item->product->final_price, 0, ',', '.') }}</td>
                        <td style="padding: 15px;">
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" style="display: flex; align-items: center; gap: 10px;">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" style="width: 60px; padding: 8px; border: 1px solid #e2e8f0; border-radius: 4px; font-size: 14px;">
                                <button type="submit" style="background: #f1f5f9; border: 1px solid #e2e8f0; padding: 8px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 600;">Update</button>
                            </form>
                        </td>
                        <td style="padding: 15px; color: #003d66; font-weight: 700;">Rp {{ number_format($item->product->final_price * $item->quantity, 0, ',', '.') }}</td>
                        <td style="padding: 15px;">
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" style="background: #fee2e2; color: #ef4444; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; font-size: 13px; font-weight: 700; transition: all 0.2s;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top: 30px; display: flex; justify-content: flex-end; align-items: center; gap: 30px;">
                <div style="text-align: right;">
                    <p style="color: #64748b; margin-bottom: 5px;">Total Keseluruhan:</p>
                    <h3 style="font-size: 24px; color: #003d66; font-weight: 800; margin: 0;">Rp {{ number_format($total, 0, ',', '.') }}</h3>
                </div>
                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn" style="background: #10b981; color: white; padding: 15px 40px; border-radius: 4px; font-weight: 800; border: none; cursor: pointer; font-size: 16px; box-shadow: 0 4px 14px rgba(16,185,129,0.3);">PROSES SEWA SEKARANG</button>
                </form>
            </div>
        </div>
        @else
        <div style="text-align: center; padding: 60px; background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
            <div style="font-size: 64px; margin-bottom: 20px;">🛒</div>
            <h3 style="color: #0f172a; margin-bottom: 10px;">Keranjang Masih Kosong</h3>
            <p style="color: #64748b; margin-bottom: 30px;">Anda belum menambahkan paket apapun ke keranjang.</p>
            <a href="{{ route('home') }}#packages" class="btn btn-primary">Lihat Paket Sound</a>
        </div>
        @endif
    </div>
</section>
@endsection
