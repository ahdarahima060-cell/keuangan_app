<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Row;

class ReportController extends Controller
{
    public function profitLoss()
    {
        $transactions = Transaction::with('chartOfAccount.category')->get();
        $months = $transactions->map(fn($trx) => Carbon::parse($trx->tanggal)->format('Y-m'))->unique()->sort()->values();
        $reportData = $this->calculateReportData($transactions, $months);

        return view('reports.profit-loss', compact('months', 'reportData'));
    }

    public function export()
    {
        $transactions = Transaction::with('chartOfAccount.category')->get();
        $months = $transactions->map(fn($trx) => Carbon::parse($trx->tanggal)->format('Y-m'))->unique()->sort()->values();
        $reportData = $this->calculateReportData($transactions, $months);

        $writer = new Writer();
        $writer->openToBrowser('laporan-profit-loss.xlsx');

        $header = ['Category'];
        foreach ($months as $month) { $header[] = $month; }
        $writer->addRow(Row::fromValues($header));

        $writer->addRow(Row::fromValues(['INCOME']));
        $salaryRow = ['Salary']; $otherRow = ['Other Income']; $totalIncomeRow = ['Total Income'];
        foreach ($months as $month) {
            $salaryRow[] = $reportData[$month]['categories']['Salary'] ?? 0;
            $otherRow[] = $reportData[$month]['categories']['Other Income'] ?? 0;
            $totalIncomeRow[] = $reportData[$month]['total_income'];
        }
        $writer->addRow(Row::fromValues($salaryRow));
        $writer->addRow(Row::fromValues($otherRow));
        $writer->addRow(Row::fromValues($totalIncomeRow));

        $writer->addRow(Row::fromValues(['EXPENSE']));
        $familyRow = ['Family Expense']; $transportRow = ['Transport Expense']; $mealRow = ['Meal Expense']; $totalExpenseRow = ['Total Expense'];
        foreach ($months as $month) {
            $familyRow[] = $reportData[$month]['categories']['Family Expense'] ?? 0;
            $transportRow[] = $reportData[$month]['categories']['Transport Expense'] ?? 0;
            $mealRow[] = $reportData[$month]['categories']['Meal Expense'] ?? 0;
            $totalExpenseRow[] = $reportData[$month]['total_expense'];
        }
        $writer->addRow(Row::fromValues($familyRow));
        $writer->addRow(Row::fromValues($transportRow));
        $writer->addRow(Row::fromValues($mealRow));
        $writer->addRow(Row::fromValues($totalExpenseRow));

        $netIncomeRow = ['Net Income'];
        foreach ($months as $month) { $netIncomeRow[] = $reportData[$month]['net_income']; }
        $writer->addRow(Row::fromValues($netIncomeRow));

        $writer->close();
        exit; 
    }

    private function calculateReportData($transactions, $months)
    {
        $reportData = [];
        foreach ($months as $month) {
            $monthlyTrx = $transactions->filter(fn($trx) => Carbon::parse($trx->tanggal)->format('Y-m') === $month);

            $categoryData = [];
            $totalIncome = $monthlyTrx->filter(fn($trx) => in_array($trx->chartOfAccount->category->nama, ['Salary', 'Other Income']))->sum('credit');
            $totalExpense = $monthlyTrx->filter(fn($trx) => in_array($trx->chartOfAccount->category->nama, ['Family Expense', 'Transport Expense', 'Meal Expense']))->sum('debit');

            foreach (Category::all() as $category) {
                $catTotal = $monthlyTrx->filter(fn($trx) => $trx->chartOfAccount->category_id === $category->id);
                if (in_array($category->nama, ['Salary', 'Other Income'])) {
                    $categoryData[$category->nama] = $catTotal->sum('credit');
                } else {
                    $categoryData[$category->nama] = $catTotal->sum('debit');
                }
            }

            $reportData[$month] = [
                'categories' => $categoryData,
                'total_income' => $totalIncome,
                'total_expense' => $totalExpense,
                'net_income' => $totalIncome - $totalExpense
            ];
        }
        return $reportData;
    }
}