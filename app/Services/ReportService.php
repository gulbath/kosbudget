<?php

namespace App\Services;

use App\Models\Income;
use App\Models\Expense;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportService
{
    public function getReportData(int $userId, string $startDate, string $endDate): array
    {
        $incomes = Income::with('category')->where('user_id', $userId)
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->orderBy('transaction_date', 'asc')
            ->get();
            
        $expenses = Expense::with('category')->where('user_id', $userId)
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->orderBy('transaction_date', 'asc')
            ->get();
            
        $totalIncome = $incomes->sum('amount');
        $totalExpense = $expenses->sum('amount');

        return compact('incomes', 'expenses', 'totalIncome', 'totalExpense', 'startDate', 'endDate');
    }

    public function generateCsv(int $userId, string $startDate, string $endDate): string
    {
        $data = $this->getReportData($userId, $startDate, $endDate);
        
        $csvData = [];
        $csvData[] = ['Tipe', 'Tanggal', 'Kategori', 'Keterangan', 'Nominal'];
        
        foreach ($data['incomes'] as $income) {
            $csvData[] = ['Pemasukan', $income->transaction_date, $income->category->name, $income->note, $income->amount];
        }
        
        foreach ($data['expenses'] as $expense) {
            $csvData[] = ['Pengeluaran', $expense->transaction_date, $expense->category->name, $expense->note, $expense->amount];
        }

        $output = fopen('php://temp', 'r+');
        foreach ($csvData as $row) {
            fputcsv($output, $row);
        }
        rewind($output);
        $csvString = stream_get_contents($output);
        fclose($output);
        
        return $csvString;
    }

    public function generatePdf(int $userId, string $startDate, string $endDate)
    {
        $data = $this->getReportData($userId, $startDate, $endDate);
        return Pdf::loadView('reports.pdf', $data)->output();
    }
}
