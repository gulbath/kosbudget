<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\IncomeRepository;
use App\Models\Income;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Exception;
use Illuminate\Support\Facades\DB;

class IncomeService
{
        public function __construct(
        protected IncomeRepository $incomeRepository,
        protected WalletService $walletService,
        protected NotificationService $notificationService
    ) {}

    public function getPaginated(int $userId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->incomeRepository->getPaginated($userId, $filters, $perPage);
    }

    public function getIncome(int $id, int $userId): Income
    {
        $income = $this->incomeRepository->findByIdAndUser($id, $userId);
        if (!$income) {
            throw new Exception("Data pemasukan tidak ditemukan.");
        }
        return $income;
    }

    public function create(int $userId, array $data, ?UploadedFile $attachment = null): Income
    {
        $data['user_id'] = $userId;
        
        DB::beginTransaction();
        try {
            if ($attachment) {
                $data['attachment'] = $this->storeAttachment($attachment);
            }

            $income = $this->incomeRepository->create($data);
            
            // Tambah saldo wallet
            
            
            \App\Events\IncomeCreated::dispatch($userId, $income, null, $income->toArray());
            DB::commit();
            return $income;
        } catch (Exception $e) {
            DB::rollBack();
            if (isset($data['attachment'])) {
                $this->removeAttachment($data['attachment']);
            }
            throw $e;
        }
    }

    public function update(int $id, int $userId, array $data, ?UploadedFile $attachment = null): Income
    {
        $income = $this->getIncome($id, $userId);
        
        DB::beginTransaction();
        try {
            $oldData = $income->toArray();
            
            if ($attachment) {
                if ($income->attachment) {
                    $this->removeAttachment($income->attachment);
                }
                $data['attachment'] = $this->storeAttachment($attachment);
            }
            
            $this->incomeRepository->update($income, $data);
            $income->refresh();
            
            \App\Events\IncomeUpdated::dispatch($userId, $income, $oldData, $income->toArray());
            DB::commit();
            return $income;
        } catch (Exception $e) {
            DB::rollBack();
            if (isset($data['attachment']) && $data['attachment'] !== $income->attachment) {
                $this->removeAttachment($data['attachment']);
            }
            throw $e;
        }
    }

    public function delete(int $id, int $userId): bool
    {
        $income = $this->getIncome($id, $userId);
        
        DB::beginTransaction();
        try {
            if ($income->attachment) {
                $this->removeAttachment($income->attachment);
            }
            
            $oldData = $income->toArray();
            $result = $this->incomeRepository->delete($income);
            
            \App\Events\IncomeDeleted::dispatch($userId, $income, $oldData, null);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function removeAttachmentOnly(int $id, int $userId): bool
    {
        $income = $this->getIncome($id, $userId);
        if ($income->attachment) {
            $this->removeAttachment($income->attachment);
            $this->incomeRepository->update($income, ['attachment' => null]);
            return true;
        }
        return false;
    }

    protected function storeAttachment(UploadedFile $file): string
    {
        return $file->store('incomes', 'public');
    }

    protected function removeAttachment(string $path): void
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}



