@extends('layouts.app')

@section('title', 'Sewa Sound System Profesional - Paket Lengkap Semua Watt')

@section('content')

<!-- Video Background -->

<!-- Hero Section -->
<section id="home" class="hero" style="background: linear-gradient(rgba(0,61,102,0.6), rgba(0,61,102,0.8)), url('https://images.unsplash.com/photo-1470225620780-dba8ba36b745?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover; padding: 160px 0 120px; min-height: 85vh; display: flex; align-items: center;">
    <div class="container" style="max-width: 1400px; padding: 0 40px;">
        <div class="hero-content" style="max-width: 900px; text-align: left;">
            <h1 style="font-size: clamp(40px, 6vw, 72px); font-weight: 950; color: white; line-height: 1; margin-bottom: 30px; letter-spacing: -2px;">
                Premium Sound for Every <span style="position: relative; display: inline-block; z-index: 1;">Moment<span style="position: absolute; bottom: 8px; left: 0; width: 100%; height: 16px; background: #bef264; z-index: -1; transform: skewX(-10deg);"></span></span>
            </h1>
            <p style="font-size: clamp(16px, 2vw, 20px); color: #f1f5f9; font-weight: 500; margin-bottom: 50px; line-height: 1.6; max-width: 750px;">
                Solusi sewa sound system lengkap untuk event indoor & outdoor, didukung peralatan audio profesional dan teknisi berpengalaman sejak 2010.
            </p>
            <div class="cta-buttons">
                <a href="#packages" class="btn" style="background: #bef264; color: #003d66; padding: 22px 45px; border-radius: 4px; font-weight: 900; font-size: 15px; text-transform: uppercase; letter-spacing: 1px; transition: all 0.3s ease; box-shadow: 0 10px 25px rgba(190,242,100,0.3); border: none;">
                    → KLIK DI SINI UNTUK PILIH PRODUK TERBAIK KAMI
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Navy Bar -->
<div style="background: #002b4d; color: white; padding: 40px 0;">
    <div class="container" style="max-width: 1400px; padding: 0 40px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 40px;">
        <div style="display: flex; align-items: center; gap: 15px; flex: 1; min-width: 250px;">
            <div style="background: rgba(190,242,100,0.1); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #bef264; font-size: 20px; font-weight: 900;">✓</div>
            <span style="font-size: 15px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Tim Profesional Pengalaman 10+ Tahun</span>
        </div>
        <div style="display: flex; align-items: center; gap: 15px; flex: 1; min-width: 250px;">
            <div style="background: rgba(190,242,100,0.1); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #bef264; font-size: 20px; font-weight: 900;">✓</div>
            <span style="font-size: 15px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Persiapan & Desain s.d Pelaksanaan</span>
        </div>
        <div style="display: flex; align-items: center; gap: 15px; flex: 1.2; min-width: 280px;">
            <div style="background: rgba(190,242,100,0.1); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #bef264; font-size: 20px; font-weight: 900;">✓</div>
            <span style="font-size: 15px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Dipercaya Perusahaan Nasional & Internasional</span>
        </div>
    </div>
</div>

