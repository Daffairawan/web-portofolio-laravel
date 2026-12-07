<?php

namespace App\Http\Controllers\Api;

use App\Models\Project;
use App\Http\Requests\ProjectRequest;
use Illuminate\Http\Request;

class ProjectController extends BaseApiController
{
    /**
     * GET /api/projects
     * Mengembalikan daftar proyek portofolio beserta relasi many-to-many ke skills
     */
    public function index(Request $request)
    {
        $query = Project::with(['skills' => function ($q) {
            $q->select('skills.id', 'skills.name', 'skills.category', 'skills.level', 'skills.icon');
        }]);

        if ($request->has('featured')) {
            $isFeatured = filter_var($request->featured, FILTER_VALIDATE_BOOLEAN);
            $query->where('is_featured', $isFeatured);
        }

        $projects = $query->latest()->get();

        return $this->sendResponse($projects, 'Daftar proyek portofolio berhasil diambil.', 200, [
            'total' => $projects->count(),
        ]);
    }

    /**
     * GET /api/projects/{idOrSlug}
     * Mengembalikan detail 1 proyek berdasarkan ID atau slug unik
     */
    public function show($idOrSlug)
    {
        $project = Project::with(['skills' => function ($q) {
            $q->select('skills.id', 'skills.name', 'skills.category', 'skills.level', 'skills.icon');
        }])
        ->where('id', $idOrSlug)
        ->orWhere('slug', $idOrSlug)
        ->first();

        if (!$project) {
            return $this->sendError('Proyek portofolio tidak ditemukan.', 404);
        }

        return $this->sendResponse($project, 'Detail proyek portofolio berhasil diambil.');
    }

    /**
     * POST /api/projects (Terproteksi Sanctum)
     * Menambahkan proyek baru sekaligus menyinkronkan relasi skill_ids (pivot).
     */
    public function store(ProjectRequest $request)
    {
        $validated = $request->validated();
        $skillIds = $validated['skill_ids'] ?? [];
        unset($validated['skill_ids']);

        $project = Project::create($validated);

        if (!empty($skillIds)) {
            $project->skills()->sync($skillIds);
        }

        $project->load('skills:id,name,category,level,icon');

        return $this->sendResponse($project, 'Proyek baru berhasil ditambahkan.', 201);
    }

    /**
     * PUT/PATCH /api/projects/{id} (Terproteksi Sanctum)
     * Memperbarui data proyek dan menyinkronkan relasi skills.
     */
    public function update(ProjectRequest $request, $id)
    {
        $project = Project::find($id);

        if (!$project) {
            return $this->sendError('Proyek portofolio tidak ditemukan.', 404);
        }

        $validated = $request->validated();
        $skillIds = $validated['skill_ids'] ?? [];
        unset($validated['skill_ids']);

        $project->update($validated);
        $project->skills()->sync($skillIds);

        $project->load('skills:id,name,category,level,icon');

        return $this->sendResponse($project, 'Data proyek berhasil diperbarui.');
    }

    /**
     * DELETE /api/projects/{id} (Terproteksi Sanctum)
     * Menghapus proyek secara permanen dari database.
     */
    public function destroy($id)
    {
        $project = Project::find($id);

        if (!$project) {
            return $this->sendError('Proyek portofolio tidak ditemukan.', 404);
        }

        $project->skills()->detach();
        $project->delete();

        return $this->sendResponse(null, 'Proyek berhasil dihapus.');
    }
}

