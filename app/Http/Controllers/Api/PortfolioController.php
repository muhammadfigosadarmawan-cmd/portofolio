<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Http\Resources\CertificateResource;
use App\Http\Resources\ExperienceResource;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\SkillResource;
use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * PortfolioController
 *
 * Menyajikan semua data portofolio publik melalui endpoint RESTful GET.
 * Semua method mengembalikan JsonResponse dengan "amplop" yang konsisten:
 *   { "status": "success|error", "message": "...", "data": ... }
 *
 * Bentuk tiap data diatur di app/Http/Resources (API Resource), sehingga
 * field sensitif seperti created_at / updated_at tidak ikut terkirim.
 */
class PortfolioController extends Controller
{
    /**
     * GET /api/portfolio/profile
     * Mengembalikan data profil utama pemilik portofolio.
     */
    public function profile(): JsonResponse
    {
        $profile = Profile::first();

        if (! $profile) {
            return $this->notFound('Data profil belum dikonfigurasi.');
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data profil berhasil diambil.',
            'data'    => new ProfileResource($profile),
        ]);
    }

    /**
     * GET /api/portfolio/skills
     * Mengembalikan semua skill, diurutkan per kategori lalu nama.
     */
    public function skills(): JsonResponse
    {
        $skills = Skill::orderBy('category')->orderBy('name')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data skill berhasil diambil.',
            'total'   => $skills->count(),
            'data'    => SkillResource::collection($skills),
        ]);
    }

    /**
     * GET /api/portfolio/projects
     * Mengembalikan daftar proyek beserta skill-nya (Eager Loading).
     *
     * Query string opsional:
     *   ?featured=true     hanya proyek unggulan
     *   ?category=web      web | mobile | design
     *   ?search=laravel    cari di judul / deskripsi / tech stack
     *   ?skill_id=3        hanya proyek yang memakai skill tertentu
     *   ?sort=latest|oldest|title
     *   ?page=1&per_page=6 paginasi (maksimal 20 per halaman)
     */
    public function projects(Request $request): JsonResponse
    {
        // with('skills') = Eager Loading: 2 query SQL berapa pun jumlah proyeknya,
        // bukan 1 + N query (N+1 Query Problem).
        $query = Project::with('skills');

        if ($request->has('featured')) {
            $query->where('is_featured', filter_var($request->query('featured'), FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->query('category'));
        }

        if ($request->filled('search')) {
            $keyword = $request->query('search');
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'LIKE', "%{$keyword}%")
                  ->orWhere('description', 'LIKE', "%{$keyword}%")
                  ->orWhere('tech_stack', 'LIKE', "%{$keyword}%");
            });
        }

        if ($request->filled('skill_id')) {
            $skillId = (int) $request->query('skill_id');
            $query->whereHas('skills', fn ($q) => $q->where('skills.id', $skillId));
        }

        match ($request->query('sort', 'latest')) {
            'oldest' => $query->orderBy('created_at', 'asc')->orderBy('id', 'asc'),
            'title'  => $query->orderBy('title', 'asc'),
            default  => $query->orderBy('created_at', 'desc')->orderBy('id', 'desc'),
        };

        $perPage  = max(1, min((int) $request->query('per_page', 6), 20));
        $projects = $query->paginate($perPage);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data proyek berhasil diambil.',
            'meta'    => [
                'current_page' => $projects->currentPage(),
                'last_page'    => $projects->lastPage(),
                'per_page'     => $projects->perPage(),
                'total'        => $projects->total(),
            ],
            'data'    => ProjectResource::collection($projects->getCollection()),
        ]);
    }

    /**
     * GET /api/portfolio/projects/{slug}
     * Mengembalikan detail satu proyek berdasarkan slug uniknya.
     */
    public function projectDetail(string $slug): JsonResponse
    {
        try {
            // firstOrFail() melempar ModelNotFoundException bila slug tidak ada;
            // kita tangkap agar respons tetap berupa JSON 404 (bukan halaman HTML / 500).
            $project = Project::with('skills')->where('slug', $slug)->firstOrFail();
        } catch (ModelNotFoundException $e) {
            return $this->notFound('Proyek dengan slug tersebut tidak ditemukan.');
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail proyek berhasil diambil.',
            'data'    => new ProjectResource($project),
        ]);
    }

    /**
     * GET /api/portfolio/experiences
     * Mengembalikan riwayat pendidikan & pengalaman, urut sesuai kolom `order`.
     */
    public function experiences(): JsonResponse
    {
        $experiences = Experience::orderBy('order')->orderBy('id')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data pengalaman berhasil diambil.',
            'total'   => $experiences->count(),
            'data'    => ExperienceResource::collection($experiences),
        ]);
    }

    /**
     * GET /api/portfolio/certificates
     * Mengembalikan semua sertifikat, terbaru di atas.
     */
    public function certificates(): JsonResponse
    {
        $certificates = Certificate::orderBy('year', 'desc')->orderBy('id')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data sertifikat berhasil diambil.',
            'total'   => $certificates->count(),
            'data'    => CertificateResource::collection($certificates),
        ]);
    }

    /**
     * POST /api/portfolio/messages
     * Menerima dan memvalidasi pengiriman pesan kontak baru.
     *
     * @param StoreMessageRequest $request Injeksi Form Request yang otomatis tervalidasi
     */
    public function storeMessage(StoreMessageRequest $request): JsonResponse
    {
        // 1. Ambil data yang SUDAH LOLOS validasi (hanya 4 field resmi; field asing dibuang):
        $validatedData = $request->validated();

        // 2. Sanitasi ekstra: buang tag HTML berbahaya untuk mencegah serangan Stored XSS:
        $cleanData = [
            'sender_name'  => strip_tags($validatedData['sender_name']),
            'sender_email' => filter_var($validatedData['sender_email'], FILTER_SANITIZE_EMAIL),
            'subject'      => strip_tags($validatedData['subject']),
            'body'         => strip_tags($validatedData['body']),
        ];

        // 3. Simpan ke database. Kolom 'is_read' otomatis false (default migrasi).
        $message = Message::create($cleanData);

        // 4. Respons sukses dengan HTTP Status 201 Created:
        return response()->json([
            'status'  => 'success',
            'message' => 'Pesan Anda berhasil dikirim! Terima kasih telah menghubungi saya.',
            'data'    => [
                'id'           => $message->id,
                'sender_name'  => $message->sender_name,
                'sender_email' => $message->sender_email,
                'subject'      => $message->subject,
                'body'         => $message->body,
                'created_at'   => $message->created_at->locale('id')->isoFormat('D MMMM Y, HH:mm'),
            ],
        ], 201);
    }

    /**
     * Respons 404 dengan amplop JSON yang sama seperti respons sukses.
     */
    private function notFound(string $message): JsonResponse
    {
        return response()->json([
            'status'  => 'error',
            'message' => $message,
            'data'    => null,
        ], 404);
    }
}