<!-- Packages Section -->
<section id="packages" style="background: #f8fafc;">
    <div class="container">
        <h2 class="section-title">PAKET SOUND SYSTEM</h2>
        <p class="section-subtitle">Pilih Sesuai Kebutuhan Acara Anda</p>
        
        <div class="cards-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px;">
            @foreach($products as $product)
            <div class="card" style="{{ $product->is_flash_sale ? 'border-color: #ef4444; box-shadow: 0 4px 14px rgba(239,68,68,0.2);' : ($product->watt == 10000 ? 'border-color: #10b981; box-shadow: 0 4px 14px rgba(16,185,129,0.2);' : '') }}">
                @if($product->is_flash_sale)
                <div style="background: #ef4444; color: white; padding: 5px 15px; border-radius: 20px; display: inline-block; font-size: 12px; font-weight: 700; margin-bottom: 10px;">🔥 FLASH SALE</div>
                @elseif($product->watt == 10000)
                <div style="background: #10b981; color: white; padding: 5px 15px; border-radius: 20px; display: inline-block; font-size: 12px; font-weight: 700; margin-bottom: 10px;">⭐ PALING LARIS</div>
                @endif
                
                <div style="width: 100%; height: 200px; border-radius: 8px; overflow: hidden; margin-bottom: 20px;">
                    <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80' }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                
                <h3>{{ $product->name }}</h3>
                
                <div style="margin: 15px 0;">
                    @if($product->is_flash_sale)
                        <del style="color: #94a3b8; font-size: 14px;">Rp {{ number_format($product->price / 1000, 0) }}{{ $product->price >= 1000000 ? 'JT' : 'K' }}</del>
                    @endif
                    <p style="color: {{ $product->is_flash_sale ? '#ef4444' : '#0ea5e9' }}; font-size: 26px; font-weight: 900; margin-top: 2px;">
                        Rp {{ number_format($product->final_price / 1000, 0) }}{{ $product->final_price >= 1000000 ? 'JT' : 'K' }}
                    </p>
                </div>

                <p style="font-size: 13px; margin-bottom: 15px; color: #64748b;">{{ $product->description }}</p>
                
                <ul style="text-align: left; font-size: 13px; color: #64748b; line-height: 2; min-height: 120px;">
                    @foreach(json_decode($product->specs) as $spec)
                    <li>✓ {{ $spec }}</li>
                    @endforeach
                </ul>
                
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <form action="{{ route('cart.add') }}" method="POST" style="flex: 1;">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="btn" style="width: 100%; min-height: 50px; background: #003d66; color: white; padding: 12px; border-radius: 4px; font-weight: 950; border: none; cursor: pointer; text-transform: uppercase; font-size: 11px; letter-spacing: 1px; transition: all 0.3s ease;">🛒 MASUKKAN KERANJANG</button>
                    </form>
                    <a href="https://wa.me/6281188816688?text=Saya%20mau%20tanya%20{{ $product->name }}" target="_blank" class="btn" style="min-width: 50px; background: #e2e8f0; color: #003d66; border-radius: 4px; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 20px; transition: all 0.3s ease;">
                        💬
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <p style="text-align: center; margin-top: 40px; font-size: 14px; color: #64748b;">
            💡 Harga sudah termasuk: Setup, Operator, dan Bongkar | Belum termasuk: Lighting & Dekorasi (bisa ditambahkan)
        </p>
    </div>
</section>

<!-- Services Section -->
<section id="services" style="padding: 100px 0; background: #ffffff;">
    <div class="container">
        <h2 class="section-title">LAYANAN LENGKAP KAMI</h2>
        <p class="section-subtitle">Solusi Komplet untuk Setiap Kebutuhan Event Anda</p>
        
        <div id="services-grid" class="cards-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <div id="item-sound-system" class="card" style="padding: 0; overflow: hidden; border-radius: 12px; border: 1px solid #e2e8f0; background: white; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 15px rgba(0,0,0,0.05);" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=600&q=80" alt="Sound System" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 25px;">
                    <h3 style="color: #003d66; font-size: 18px; font-weight: 800; margin-bottom: 10px;">Sound System + Operator</h3>
                    <p style="color: #475569; font-size: 14px; line-height: 1.6;">Paket sound system lengkap dengan operator profesional berpengalaman 10+ tahun. Siap handle semua jenis acara!</p>
                </div>
            </div>
            
            <div id="item-lighting" class="card" style="padding: 0; overflow: hidden; border-radius: 12px; border: 1px solid #e2e8f0; background: white; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 15px rgba(0,0,0,0.05);" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="https://images.unsplash.com/photo-1514306191717-45202c1d81ed?auto=format&fit=crop&w=600&q=80" alt="Lighting" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 25px;">
                    <h3 style="color: #003d66; font-size: 18px; font-weight: 800; margin-bottom: 10px;">Lighting Panggung</h3>
                    <p style="color: #475569; font-size: 14px; line-height: 1.6;">Moving head, PAR LED, laser, smoke machine. Bikin acara Anda spektakuler seperti konser internasional!</p>
                </div>
            </div>
            
            <div id="item-multimedia" class="card" style="padding: 0; overflow: hidden; border-radius: 12px; border: 1px solid #e2e8f0; background: white; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 15px rgba(0,0,0,0.05);" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=600&q=80" alt="LED Screen" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 25px;">
                    <h3 style="color: #003d66; font-size: 18px; font-weight: 800; margin-bottom: 10px;">LED Screen & Multimedia</h3>
                    <p style="color: #475569; font-size: 14px; line-height: 1.6;">LED screen indoor/outdoor berbagai ukuran. Proyektor HD untuk presentasi dan video mapping!</p>
                </div>
            </div>

            <div id="item-instrument" class="card" style="padding: 0; overflow: hidden; border-radius: 12px; border: 1px solid #e2e8f0; background: white; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 15px rgba(0,0,0,0.05);" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=600&q=80" alt="Live Music" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 25px;">
                    <h3 style="color: #003d66; font-size: 18px; font-weight: 800; margin-bottom: 10px;">Instrument & Full Band</h3>
                    <p style="color: #475569; font-size: 14px; line-height: 1.6;">Drum set, gitar, bass, keyboard, amplifier. Lengkap untuk live music dan band performance!</p>
                </div>
            </div>

            <div class="card" style="padding: 0; overflow: hidden; border-radius: 12px; border: 1px solid #e2e8f0; background: white; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 15px rgba(0,0,0,0.05);" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="https://images.unsplash.com/photo-1526628953301-3e589a6a8b74?auto=format&fit=crop&w=600&q=80" alt="Streaming" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 25px;">
                    <h3 style="color: #003d66; font-size: 18px; font-weight: 800; margin-bottom: 10px;">Live Streaming Service</h3>
                    <p style="color: #475569; font-size: 14px; line-height: 1.6;">Kamera profesional, switcher, encoder. Streaming acara Anda ke YouTube, FB, Instagram Live!</p>
                </div>
            </div>

            <div class="card" style="padding: 0; overflow: hidden; border-radius: 12px; border: 1px solid #e2e8f0; background: white; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 15px rgba(0,0,0,0.05);" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=600&q=80" alt="Stage" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 25px;">
                    <h3 style="color: #003d66; font-size: 18px; font-weight: 800; margin-bottom: 10px;">Stage & Rigging</h3>
                    <p style="color: #475569; font-size: 14px; line-height: 1.6;">Panggung portable berbagai ukuran, rigging truss untuk gantung speaker dan lighting profesional!</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Us Section -->
