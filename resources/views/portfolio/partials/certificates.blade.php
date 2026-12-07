    <!-- CERTIFICATES -->
    <section id="certificates" class="section certificates-section">
      <div class="container">
        <div class="section-heading reveal"><p class="section-kicker">05 / SERTIFIKAT & PENCAPAIAN</p><h2>Belajar adalah proses<br><span class="gradient-text">yang terus berjalan.</span></h2><p class="heading-description">Bagian ini disiapkan untuk mencantumkan bukti pelatihan, seminar, sertifikasi, atau lomba.</p></div>
        <div class="certificate-grid">
          @foreach ($certificates as $cert)
          <article class="certificate-card reveal"><div class="certificate-icon">{{ $cert['icon'] }}</div><div class="certificate-content"><span class="certificate-year">{{ $cert['year'] }}</span><h3>{{ $cert['title'] }}</h3><p><strong>Penerbit:</strong> {{ $cert['issuer'] }}</p><p>{{ $cert['description'] }}</p><a href="#contact" class="text-link">Tambahkan detail <span>→</span></a></div></article>
          @endforeach
        </div>
        <p class="timeline-note">Dua kartu di atas adalah placeholder, bukan klaim sertifikat yang sudah dimiliki. Isi dengan data yang benar atau hapus jika belum ada.</p>
      </div>
    </section>
