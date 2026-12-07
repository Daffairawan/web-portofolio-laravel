<?php

namespace App\Http\Controllers\Api;

use App\Models\Skill;
use App\Http\Requests\SkillRequest;
use Illuminate\Http\Request;

class SkillController extends BaseApiController
{
    /**
     * GET /api/skills
     * Mengembalikan daftar keahlian/teknologi (bisa difilter via ?category=Frontend)
     */
    public function index(Request $request)
    {
        $query = Skill::query();

        if ($request->has('category') && !empty($request->category)) {
            $query->where('category', $request->category);
        }

        $skills = $query->orderBy('name', 'asc')->get();

        return $this->sendResponse($skills, 'Daftar keahlian berhasil diambil.', 200, [
            'total' => $skills->count(),
        ]);
    }

    /**
     * POST /api/skills (Terproteksi Sanctum)
     * Menambahkan keahlian baru ke database.
     */
    public function store(SkillRequest $request)
    {
        $skill = Skill::create($request->validated());

        return $this->sendResponse($skill, 'Keahlian baru berhasil ditambahkan.', 201);
    }

    /**
     * PUT/PATCH /api/skills/{id} (Terproteksi Sanctum)
     * Memperbarui data keahlian.
     */
    public function update(SkillRequest $request, $id)
    {
        $skill = Skill::find($id);

        if (!$skill) {
            return $this->sendError('Data keahlian tidak ditemukan.', 404);
        }

        $skill->update($request->validated());

        return $this->sendResponse($skill, 'Data keahlian berhasil diperbarui.');
    }

    /**
     * DELETE /api/skills/{id} (Terproteksi Sanctum)
     * Menghapus keahlian dari database.
     */
    public function destroy($id)
    {
        $skill = Skill::find($id);

        if (!$skill) {
            return $this->sendError('Data keahlian tidak ditemukan.', 404);
        }

        $skill->projects()->detach();
        $skill->delete();

        return $this->sendResponse(null, 'Keahlian berhasil dihapus.');
    }
}

