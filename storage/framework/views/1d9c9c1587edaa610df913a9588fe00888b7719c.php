    <!-- SKILLS -->
    <section id="skills" class="section skills-section">
      <div class="container">
        <div class="section-heading reveal"><p class="section-kicker">02 / KEAHLIAN</p><h2>Teknologi yang saya<br><span class="gradient-text">gunakan dan pelajari.</span></h2><p class="heading-description">Kategori skill di bawah ini dapat diperbarui seiring bertambahnya pengalaman.</p></div>
        <div class="skill-grid">
          <?php $__currentLoopData = $skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <article class="skill-card reveal"><div class="skill-card-head"><span class="skill-icon"><?php echo e($skill['icon']); ?></span><span class="skill-index"><?php echo e(sprintf('%02d', $loop->iteration)); ?></span></div><h3><?php echo e($skill['title']); ?></h3><p><?php echo e($skill['description']); ?></p><div class="skill-tags"><?php $__currentLoopData = $skill['tags']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span<?php echo $tag['highlight'] ? ' class="highlight-tag"' : ''; ?>><?php echo e($tag['label']); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><div class="skill-level"><span style="width:<?php echo e($skill['level']); ?>%"></span></div><small class="skill-caption"><?php echo e($skill['caption']); ?></small></article>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <p class="skills-note">Catatan: indikator merupakan gambaran belajar pribadi, bukan hasil sertifikasi atau penilaian resmi.</p>
      </div>
    </section>
<?php /**PATH C:\Users\MSI\Downloads\portfolio-laravel\portfolio\resources\views/portfolio/partials/skills.blade.php ENDPATH**/ ?>