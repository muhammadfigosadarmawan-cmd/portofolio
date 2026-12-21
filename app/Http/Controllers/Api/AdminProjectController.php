<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdminProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * CRUD proyek untuk admin. Seluruh rute dilindungi middleware auth:sanctum (lihat routes/api.php).
 */
class AdminProjectController extends Controller
{
    private const CATEGORIES = ['web', 'mobile', 'design'];

    /** GET /api/admin/projects */
    public function index(): JsonResponse
    {
        // with('skills') = eager loading: mencegah N+1 saat daftar skill tiap proyek dibaca.
        $projects = Project::with('skills')->orderByDesc('created_at')->orderByDesc('id')->get();

        return response()->json([
            'status' => 'success',
            'total'  => $projects->count(),
            'data'   => AdminProjectResource::collection($projects),
        ], 200);
    }

    /** POST /api/admin/projects */
    public function store(Request $request): JsonResponse
    {
        $this->normalize($request);
        $data = $request->validate($this->rules(), $this->messages());

        $project = Project::create($this->attributes($data));

        if (array_key_exists('skill_ids', $data)) {
            $project->skills()->sync($data['skill_ids']);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Proyek baru berhasil ditambahkan ke portofolio!',
            'data'    => new AdminProjectResource($project->load('skills')),
        ], 201);
    }

    /** GET /api/admin/projects/{id} */
    public function show(int|string $id): JsonResponse
    {
        $project = Project::with('skills')->find($id);

        if (! $project) {
            return $this->notFound();
        }

        return response()->json([
            'status' => 'success',
            'data'   => new AdminProjectResource($project),
        ], 200);
    }

    /** PUT|PATCH /api/admin/projects/{id} */
    public function update(Request $request, int|string $id): JsonResponse
    {
        $project = Project::find($id);

        if (! $project) {
            return $this->notFound();
        }

        $this->normalize($request);
        $data = $request->validate($this->rules($project->id), $this->messages());

        $project->update($this->attributes($data, $project));

        if (array_key_exists('skill_ids', $data)) {
            $project->skills()->sync($data['skill_ids']);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data proyek berhasil diperbarui!',
            'data'    => new AdminProjectResource($project->load('skills')),
        ], 200);
    }

    /** DELETE /api/admin/projects/{id} */
    public function destroy(int|string $id): JsonResponse
    {
        $project = Project::find($id);

        if (! $project) {
            return $this->notFound();
        }

        $title = $project->title;
        $project->skills()->detach();
        $project->delete();

        return response()->json([
            'status'  => 'success',
            'message' => "Proyek '{$title}' berhasil dihapus dari sistem.",
        ], 200);
    }

    /* ------------------------------------------------------------------ */

    /** tech_stack boleh dikirim sebagai array; disimpan sebagai teks "A, B, C". */
    private function normalize(Request $request): void
    {
        if (is_array($request->input('tech_stack'))) {
            $items = array_map(fn ($t) => trim((string) $t), $request->input('tech_stack'));
            $request->merge(['tech_stack' => implode(', ', array_filter($items))]);
        }
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'title'       => ['required', 'string', 'min:3', 'max:150'],
            'slug'        => ['nullable', 'string', 'max:170', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('projects', 'slug')->ignore($ignoreId)],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'category'    => ['required', Rule::in(self::CATEGORIES)],
            'tech_stack'  => ['required', 'string', 'max:255'],
            'thumbnail'   => ['nullable', 'string', 'max:255'],
            'demo_url'    => ['nullable', 'url', 'max:255'],
            'repo_url'    => ['nullable', 'url', 'max:255'],
            'is_featured' => ['sometimes', 'boolean'],
            'skill_ids'   => ['sometimes', 'array'],
            'skill_ids.*' => ['integer', 'exists:skills,id'],
        ];
    }

    private function messages(): array
    {
        return [
            'title.required'       => 'Judul proyek wajib diisi.',
            'title.min'            => 'Judul proyek minimal :min karakter.',
            'title.max'            => 'Judul proyek maksimal :max karakter.',
            'slug.unique'          => 'Slug sudah dipakai proyek lain.',
            'slug.regex'           => 'Slug hanya boleh huruf kecil, angka, dan tanda hubung.',
            'description.required' => 'Deskripsi proyek wajib diisi.',
            'description.min'      => 'Deskripsi proyek minimal :min karakter.',
            'category.required'    => 'Kategori proyek wajib dipilih.',
            'category.in'          => 'Kategori harus salah satu dari: web, mobile, design.',
            'tech_stack.required'  => 'Teknologi wajib diisi (pisahkan dengan koma).',
            'demo_url.url'         => 'Format tautan demo harus berupa URL valid (http/https).',
            'repo_url.url'         => 'Format tautan repository harus berupa URL valid (http/https).',
            'skill_ids.*.exists'   => 'Ada keahlian terpilih yang tidak ditemukan di database.',
        ];
    }

    /** Kolom yang boleh disimpan; slug dibuat otomatis & unik bila tidak diisi. */
    private function attributes(array $data, ?Project $existing = null): array
    {
        $attrs = Arr::only($data, ['title', 'description', 'category', 'tech_stack', 'thumbnail', 'demo_url', 'repo_url']);

        if (array_key_exists('is_featured', $data)) {
            $attrs['is_featured'] = (bool) $data['is_featured'];
        }

        $attrs['slug'] = ! empty($data['slug'])
            ? $data['slug']
            : ($existing?->slug ?: $this->uniqueSlug($data['title']));

        return $attrs;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'proyek';
        $slug = $base;
        $i = 2;

        while (Project::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'status'  => 'error',
            'message' => 'Data proyek tidak ditemukan.',
        ], 404);
    }
}
