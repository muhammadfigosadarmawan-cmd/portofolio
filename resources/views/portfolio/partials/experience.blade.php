    <!-- EXPERIENCE / EDUCATION -->
    <section id="experience" class="section experience-section">
      <div class="container">
        <div class="section-heading reveal"><p class="section-kicker">04 / PENDIDIKAN & PENGALAMAN</p><h2>Perjalanan belajar<br><span class="gradient-text">dan pengembangan diri.</span></h2></div>
        <div class="timeline">
          @foreach ($timeline as $item)
          <article class="timeline-item reveal"><span class="timeline-dot"></span><div class="timeline-date">{{ $item['date'] }}</div><div class="timeline-card"><span class="timeline-type">{{ $item['type'] }}</span><h3>{{ $item['title'] }}</h3><h4>{{ $item['subtitle'] }}</h4><p>{{ $item['description'] }}</p></div></article>
          @endforeach
        </div>
        <p class="timeline-note">Silakan tambahkan nama SMA/SMK, tahun pendidikan, organisasi, magang, atau kepanitiaan yang benar-benar pernah diikuti.</p>
      </div>
    </section>
