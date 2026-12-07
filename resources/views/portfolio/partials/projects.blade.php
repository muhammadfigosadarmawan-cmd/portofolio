    <!-- PROJECTS -->
    <section id="projects" class="section projects-section">
      <div class="container">
        <div class="section-heading reveal"><p class="section-kicker">03 / PROYEK PILIHAN</p><h2>Proyek yang sedang<br><span class="gradient-text">membentuk pengalaman saya.</span></h2><p class="heading-description">Gunakan filter untuk melihat kategori proyek. Tautan demo dan repository bisa diganti setelah tersedia.</p></div>
        <div class="project-filters reveal" role="group" aria-label="Filter proyek">
          <button class="filter-btn active" data-filter="all">Semua</button><button class="filter-btn" data-filter="web">Web</button><button class="filter-btn" data-filter="mobile">Mobile</button><button class="filter-btn" data-filter="design">Design</button>
        </div>
        <div class="project-grid">
          @foreach ($projects as $project)
          <article class="project-card reveal" data-category="{{ $project['category'] }}">
            <div class="project-art project-art-{{ $project['art'] }}" role="img" aria-label="{{ $project['art_label'] }}">@switch($project['art'])
@case('one')<div class="mock-window"><div class="mock-dots"><i></i><i></i><i></i></div><div class="mock-content"><div class="mock-sidebar"></div><div class="mock-lines"><i></i><i></i><i></i><div class="mock-boxes"><b></b><b></b><b></b></div></div></div></div>@break
@case('two')<div class="lamp-scene"><div class="lamp-glow"></div><div class="lamp-shade"></div><div class="lamp-stem"></div><div class="lamp-base"></div></div>@break
@case('three')<div class="web-art"><div class="web-art-header"></div><div class="web-art-title"></div><div class="web-art-line"></div><div class="web-art-button"></div></div>@break
@endswitch<span class="art-label">{{ $project['badge'] }}</span></div>
            <div class="project-body"><div class="project-meta"><span>{{ $project['meta'] }}</span><span>{{ sprintf('%02d', $loop->iteration) }}</span></div><h3>{{ $project['title'] }}</h3><p>{{ $project['description'] }}</p><div class="project-tags">@foreach ($project['tags'] as $tag)<span>{{ $tag }}</span>@endforeach</div><div class="project-actions"><a href="{{ $project['demo_url'] }}" class="project-link">{{ $project['demo_label'] }} <span>↗</span></a><a href="{{ $profile['github'] }}" target="_blank" rel="noreferrer" class="project-link">Repository <span>↗</span></a></div></div>
          </article>
          @endforeach
        </div>
        <p class="project-disclaimer">Penting: kartu ini menggunakan ilustrasi dan tautan contoh. Ganti dengan screenshot, demo, dan repository asli milikmu sebelum dikumpulkan.</p>
      </div>
    </section>
