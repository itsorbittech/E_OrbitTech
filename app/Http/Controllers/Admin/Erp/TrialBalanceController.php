<?php

namespace App\Http\Controllers\Admin\Erp;

use App\Http\Controllers\Admin\BaseController;
use App\Models\Account;
use App\Models\JournalLine;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TrialBalanceController extends BaseController
{
    public function index(Request $request)
    {
        $companyId = $request->get('company_id') ?? auth()->user()->company_id ?? Company::first()->_id;
        $asOfDate = $request->get('as_of_date') ?? now()->toDateString();
        $includeZeroBalances = $request->boolean('include_zero_balances', false);

        $accounts = Account::where('company_id', $companyId)
            ->where('is_active', true)
            ->where('is_control', false)
            ->orderBy('code')
            ->get(['_id', 'code', 'name', 'type', 'opening_balance']);

        $trialBalance = [];
        $totalDebits = 0;
        $totalCredits = 0;

        foreach ($accounts as $account) {
            $debits = JournalLine::where('account_id', $account->_id)
                ->whereHas('journalEntry', function ($q) use ($asOfDate) {
                    $q->where('status', 'posted')
                        ->whereDate('entry_date', '<=', $asOfDate);
                })
                ->where('side', 'debit')
                ->sum('amount');

            $credits = JournalLine::where('account_id', $account->_id)
                ->whereHas('journalEntry', function ($q) use ($asOfDate) {
                    $q->where('status', 'posted')
                        ->whereDate('entry_date', '<=', $asOfDate);
                })
                ->where('side', 'credit')
                ->sum('amount');

            $openingBalance = $account->opening_balance ?? 0;
            $balance = $openingBalance + $debits - $credits;

            if (!$includeZeroBalances && abs($balance) < 0.01) {
                continue;
            }

            $debitBalance = max(0, $balance);
            $creditBalance = max(0, -$balance);

            $totalDebits += $debitBalance;
            $totalCredits += $creditBalance;

            $trialBalance[] = [
                'account' => $account,
                'opening_balance' => $openingBalance,
                'debits' => $debits,
                'credits' => $credits,
                'balance' => $balance,
                'debit_balance' => $debitBalance,
                'credit_balance' => $creditBalance,
            ];
        }

        $companies = Company::where('is_active', true)->get(['_id', 'name']);

        return view('admin.erp.accounting.trial-balance.index', compact(
            'trialBalance',
            'totalDebits',
            'totalCredits',
            'companyId',
            'asOfDate',
            'includeZeroBalances',
            'companies'
        ));
    }

    public function print(Request $request)
    {
        $companyId = $request->get('company_id') ?? auth()->user()->company_id ?? Company::first()->_id;
        $asOfDate = $request->get('as_of_date') ?? now()->toDateString();
        $includeZeroBalances = $request->boolean('include_zero_balances', false);

        $accounts = Account::where('company_id', $companyId)
            ->where('is_active', true)
            ->where('is_control', false)
            ->orderBy('code')
            ->get(['_id', 'code', 'name', 'type', 'opening_balance']);

        $trialBalance = [];
        $totalDebits = 0;
        $totalCredits = 0;

        foreach ($accounts as $account) {
            $debits = JournalLine::where('account_id', $account->_id)
                ->whereHas('journalEntry', function ($q) use ($asOfDate) {
                    $q->where('status', 'posted')
                        ->whereDate('entry_date', '<=', $asOfDate);
                })
                ->where('side', 'debit')
                ->sum('amount');

            $credits = JournalLine::where('account_id', $account->_id)
                ->whereHas('journalEntry', function ($q) use ($asOfDate) {
                    $q->where('status', 'posted')
                        ->whereDate('entry_date', '<=', $asOfDate);
                })
                ->where('side', 'credit')
                ->sum('amount');

            $openingBalance = $account->opening_balance ?? 0;
            $balance = $openingBalance + $debits - $credits;

            if (!$includeZeroBalances && abs($balance) < 0.01) {
                continue;
            }

            $debitBalance = max(0, $balance);
            $creditBalance = max(0, -$balance);

            $totalDebits += $debitBalance;
            $totalCredits += $creditBalance;

            $trialBalance[] = [
                'account' => $account,
                'opening_balance' => $openingBalance,
                'debits' => $debits,
                'credits' => $credits,
                'balance' => $balance,
                'debit_balance' => $debitBalance,
                'credit_balance' => $creditBalance,
            ];
        }

        $company = Company::findOrFail($companyId);

        return view('admin.erp.accounting.trial-balance.print', compact(
            'trialBalance',
            'totalDebits',
            'totalCredits',
            'company',
            'asOfDate',
            'includeZeroBalances'
        ));
    }

    public function byType(Request $request)
    {
        $companyId = $request->get('company_id') ?? auth()->user()->company_id ?? Company::first()->_id;
        $asOfDate = $request->get('as_of_date') ?? now()->toDateString();

        $types = ['asset', 'liability', 'equity', 'revenue', 'expense'];
        $results = [];

        foreach ($types as $type) {
            $accounts = Account::where('company_id', $companyId)
                ->where('is_active', true)
                ->where('is_control', false)
                ->where('type', $type)
                ->orderBy('code')
                ->get(['_id', 'code', 'name', 'type', 'opening_balance']);

            $typeTotalDebits = 0;
            $typeTotalCredits = 0;
            $typeAccounts = [];

            foreach ($accounts as $account) {
                $debits = JournalLine::where('account_id', $account->_id)
                    ->whereHas('journalEntry', function ($q) use ($asOfDate) {
                        $q->where('status', 'posted')
                            ->whereDate('entry_date', '<=', $asOfDate);
                    })
                    ->where('side', 'debit')
                    ->sum('amount');

                $credits = JournalLine::where('account_id', $account->_id)
                    ->whereHas('journalEntry', function ($q) use ($asOfDate) {
                        $q->where('status', 'posted')
                            ->whereDate('entry_date', '<=', $asOfDate);
                    })
                    ->where('side', 'credit')
                    ->sum('amount');

                $openingBalance = $account->opening_balance ?? 0;
                $balance = $openingBalance + $debits - $credits;

                if (abs($balance) < 0.01) {
                    continue;
                }

                $debitBalance = max(0, $balance);
                $creditBalance = max(0, -$balance);

                $typeTotalDebits += $debitBalance;
                $typeTotalCredits += $creditBalance;

                $typeAccounts[] = [
                    'account' => $account,
                    'opening_balance' => $openingBalance,
                    'debits' => $debits,
                    'credits' => $credits,
                    'balance' => $balance,
                    'debit_balance' => $debitBalance,
                    'credit_balance' => $creditBalance,
                ];
            }

            if (!empty($typeAccounts)) {
                $results[$type] = [
                    'accounts' => $typeAccounts,
                    'total_debits' => $typeTotalDebits,
                    'total_credits' => $typeTotalCredits,
                ];
            }
        }

        $companies = Company::where('is_active', true)->get(['_id', 'name']);

        return view('admin.erp.accounting.trial-balance.by-type', compact('results', 'companyId', 'asOfDate', 'companies'));
    }
}