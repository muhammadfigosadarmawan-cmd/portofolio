<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SkillResource;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD keahlian untuk admin. Seluruh rute dilindungi middleware auth:sanctum.
 */
class AdminSkillController extends Controller
{
    private const CATEGORIES = ['Frontend', 'Backend', 'Database', 'Tools'];

    /** GET /api/admin/skills */
    public function index(): JsonResponse
    {
        $skills = Skill::orderBy('category')->orderBy('name')->get();

        return response()->json([
            'status' => 'success',
            'total'  => $skills->count(),
            'data'   => SkillResource::collection($skills),
        ], 200);
    }

    /** POST /api/admin/skills */
    public function store(Request $request): JsonResponse
    {
        $data  = $request->validate($this->rules(), $this->messages());
        $skill = Skill::create($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Keahlian baru berhasil ditambahkan!',
            'data'    => new SkillResource($skill),
        ], 201);
    }

    /** GET /api/admin/skills/{id} */
    public function show(int|string $id): JsonResponse
    {
        $skill = Skill::find($id);

        if (! $skill) {
            return $this->notFound();
        }

        return response()->json(['status' => 'success', 'data' => new SkillResource($skill)], 200);
    }

    /** PUT|PATCH /api/admin/skills/{id} */
    public function update(Request $request, int|string $id): JsonResponse
    {
        $skill = Skill::find($id);

        if (! $skill) {
            return $this->notFound();
        }

        $skill->update($request->validate($this->rules($skill->id), $this->messages()));

        return response()->json([
            'status'  => 'success',
            'message' => 'Data keahlian berhasil diperbarui!',
            'data'    => new SkillResource($skill),
        ], 200);
    }

    /** DELETE /api/admin/skills/{id} */
    public function destroy(int|string $id): JsonResponse
    {
        $skill = Skill::find($id);

        if (! $skill) {
            return $this->notFound();
        }

        $name = $skill->name;
        $skill->projects()->detach();
        $skill->delete();

        return response()->json([
            'status'  => 'success',
            'message' => "Keahlian '{$name}' berhasil dihapus dari sistem.",
        ], 200);
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'name'     => ['required', 'string', 'min:1', 'max:80', Rule::unique('skills', 'name')->ignore($ignoreId)],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'icon'     => ['nullable', 'string', 'max:100'],
            'level'    => ['required', 'integer', 'between:0,100'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required'     => 'Nama keahlian wajib diisi.',
            'name.unique'       => 'Keahlian dengan nama tersebut sudah ada.',
            'name.max'          => 'Nama keahlian maksimal :max karakter.',
            'category.required' => 'Kategori keahlian wajib dipilih.',
            'category.in'       => 'Kategori harus salah satu dari: Frontend, Backend, Database, Tools.',
            'level.required'    => 'Level keahlian wajib diisi (0-100).',
            'level.integer'     => 'Level keahlian harus berupa angka bulat.',
            'level.between'     => 'Level keahlian harus antara :min sampai :max.',
        ];
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'status'  => 'error',
            'message' => 'Data keahlian tidak ditemukan.',
        ], 404);
    }
}