<section id="why-us" style="background: #ffffff;">
    <div class="container">
        <h2 class="section-title">KENAPA PILIH KAMI?</h2>
        <p class="section-subtitle">Dipercaya Ratusan Client dari Berbagai Kalangan</p>
        
        <div class="cards-grid">
            <div class="card">
                <div class="card-icon">⚡</div>
                <h3>Peralatan Terbaru</h3>
                <p>Semua peralatan update 2024, terawat, dan selalu dicek sebelum dikirim. Garansi ganti jika ada masalah!</p>
            </div>
            
            <div class="card">
                <div class="card-icon">👨‍🔧</div>
                <h3>Tim Profesional</h3>
                <p>Teknisi dan operator bersertifikat dengan pengalaman 10+ tahun handle ratusan event besar!</p>
            </div>
            
            <div class="card">
                <div class="card-icon">💰</div>
                <h3>Harga Transparan</h3>
                <p>No hidden cost! Harga sudah termasuk setup, operator, dan bongkar. Bisa nego, bisa cicil!</p>
            </div>
            
            <div class="card">
                <div class="card-icon">🚚</div>
                <h3>Free Ongkir Jawa Timur</h3>
                <p>Gratis antar-jemput untuk wilayah Jawa Timur. Luar kota bisa nego!</p>
            </div>
            
            <div class="card">
                <div class="card-icon">⏰</div>
                <h3>Tepat Waktu</h3>
                <p>Setup on time, acara lancar, bongkar cepat. Kami paham betapa pentingnya ketepatan waktu!</p>
            </div>
            
            <div class="card">
                <div class="card-icon">🛡️</div>
                <h3>Asuransi & Garansi</h3>
                <p>Semua peralatan diasuransikan. Jika ada kerusakan teknis, kami ganti tanpa biaya tambahan!</p>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Section -->
