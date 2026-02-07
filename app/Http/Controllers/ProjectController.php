<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Interfaces\ProjectRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ProjectController extends Controller
{
    public function __construct(
        protected ProjectRepositoryInterface $projectRepository
    ) {
    }

    // Maybe we don't need index if it's just for the dropdown in Task view.
    // But let's allow creating projects.

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $this->projectRepository->create($validated);

        return redirect()->back()->with('success', 'Project created successfully.');
    }
}
