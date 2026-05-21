<!-- Footer dengan Social Media -->
@php
$isAdmin = auth()->check() && auth()->user()->role === 'admin';
@endphp
<footer style="background: #0f172a; color: #cbd5e1; padding: 60px 20px 20px; margin-top: 80px; {{ $isAdmin ? 'margin-left: 260px;' : '' }}">
    <div style="max-width: 1400px; margin: 0 auto;">
        <!-- Main Footer Content -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 3rem; margin-bottom: 3rem;">
            <!-- Brand Section -->
            <div>
                <h3 style="color: white; margin-bottom: 1rem; font-size: 1.3rem;">
                    <i class="fas fa-store" style="color: #6366f1;"></i> VERONIKA Fashion
                </h3>
                <p style="color: #9ca3af; margin-bottom: 1.5rem; line-height: 1.6;">
                    Platform belanja online terpercaya dengan koleksi produk berkualitas tinggi dan layanan pelanggan terbaik.
                </p>
                <!-- Social Media Icons -->
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <a href="https://instagram.com" target="_blank" rel="noopener" 
                        style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: all 0.3s;"
                        onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://tiktok.com" target="_blank" rel="noopener"
                        style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: all 0.3s;"
                        onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                        <i class="fab fa-tiktok"></i>
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener"
                        style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #6366f1 0%, #3b82f6 100%); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: all 0.3s;"
                        onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="mailto:ilhamginting849@gmail.com"
                        style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #6366f1 0%, #f43f5e 100%); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: all 0.3s;"
                        onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                        <i class="fas fa-envelope"></i>
                    </a>
                    <a href="https://github.com" target="_blank" rel="noopener"
                        style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #6366f1 0%, #1f2937 100%); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: all 0.3s;"
                        onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                        <i class="fab fa-github"></i>
                    </a>
                </div>
            </div>

            <!-- Kategori -->
            <div>
                <h4 style="color: white; margin-bottom: 1rem;">Kategori Produk</h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 0.75rem;">
                        <a href="/shop?category=pria" style="color: #9ca3af; text-decoration: none; transition: color 0.3s;"
                            onmouseover="this.style.color='white'" onmouseout="this.style.color='#9ca3af'">
                            <i class="fas fa-chevron-right" style="margin-right: 0.5rem; color: #6366f1;"></i> Fashion Pria
                        </a>
                    </li>
                    <li style="margin-bottom: 0.75rem;">
                        <a href="/shop?category=wanita" style="color: #9ca3af; text-decoration: none; transition: color 0.3s;"
                            onmouseover="this.style.color='white'" onmouseout="this.style.color='#9ca3af'">
                            <i class="fas fa-chevron-right" style="margin-right: 0.5rem; color: #6366f1;"></i> Fashion Wanita
                        </a>
                    </li>
                    <li style="margin-bottom: 0.75rem;">
                        <a href="/shop" style="color: #9ca3af; text-decoration: none; transition: color 0.3s;"
                            onmouseover="this.style.color='white'" onmouseout="this.style.color='#9ca3af'">
                            <i class="fas fa-chevron-right" style="margin-right: 0.5rem; color: #6366f1;"></i> Semua Produk
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Menu -->
            <div>
                <h4 style="color: white; margin-bottom: 1rem;">Menu</h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 0.75rem;">
                        <a href="/" style="color: #9ca3af; text-decoration: none; transition: color 0.3s;"
                            onmouseover="this.style.color='white'" onmouseout="this.style.color='#9ca3af'">
                            <i class="fas fa-chevron-right" style="margin-right: 0.5rem; color: #6366f1;"></i> Beranda
                        </a>
                    </li>
                    <li style="margin-bottom: 0.75rem;">
                        <a href="/shop" style="color: #9ca3af; text-decoration: none; transition: color 0.3s;"
                            onmouseover="this.style.color='white'" onmouseout="this.style.color='#9ca3af'">
                            <i class="fas fa-chevron-right" style="margin-right: 0.5rem; color: #6366f1;"></i> Belanja
                        </a>
                    </li>
                    <li style="margin-bottom: 0.75rem;">
                        <a href="/team" style="color: #9ca3af; text-decoration: none; transition: color 0.3s;"
                            onmouseover="this.style.color='white'" onmouseout="this.style.color='#9ca3af'">
                            <i class="fas fa-chevron-right" style="margin-right: 0.5rem; color: #6366f1;"></i> Tim Kami
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kontak -->
            <div>
                <h4 style="color: white; margin-bottom: 1rem;">Hubungi Kami</h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 1rem;">
                        <a href="mailto:ilhamginting849@gmail.com" style="color: #9ca3af; text-decoration: none; transition: color 0.3s;"
                            onmouseover="this.style.color='white'" onmouseout="this.style.color='#9ca3af'">
                            <i class="fas fa-envelope" style="margin-right: 0.5rem; color: #6366f1; width: 20px;"></i> ilhamginting849@gmail.com
                        </a>
                    </li>
                    <li style="margin-bottom: 1rem;">
                        <a href="tel:+6212345678" style="color: #9ca3af; text-decoration: none; transition: color 0.3s;"
                            onmouseover="this.style.color='white'" onmouseout="this.style.color='#9ca3af'">
                            <i class="fas fa-phone" style="margin-right: 0.5rem; color: #6366f1; width: 20px;"></i> 0822-6899-1475
                        </a>
                    </li>
                    <li>
                        <span style="color: #9ca3af;">
                            <i class="fas fa-map-marker-alt" style="margin-right: 0.5rem; color: #6366f1; width: 20px;"></i> Bukittinggi, Indonesia
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Divider -->
        <div style="border-top: 1px solid #374151; padding-top: 2rem; margin-bottom: 2rem;"></div>

        <!-- Footer Bottom -->
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div style="color: #9ca3af; font-size: 0.9rem;">
                <p style="margin: 0;">&copy; 2026 PTIK 6A. Project UAS.</p>
            </div>
            <div style="display: flex; gap: 1.5rem; flex-wrap: wrap;">
                <a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.9rem; transition: color 0.3s;"
                    onmouseover="this.style.color='white'" onmouseout="this.style.color='#9ca3af'">
                    Kebijakan Privasi
                </a>
                <a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.9rem; transition: color 0.3s;"
                    onmouseover="this.style.color='white'" onmouseout="this.style.color='#9ca3af'">
                    Syarat & Ketentuan
                </a>
                <a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.9rem; transition: color 0.3s;"
                    onmouseover="this.style.color='white'" onmouseout="this.style.color='#9ca3af'">
                    FAQ
                </a>
            </div>
        </div>
    </div>
</footer>