<section id="portfolio">
    <div class="container">
        <h2 class="section-title">PORTFOLIO KAMI</h2>
        <p class="section-subtitle">Dari Konsep ke Realita: Peralatan Tepat, Event Hebat!</p>
        
        <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 30px;">
            <!-- Row 1 -->
            <div class="gallery-item" style="border-radius: 12px; overflow: hidden; position: relative; aspect-ratio: 16/10; background: #f1f5f9; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;" onmouseover="this.style.transform='scale(1.03)'; this.style.zIndex='2'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.25)'" onmouseout="this.style.transform='scale(1)'; this.style.zIndex='1'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="{{ asset('images/portfolio/concert.png') }}" alt="Konser" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,61,102,0.9)); padding: 25px; color: white;">
                    <h4 style="font-weight: 800; font-size: 18px; margin: 0;">Konser Musik & Festival</h4>
                </div>
            </div>
            <div class="gallery-item" style="border-radius: 12px; overflow: hidden; position: relative; aspect-ratio: 16/10; background: #f1f5f9; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;" onmouseover="this.style.transform='scale(1.03)'; this.style.zIndex='2'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.25)'" onmouseout="this.style.transform='scale(1)'; this.style.zIndex='1'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="{{ asset('images/portfolio/wedding.png') }}" alt="Wedding" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,61,102,0.9)); padding: 25px; color: white;">
                    <h4 style="font-weight: 800; font-size: 18px; margin: 0;">Pernikahan (Wedding)</h4>
                </div>
            </div>
            <div class="gallery-item" style="border-radius: 12px; overflow: hidden; position: relative; aspect-ratio: 16/10; background: #f1f5f9; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;" onmouseover="this.style.transform='scale(1.03)'; this.style.zIndex='2'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.25)'" onmouseout="this.style.transform='scale(1)'; this.style.zIndex='1'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="{{ asset('images/portfolio/corporate.png') }}" alt="Corporate" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,61,102,0.9)); padding: 25px; color: white;">
                    <h4 style="font-weight: 800; font-size: 18px; margin: 0;">Corporate & Gathering</h4>
                </div>
            </div>

            <!-- Row 2 -->
            <div class="gallery-item" style="border-radius: 12px; overflow: hidden; position: relative; aspect-ratio: 16/10; background: #f1f5f9; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;" onmouseover="this.style.transform='scale(1.03)'; this.style.zIndex='2'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.25)'" onmouseout="this.style.transform='scale(1)'; this.style.zIndex='1'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="{{ asset('images/portfolio/festival.png') }}" alt="Campus" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,61,102,0.9)); padding: 25px; color: white;">
                    <h4 style="font-weight: 800; font-size: 18px; margin: 0;">Event Kampus & Sekolah</h4>
                </div>
            </div>
            <div class="gallery-item" style="border-radius: 12px; overflow: hidden; position: relative; aspect-ratio: 16/10; background: #f1f5f9; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;" onmouseover="this.style.transform='scale(1.03)'; this.style.zIndex='2'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.25)'" onmouseout="this.style.transform='scale(1)'; this.style.zIndex='1'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?auto=format&fit=crop&w=800&q=80" alt="Festival" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,61,102,0.9)); padding: 25px; color: white;">
                    <h4 style="font-weight: 800; font-size: 18px; margin: 0;">Karnaval & Festival Budaya</h4>
                </div>
            </div>
            <div class="gallery-item" style="border-radius: 12px; overflow: hidden; position: relative; aspect-ratio: 16/10; background: #f1f5f9; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;" onmouseover="this.style.transform='scale(1.03)'; this.style.zIndex='2'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.25)'" onmouseout="this.style.transform='scale(1)'; this.style.zIndex='1'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=800&q=80" alt="Religious" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,61,102,0.9)); padding: 25px; color: white;">
                    <h4 style="font-weight: 800; font-size: 18px; margin: 0;">Pengajian & Acara Keagamaan</h4>
                </div>
            </div>

            <!-- Row 3 -->
            <div class="gallery-item" style="border-radius: 12px; overflow: hidden; position: relative; aspect-ratio: 16/10; background: #f1f5f9; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;" onmouseover="this.style.transform='scale(1.03)'; this.style.zIndex='2'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.25)'" onmouseout="this.style.transform='scale(1)'; this.style.zIndex='1'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="https://images.unsplash.com/photo-1444653303775-9d41217655ef?auto=format&fit=crop&w=800&q=80" alt="Press" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,61,102,0.9)); padding: 25px; color: white;">
                    <h4 style="font-weight: 800; font-size: 18px; margin: 0;">Press Conference</h4>
                </div>
            </div>
            <div class="gallery-item" style="border-radius: 12px; overflow: hidden; position: relative; aspect-ratio: 16/10; background: #f1f5f9; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;" onmouseover="this.style.transform='scale(1.03)'; this.style.zIndex='2'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.25)'" onmouseout="this.style.transform='scale(1)'; this.style.zIndex='1'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=800&q=80" alt="Exhibition" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,61,102,0.9)); padding: 25px; color: white;">
                    <h4 style="font-weight: 800; font-size: 18px; margin: 0;">Pameran & Exhibition</h4>
                </div>
            </div>
            <div class="gallery-item" style="border-radius: 12px; overflow: hidden; position: relative; aspect-ratio: 16/10; background: #f1f5f9; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;" onmouseover="this.style.transform='scale(1.03)'; this.style.zIndex='2'; this.style.boxShadow='0 25px 50px -12px rgba(0, 0, 0, 0.25)'" onmouseout="this.style.transform='scale(1)'; this.style.zIndex='1'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.05)'">
                <img src="https://images.unsplash.com/photo-1527261834078-9b37d35a4a32?auto=format&fit=crop&w=800&q=80" alt="Outdoor" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,61,102,0.9)); padding: 25px; color: white;">
                    <h4 style="font-weight: 800; font-size: 18px; margin: 0;">Outdoor Party & Gathering</h4>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FAQ Section Modern Redesign -->
