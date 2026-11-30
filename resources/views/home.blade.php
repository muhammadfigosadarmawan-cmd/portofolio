@extends('layouts.app')
@section('content')

{{-- HERO --}}
<section id="about" class="max-w-6xl mx-auto px-4 py-16 md:py-24 grid md:grid-cols-2 gap-10 items-center">
    <div>
        <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $profile->full_name }}</h1>
        <p class="text-brand dark:text-indigo-300 font-semibold mb-4">{{ $profile->headline }}</p>
        <p class="text-slate-600 dark:text-slate-300 mb-6 leading-relaxed">{{ $profile->bio }}</p>
        <div class="flex flex-wrap gap-3">
            @if($profile->cv_file)
                <a href="{{ asset('storage/'.$profile->cv_file) }}"
                   class="px-5 py-2.5 rounded-lg bg-brand text-white font-medium hover:bg-brand-dark transition">
                    📄 Download CV
                </a>
            @endif
            <a href="#contact" class="px-5 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                ✉️ Kontak Saya
            </a>
        </div>
        <div class="flex gap-4 mt-6 text-sm">
            <a href="{{ $profile->github }}" target="_blank" class="hover:text-brand">GitHub</a>
            <a href="{{ $profile->linkedin }}" target="_blank" class="hover:text-brand">LinkedIn</a>
            <a href="mailto:{{ $profile->email }}" class="hover:text-brand">Email</a>
        </div>
    </div>
    <div class="justify-self-center">
        <img src="{{ $profile->photo ? asset('storage/'.$profile->photo) : 'https://ui-avatars.com/api/?name='.urlencode($profile->full_name).'&size=400' }}"
             alt="Foto Profil"
             class="w-64 h-64 md:w-80 md:h-80 object-cover rounded-full ring-4 ring-brand/30 shadow-xl">
    </div>
</section>

{{-- SKILLS --}}
<section id="skills" class="bg-slate-50 dark:bg-slate-800/50 py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-10 text-center">Keahlian</h2>
        <div class="grid md:grid-cols-2 gap-8">
            @foreach($skills as $category => $items)
                <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm">
                    <h3 class="font-semibold text-lg mb-4 text-brand dark:text-indigo-300">{{ $category }}</h3>
                    <div class="space-y-3">
                        @foreach($items as $s)
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span>{{ $s->name }}</span><span>{{ $s->level }}%</span>
                                </div>
                                <div class="h-2 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-brand" style="width: {{ $s->level }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- PROJECTS --}}
<section id="projects" class="py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-6 text-center">Proyek</h2>
        <div class="flex justify-center gap-2 mb-10 flex-wrap">
            @foreach(['all'=>'Semua','web'=>'Web','mobile'=>'Mobile','design'=>'Design'] as $k=>$v)
                <a href="?category={{ $k }}#projects"
                   class="px-4 py-1.5 rounded-full text-sm border {{ request('category',$k==='all'?'all':'')===$k ? 'bg-brand text-white border-brand' : 'border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    {{ $v }}
                </a>
            @endforeach
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $p)
                <article class="bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition border border-slate-200 dark:border-slate-800">
                    <div class="aspect-video bg-slate-200 dark:bg-slate-800 overflow-hidden">
                        @if($p->thumbnail)
                            <img src="{{ asset('storage/'.$p->thumbnail) }}" class="w-full h-full object-cover" alt="{{ $p->title }}">
                        @else
                            <div class="w-full h-full grid place-items-center text-slate-400 text-sm">No Preview</div>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-semibold text-lg mb-2">{{ $p->title }}</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">{{ $p->description }}</p>
                        <div class="flex flex-wrap gap-1.5 mb-4">
                            @foreach($p->techArray() as $tech)
                                <span class="text-xs px-2 py-0.5 rounded bg-indigo-50 dark:bg-indigo-950 text-brand dark:text-indigo-300">#{{ $tech }}</span>
                            @endforeach
                        </div>
                        <div class="flex gap-3 text-sm">
                            @if($p->demo_url)<a href="{{ $p->demo_url }}" target="_blank" class="text-brand hover:underline">🔗 Demo</a>@endif
                            @if($p->repo_url)<a href="{{ $p->repo_url }}" target="_blank" class="hover:underline">📦 Repo</a>@endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- EXPERIENCE --}}
<section id="experience" class="bg-slate-50 dark:bg-slate-800/50 py-16">
    <div class="max-w-4xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-10 text-center">Pengalaman & Pendidikan</h2>
        <div class="relative border-l-2 border-brand/30 ml-3 space-y-8">
            @foreach($experiences as $e)
                <div class="pl-6 relative">
                    <span class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-brand ring-4 ring-white dark:ring-slate-800"></span>
                    <p class="text-sm text-brand font-medium">{{ $e->period }}</p>
                    <h3 class="font-semibold">{{ $e->title }} — <span class="text-slate-600 dark:text-slate-400">{{ $e->institution }}</span></h3>
                    <ul class="list-disc list-inside text-sm text-slate-600 dark:text-slate-400 mt-1 space-y-0.5">
                        @foreach(explode("\n", $e->description ?? '') as $line)
                            @if(trim($line))<li>{{ trim($line) }}</li>@endif
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CERTIFICATES --}}
<section id="certificates" class="py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-10 text-center">Sertifikat & Penghargaan</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($certificates as $c)
                <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                    <div class="text-brand font-semibold mb-1">🏅 {{ $c->year }}</div>
                    <h3 class="font-medium">{{ $c->name }}</h3>
                    <p class="text-sm text-slate-500 mt-1">{{ $c->issuer }}</p>
                    @if($c->credential_url)
                        <a href="{{ $c->credential_url }}" class="text-sm text-brand hover:underline mt-2 inline-block" target="_blank">Lihat Kredensial →</a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CONTACT --}}
<section id="contact" class="bg-slate-50 dark:bg-slate-800/50 py-16">
    <div class="max-w-2xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-6 text-center">Hubungi Saya</h2>

        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4 bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm">
            @csrf
            <div>
                <label class="block text-sm mb-1">Nama Lengkap</label>
                <input name="name" value="{{ old('name') }}" required
                       class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 focus:border-brand focus:ring-brand">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 focus:border-brand focus:ring-brand">
                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm mb-1">Subjek</label>
                <input name="subject" value="{{ old('subject') }}" required
                       class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 focus:border-brand focus:ring-brand">
            </div>
            <div>
                <label class="block text-sm mb-1">Pesan</label>
                <textarea name="message" rows="5" required
                          class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 focus:border-brand focus:ring-brand">{{ old('message') }}</textarea>
                @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <button class="w-full py-2.5 rounded-lg bg-brand text-white font-semibold hover:bg-brand-dark active:scale-[.99] transition">
                Kirim Pesan
            </button>
        </form>
    </div>
</section>

@endsection