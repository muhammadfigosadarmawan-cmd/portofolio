    <!-- HERO -->
    <section id="home" class="hero section">
      <div class="hero-grid"></div><div class="hero-orb orb-one"></div><div class="hero-orb orb-two"></div>
      <div class="container hero-layout">
        <div class="hero-copy reveal">
          <div class="eyebrow"><span class="status-dot"></span> PORTOFOLIO MAHASISWA INFORMATIKA</div>
          <p class="hero-greeting">Halo, perkenalkan saya</p>
          <h1>Muhammad Figo<br><span class="gradient-text">Darmawan.</span></h1>
          <h2 class="hero-role">Informatics Student <span class="role-divider">|</span> <span id="typing-text">Aspiring Web Developer</span><span class="typing-cursor">|</span></h2>
          <p class="hero-description">Mahasiswa S1 Informatika Universitas Teknokrat Indonesia yang tertarik pada pengembangan web, desain antarmuka, dan teknologi yang dapat membantu menyelesaikan masalah sehari-hari.</p>
          <div class="hero-actions">
            <a href="<?php echo e(asset('cv-figo.pdf')); ?>" class="button button-primary" download>Unduh CV <span>↓</span></a>
            <a href="#contact" class="button button-secondary">Kontak Saya <span>↗</span></a>
          </div>
          <div class="hero-socials">
            <a href="<?php echo e($profile['github']); ?>" target="_blank" rel="noreferrer">GitHub ↗</a>
            <a href="<?php echo e($profile['linkedin']); ?>" target="_blank" rel="noreferrer">LinkedIn ↗</a>
            <a href="mailto:<?php echo e($profile['email']); ?>">Email ↗</a>
          </div>
        </div>
        <div class="hero-visual reveal">
          <div class="visual-glow"></div>
          <div class="profile-frame">
            <div class="frame-top"><span></span><span></span><span></span><p>FIGO_PROFILE.EXE</p></div>
            <div class="profile-placeholder" id="profile-placeholder"><div class="profile-initials">FD</div><div class="profile-caption">INFORMATICS STUDENT</div></div>
            <img class="profile-photo" id="profile-photo" src="<?php echo e(asset('images/foto-figo.jpg')); ?>" alt="Foto profil Muhammad Figo Darmawan">
          </div>
          <div class="profile-tag tag-top"><span class="tag-icon">✦</span><div><b>Creative</b><small>Problem Solver</small></div></div>
          <div class="profile-tag tag-bottom"><span class="tag-icon">&lt;/&gt;</span><div><b>Code & Design</b><small>Learn and build</small></div></div>
          <div class="floating-chip chip-one">TAILWIND CSS</div><div class="floating-chip chip-two">LARAVEL · PHP</div>
        </div>
      </div>
      <a class="scroll-indicator" href="#about"><span class="scroll-line"></span> SCROLL TO EXPLORE</a>
    </section>
<?php /**PATH C:\Users\MSI\Downloads\portfolio-laravel\portfolio\resources\views/portfolio/partials/hero.blade.php ENDPATH**/ ?>