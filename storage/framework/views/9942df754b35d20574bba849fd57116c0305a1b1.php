    <!-- CONTACT -->
    <section id="contact" class="section contact-section">
      <div class="container">
        <div class="contact-panel reveal">
          <div class="contact-copy"><p class="section-kicker">06 / KONTAK</p><h2>Mari terhubung dan<br><span class="gradient-text">berkolaborasi.</span></h2><p>Isi formulir berikut untuk mengirim pesan. Pesanmu akan tersimpan di database dan dibaca oleh pemilik portofolio.</p>
            <div class="contact-detail"><span class="contact-detail-icon">✉</span><div><small>Email</small><p><a href="mailto:<?php echo e($profile['email']); ?>"><?php echo e($profile['email']); ?></a></p></div></div>
            <div class="contact-detail"><span class="contact-detail-icon">⌁</span><div><small>Lokasi</small><p><?php echo e($profile['location']); ?></p></div></div>
            <div class="contact-detail"><span class="contact-detail-icon">⌘</span><div><small>GitHub</small><p><a href="<?php echo e($profile['github']); ?>" target="_blank" rel="noreferrer"><?php echo e($profile['github_label']); ?></a></p></div></div>
          </div>
          <form id="contact-form" class="contact-form" method="POST" action="<?php echo e(route('contact.store')); ?>">
            <?php echo csrf_field(); ?>
            <label for="name">Nama Lengkap</label><input id="name" name="name" type="text" placeholder="Masukkan nama lengkap" autocomplete="name" value="<?php echo e(old('name')); ?>" required>
            <label for="email">Alamat Email</label><input id="email" name="email" type="email" placeholder="nama@email.com" autocomplete="email" value="<?php echo e(old('email')); ?>" required>
            <label for="subject">Subjek</label><input id="subject" name="subject" type="text" placeholder="Subjek pesan" value="<?php echo e(old('subject')); ?>" required>
            <label for="message">Isi Pesan</label><textarea id="message" name="message" rows="5" placeholder="Tulis pesan yang ingin disampaikan..." required><?php echo e(old('message')); ?></textarea>
            <button class="button button-primary submit-button" type="submit">Kirim Pesan <span>↗</span></button>
            <p id="form-status" class="form-note" aria-live="polite"><?php if(session('status')): ?><?php echo e(session('status')); ?><?php elseif($errors->any()): ?><?php echo e($errors->first()); ?><?php else: ?> Mohon lengkapi semua bidang formulir.<?php endif; ?></p>
          </form>
        </div>
      </div>
    </section>
<?php /**PATH C:\Users\MSI\Downloads\portfolio-laravel\portfolio\resources\views/portfolio/partials/contact.blade.php ENDPATH**/ ?>