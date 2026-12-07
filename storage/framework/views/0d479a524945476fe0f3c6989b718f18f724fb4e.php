    <!-- PROJECTS -->
    <section id="projects" class="section projects-section">
      <div class="container">
        <div class="section-heading reveal"><p class="section-kicker">03 / PROYEK PILIHAN</p><h2>Proyek yang sedang<br><span class="gradient-text">membentuk pengalaman saya.</span></h2><p class="heading-description">Gunakan filter untuk melihat kategori proyek. Tautan demo dan repository bisa diganti setelah tersedia.</p></div>
        <div class="project-filters reveal" role="group" aria-label="Filter proyek">
          <button class="filter-btn active" data-filter="all">Semua</button><button class="filter-btn" data-filter="web">Web</button><button class="filter-btn" data-filter="mobile">Mobile</button><button class="filter-btn" data-filter="design">Design</button>
        </div>
        <div class="project-grid">
          <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <article class="project-card reveal" data-category="<?php echo e($project['category']); ?>">
            <div class="project-art project-art-<?php echo e($project['art']); ?>" role="img" aria-label="<?php echo e($project['art_label']); ?>"><?php switch($project['art']):
case ('one'): ?><div class="mock-window"><div class="mock-dots"><i></i><i></i><i></i></div><div class="mock-content"><div class="mock-sidebar"></div><div class="mock-lines"><i></i><i></i><i></i><div class="mock-boxes"><b></b><b></b><b></b></div></div></div></div><?php break; ?>
<?php case ('two'): ?><div class="lamp-scene"><div class="lamp-glow"></div><div class="lamp-shade"></div><div class="lamp-stem"></div><div class="lamp-base"></div></div><?php break; ?>
<?php case ('three'): ?><div class="web-art"><div class="web-art-header"></div><div class="web-art-title"></div><div class="web-art-line"></div><div class="web-art-button"></div></div><?php break; ?>
<?php endswitch; ?><span class="art-label"><?php echo e($project['badge']); ?></span></div>
            <div class="project-body"><div class="project-meta"><span><?php echo e($project['meta']); ?></span><span><?php echo e(sprintf('%02d', $loop->iteration)); ?></span></div><h3><?php echo e($project['title']); ?></h3><p><?php echo e($project['description']); ?></p><div class="project-tags"><?php $__currentLoopData = $project['tags']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($tag); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><div class="project-actions"><a href="<?php echo e($project['demo_url']); ?>" class="project-link"><?php echo e($project['demo_label']); ?> <span>↗</span></a><a href="<?php echo e($profile['github']); ?>" target="_blank" rel="noreferrer" class="project-link">Repository <span>↗</span></a></div></div>
          </article>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <p class="project-disclaimer">Penting: kartu ini menggunakan ilustrasi dan tautan contoh. Ganti dengan screenshot, demo, dan repository asli milikmu sebelum dikumpulkan.</p>
      </div>
    </section>
<?php /**PATH C:\Users\MSI\Downloads\portfolio-laravel\portfolio\resources\views/portfolio/partials/projects.blade.php ENDPATH**/ ?>