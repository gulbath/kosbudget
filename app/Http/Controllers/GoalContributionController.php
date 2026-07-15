<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreGoalContributionRequest;
use App\Services\GoalContributionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Exception;

class GoalContributionController extends Controller
{
    public function __construct(
        protected GoalContributionService $contributionService
    ) {}

    public function store(StoreGoalContributionRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $this->contributionService->create(Auth::id(), $data);
            
            return redirect()->back()->with('success', 'Kontribusi berhasil ditambahkan!');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->contributionService->delete($id, Auth::id());
            
            return redirect()->back()->with('success', 'Kontribusi berhasil dihapus, uang telah dikembalikan ke dompet.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