<section id="faq" style="background: #ffffff; padding: 120px 0;">
    <div class="container" style="max-width: 1300px;">
        <div style="text-align: center; margin-bottom: 80px;">
            <h2 style="font-size: clamp(32px, 4vw, 48px); font-weight: 950; color: #003d66; margin-bottom: 15px; letter-spacing: -1.5px;">YANG SERING DITANYAKAN</h2>
            <div style="width: 80px; height: 5px; background: #bef264; margin: 0 auto 20px;"></div>
            <p style="font-size: 18px; color: #64748b; font-weight: 500;">Jawaban Lengkap untuk Keraguan Anda Sebelum Memilih Kami</p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 40px;">
            <!-- Delivery Photo Card -->
            <div style="background: #f8fafc; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Delivery" style="width: 100%; height: 250px; object-fit: cover;">
                <div style="padding: 30px;">
                    <h3 style="color: #003d66; font-size: 20px; font-weight: 800; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                        <span>🚚</span> Pengiriman & Lokasi
                    </h3>
                    <p style="color: #475569; font-size: 15px; line-height: 1.7;">
                        <strong>GRATIS ONGKIR Jabodetabek!</strong> Kami menjangkau seluruh area dengan armada sendiri. Luar kota? Tenang, biaya sangat kompetitif dan bisa dinegosiasikan.
                    </p>
                </div>
            </div>

            <!-- Quality/Setup Photo Card -->
            <div style="background: #f8fafc; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                <img src="https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Setup" style="width: 100%; height: 250px; object-fit: cover;">
                <div style="padding: 30px;">
                    <h3 style="color: #003d66; font-size: 20px; font-weight: 800; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                        <span>🔧</span> Setup & Teknisi
                    </h3>
                    <p style="color: #475569; font-size: 15px; line-height: 1.7;">
                        Harga sudah termasuk <strong>Instalasi & Operator Profesional</strong>. Tim kami akan datang lebih awal untuk memastikan semua sistem berfungsi sempurna sebelum acara dimulai.
                    </p>
                </div>
            </div>

            <!-- Payment/Booking Photo Card -->
            <div style="background: #f8fafc; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                <img src="https://images.unsplash.com/photo-1554224155-1696413565d3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Payment" style="width: 100%; height: 250px; object-fit: cover;">
                <div style="padding: 30px;">
                    <h3 style="color: #003d66; font-size: 20px; font-weight: 800; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                        <span>💳</span> Booking & Pembayaran
                    </h3>
                    <p style="color: #475569; font-size: 15px; line-height: 1.7;">
                        DP minimal 30% untuk kunci jadwal. Pelunasan fleksibel. Kami menerima transfer bank dan cash. <strong>Garansi 100% uang kembali</strong> jika ada kendala dari pihak kami.
                    </p>
                </div>
            </div>
        </div>

        <!-- Additional Accordion Style FAQ for secondary questions -->
        <div style="max-width: 900px; margin: 80px auto 0; background: #f1f5f9; border-radius: 15px; padding: 40px;">
            <div style="display: grid; gap: 20px;">
                <div style="background: white; padding: 25px; border-radius: 10px; border-left: 4px solid #003d66;">
                    <h4 style="color: #003d66; font-weight: 800; margin-bottom: 10px;">⏰ Berapa lama durasi sewa?</h4>
                    <p style="margin: 0; color: #64748b; font-size: 14px;">Harian (8-12 jam), mingguan, atau bulanan. Untuk acara full day atau multi-day, kami berikan diskon khusus!</p>
                </div>
                <div style="background: white; padding: 25px; border-radius: 10px; border-left: 4px solid #003d66;">
                    <h4 style="color: #003d66; font-weight: 800; margin-bottom: 10px;">🎤 Apakah bisa tambah mic atau request lagu?</h4>
                    <p style="margin: 0; color: #64748b; font-size: 14px;">Sangat Bisa! Kami sediakan mic wireless tambahan, clip-on, hingga instrument playlist. Operator kami standby melayani request Anda.</p>
                </div>
                <div style="background: white; padding: 25px; border-radius: 10px; border-left: 4px solid #003d66;">
                    <h4 style="color: #003d66; font-weight: 800; margin-bottom: 10px;">📅 Kapan waktu terbaik untuk booking?</h4>
                    <p style="margin: 0; color: #64748b; font-size: 14px;">Disarankan H-7 agar kami bisa menyiapkan unit terbaik. Namun untuk urgent H-1, silakan chat admin, jika stok tersedia kami siap berangkat!</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trust Section -->
