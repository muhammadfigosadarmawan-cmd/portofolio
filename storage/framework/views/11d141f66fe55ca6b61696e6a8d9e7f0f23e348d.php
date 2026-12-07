    <!-- CERTIFICATES -->
    <section id="certificates" class="section certificates-section">
      <div class="container">
        <div class="section-heading reveal"><p class="section-kicker">05 / SERTIFIKAT & PENCAPAIAN</p><h2>Belajar adalah proses<br><span class="gradient-text">yang terus berjalan.</span></h2><p class="heading-description">Bagian ini disiapkan untuk mencantumkan bukti pelatihan, seminar, sertifikasi, atau lomba.</p></div>
        <div class="certificate-grid">
          <?php $__currentLoopData = $certificates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <article class="certificate-card reveal"><div class="certificate-icon"><?php echo e($cert['icon']); ?></div><div class="certificate-content"><span class="certificate-year"><?php echo e($cert['year']); ?></span><h3><?php echo e($cert['title']); ?></h3><p><strong>Penerbit:</strong> <?php echo e($cert['issuer']); ?></p><p><?php echo e($cert['description']); ?></p><a href="#contact" class="text-link">Tambahkan detail <span>→</span></a></div></article>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <p class="timeline-note">Dua kartu di atas adalah placeholder, bukan klaim sertifikat yang sudah dimiliki. Isi dengan data yang benar atau hapus jika belum ada.</p>
      </div>
    </section>
<?php /**PATH C:\Users\MSI\Downloads\portfolio-laravel\portfolio\resources\views/portfolio/partials/certificates.blade.php ENDPATH**/ ?>