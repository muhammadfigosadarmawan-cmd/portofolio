    <!-- SKILLS -->
    <section id="skills" class="section skills-section">
      <div class="container">
        <div class="section-heading reveal"><p class="section-kicker">02 / KEAHLIAN</p><h2>Teknologi yang saya<br><span class="gradient-text">gunakan dan pelajari.</span></h2><p class="heading-description">Kategori skill di bawah ini dapat diperbarui seiring bertambahnya pengalaman.</p></div>
        <div class="skill-grid">
          @foreach ($skills as $skill)
          <article class="skill-card reveal"><div class="skill-card-head"><span class="skill-icon">{{ $skill['icon'] }}</span><span class="skill-index">{{ sprintf('%02d', $loop->iteration) }}</span></div><h3>{{ $skill['title'] }}</h3><p>{{ $skill['description'] }}</p><div class="skill-tags">@foreach ($skill['tags'] as $tag)<span{!! $tag['highlight'] ? ' class="highlight-tag"' : '' !!}>{{ $tag['label'] }}</span>@endforeach</div><div class="skill-level"><span style="width:{{ $skill['level'] }}%"></span></div><small class="skill-caption">{{ $skill['caption'] }}</small></article>
          @endforeach
        </div>
        <p class="skills-note">Catatan: indikator merupakan gambaran belajar pribadi, bukan hasil sertifikasi atau penilaian resmi.</p>
      </div>
    </section>