<section style="background: #f1f5f9; padding: 60px 0;">
    <div class="container">
        <h3 style="text-align: center; font-size: 20px; font-weight: 800; color: #475569; margin-bottom: 40px; text-transform: uppercase; letter-spacing: 2px;">Telah Dipercaya Oleh</h3>
        <div style="display: flex; justify-content: center; align-items: center; gap: 60px; flex-wrap: wrap; opacity: 0.6; filter: grayscale(1);">
            <div style="font-size: 24px; font-weight: 900; color: #0f172a;">CLIENT LOGO 1</div>
            <div style="font-size: 24px; font-weight: 900; color: #0f172a;">CLIENT LOGO 2</div>
            <div style="font-size: 24px; font-weight: 900; color: #0f172a;">CLIENT LOGO 3</div>
            <div style="font-size: 24px; font-weight: 900; color: #0f172a;">CLIENT LOGO 4</div>
            <div style="font-size: 24px; font-weight: 900; color: #0f172a;">CLIENT LOGO 5</div>
        </div>
    </div>
</section>

<!-- Quick Booking Section -->
<section id="booking-form" style="background: #ffffff; padding: 100px 0;">
    <div class="container" style="max-width: 800px;">
        <h2 class="section-title">REQUEST BOOKING CEPAT</h2>
        <p class="section-subtitle">Isi formulir di bawah ini untuk permintaan sewa cepat. Tim kami akan menghubungi Anda dalam 5 menit.</p>
        
        <form action="{{ route('booking.store') }}" method="POST" style="background: #f8fafc; padding: 40px; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #0f172a;">Nama Lengkap</label>
                    <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit;">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #0f172a;">Nomor WhatsApp</label>
                    <input type="text" name="phone" required placeholder="0812..." style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit;">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #0f172a;">Tanggal Event</label>
                    <input type="date" name="event_date" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit;">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #0f172a;">Lokasi Acara</label>
                    <input type="text" name="location" required placeholder="Kota / Alamat" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit;">
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 18px; font-size: 16px; margin-top: 10px;">🚀 KIRIM PERMINTAAN BOOKING</button>
        </form>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section" style="background: #f8fafc; padding: 100px 20px; text-align: center; border-top: 1px solid #e2e8f0;">
    <div class="container" style="max-width: 1000px; margin: 0 auto;">
        <h2 style="font-size: clamp(32px, 5vw, 54px); font-weight: 950; color: #003d66; margin-bottom: 20px; line-height: 1.1; letter-spacing: -2px;">SIAP BIKIN ACARA ANDA SPEKTAKULER?</h2>
        <p style="font-size: clamp(16px, 2vw, 20px); color: #475569; margin-bottom: 40px; font-weight: 500;">Jangan ragu lagi! Ratusan client puas dengan layanan kami. Konsultasi GRATIS sekarang!</p>
        <a href="https://wa.me/6281188816688?text=Halo,%20saya%20mau%20konsultasi%20paket%20sound%20system%20untuk%20acara%20saya" target="_blank" class="btn" style="background: #10b981; color: white; padding: 22px 50px; border-radius: 4px; font-weight: 900; font-size: 16px; text-transform: uppercase; letter-spacing: 1px; text-decoration: none; display: inline-block; box-shadow: 0 10px 25px rgba(16,185,129,0.3); transition: all 0.3s ease;">
            💬 KONSULTASI GRATIS VIA WHATSAPP
        </a>
        <p style="margin-top: 30px; font-size: 14px; color: #ef4444; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
            ⚡ Respon cepat dalam 5 menit! Booking sekarang sebelum slot penuh!
        </p>
    </div>
</section>

@endsection
