    <!-- EXPERIENCE / EDUCATION -->
    <section id="experience" class="section experience-section">
      <div class="container">
        <div class="section-heading reveal"><p class="section-kicker">04 / PENDIDIKAN & PENGALAMAN</p><h2>Perjalanan belajar<br><span class="gradient-text">dan pengembangan diri.</span></h2></div>
        <div class="timeline">
          <?php $__currentLoopData = $timeline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <article class="timeline-item reveal"><span class="timeline-dot"></span><div class="timeline-date"><?php echo e($item['date']); ?></div><div class="timeline-card"><span class="timeline-type"><?php echo e($item['type']); ?></span><h3><?php echo e($item['title']); ?></h3><h4><?php echo e($item['subtitle']); ?></h4><p><?php echo e($item['description']); ?></p></div></article>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <p class="timeline-note">Silakan tambahkan nama SMA/SMK, tahun pendidikan, organisasi, magang, atau kepanitiaan yang benar-benar pernah diikuti.</p>
      </div>
    </section>
<?php /**PATH C:\Users\MSI\Downloads\portfolio-laravel\portfolio\resources\views/portfolio/partials/experience.blade.php ENDPATH**/ ?>