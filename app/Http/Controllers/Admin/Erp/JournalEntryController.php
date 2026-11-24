<?php

namespace App\Http\Controllers\Admin\Erp;

use App\Http\Controllers\Admin\BaseController;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\Account;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JournalEntryController extends BaseController
{
    public function index(Request $request)
    {
        $query = JournalEntry::with(['company', 'createdBy', 'approvedBy'])
            ->orderByDesc('entry_date')
            ->orderByDesc('created_at');

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('entry_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('entry_date', '<=', $request->date_to);
        }

        $journalEntries = $query->paginate(25)->withQueryString();
        $companies = Company::where('is_active', true)->get(['_id', 'name']);
        $statuses = ['draft', 'posted', 'reversed'];
        $types = ['manual', 'purchase', 'sales', 'payment', 'receipt', 'adjustment', 'closing', 'opening'];

        return view('admin.erp.accounting.journal-entries.index', compact('journalEntries', 'companies', 'statuses', 'types'));
    }

    public function create()
    {
        $companies = Company::where('is_active', true)->get(['_id', 'name']);
        $accounts = Account::where('is_active', true)
            ->where('is_control', false)
            ->whereHas('company', function ($q) {
                $q->where('is_active', true);
            })
            ->orderBy('code')
            ->get(['_id', 'code', 'name', 'type', 'currency']);
        $types = ['manual', 'purchase', 'sales', 'payment', 'receipt', 'adjustment', 'closing', 'opening'];

        return view('admin.erp.accounting.journal-entries.create', compact('companies', 'accounts', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'entry_number' => 'required|string|max:50|unique:journal_entries,entry_number',
            'entry_date' => 'required|date',
            'type' => 'required|in:manual,purchase,sales,payment,receipt,adjustment,closing,opening',
            'status' => 'required|in:draft,posted,reversed',
            'description' => 'nullable|string',
            'reference_type' => 'nullable|string|max:50',
            'reference_id' => 'nullable|string|max:100',
            'lines' => 'required|array|min:2',
            'lines.*.account_id' => 'required|exists:accounts,_id',
            'lines.*.side' => 'required|in:debit,credit',
            'lines.*.amount' => 'required|numeric|min:0.01',
            'lines.*.description' => 'nullable|string|max:255',
        ]);

        // Validate that debits equal credits
        $totalDebits = collect($validated['lines'])->where('side', 'debit')->sum('amount');
        $totalCredits = collect($validated['lines'])->where('side', 'credit')->sum('amount');

        if (abs($totalDebits - $totalCredits) > 0.01) {
            return back()->withInput()->with('error', 'Total debits must equal total credits.');
        }

        DB::beginTransaction();
        try {
            $linesData = $validated['lines'];
            unset($validated['lines']);

            $validated['total_amount'] = $totalDebits;
            $validated['created_by'] = auth()->id();

            $journalEntry = JournalEntry::create($validated);

            foreach ($linesData as $index => $line) {
                JournalLine::create([
                    'journal_entry_id' => $journalEntry->_id,
                    'account_id' => $line['account_id'],
                    'sequence' => $index + 1,
                    'side' => $line['side'],
                    'amount' => $line['amount'],
                    'currency' => $journalEntry->company->currency ?? 'PKR',
                    'exchange_rate' => 1,
                    'description' => $line['description'] ?? $journalEntry->description,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.erp.accounting.journal-entries.show', $journalEntry)
                ->with('success', 'Journal Entry created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create Journal Entry: ' . $e->getMessage());
        }
    }

    public function show(JournalEntry $journalEntry)
    {
        $journalEntry->load(['company', 'createdBy', 'approvedBy', 'lines.account']);

        return view('admin.erp.accounting.journal-entries.show', compact('journalEntry'));
    }

    public function edit(JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'draft') {
            return back()->with('error', 'Only draft journal entries can be edited.');
        }

        $companies = Company::where('is_active', true)->get(['_id', 'name']);
        $accounts = Account::where('is_active', true)
            ->where('is_control', false)
            ->whereHas('company', function ($q) {
                $q->where('is_active', true);
            })
            ->orderBy('code')
            ->get(['_id', 'code', 'name', 'type', 'currency']);
        $types = ['manual', 'purchase', 'sales', 'payment', 'receipt', 'adjustment', 'closing', 'opening'];

        $journalEntry->load('lines.account');

        return view('admin.erp.accounting.journal-entries.edit', compact('journalEntry', 'companies', 'accounts', 'types'));
    }

    public function update(Request $request, JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'draft') {
            return back()->with('error', 'Only draft journal entries can be updated.');
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,_id',
            'entry_number' => 'required|string|max:50|unique:journal_entries,entry_number,' . $journalEntry->_id . ',_id',
            'entry_date' => 'required|date',
            'type' => 'required|in:manual,purchase,sales,payment,receipt,adjustment,closing,opening',
            'status' => 'required|in:draft,posted,reversed',
            'description' => 'nullable|string',
            'reference_type' => 'nullable|string|max:50',
            'reference_id' => 'nullable|string|max:100',
            'lines' => 'required|array|min:2',
            'lines.*.account_id' => 'required|exists:accounts,_id',
            'lines.*.side' => 'required|in:debit,credit',
            'lines.*.amount' => 'required|numeric|min:0.01',
            'lines.*.description' => 'nullable|string|max:255',
        ]);

        // Validate that debits equal credits
        $totalDebits = collect($validated['lines'])->where('side', 'debit')->sum('amount');
        $totalCredits = collect($validated['lines'])->where('side', 'credit')->sum('amount');

        if (abs($totalDebits - $totalCredits) > 0.01) {
            return back()->withInput()->with('error', 'Total debits must equal total credits.');
        }

        DB::beginTransaction();
        try {
            $linesData = $validated['lines'];
            unset($validated['lines']);

            $validated['total_amount'] = $totalDebits;

            $journalEntry->update($validated);

            $journalEntry->lines()->delete();

            foreach ($linesData as $index => $line) {
                JournalLine::create([
                    'journal_entry_id' => $journalEntry->_id,
                    'account_id' => $line['account_id'],
                    'sequence' => $index + 1,
                    'side' => $line['side'],
                    'amount' => $line['amount'],
                    'currency' => $journalEntry->company->currency ?? 'PKR',
                    'exchange_rate' => 1,
                    'description' => $line['description'] ?? $journalEntry->description,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.erp.accounting.journal-entries.show', $journalEntry)
                ->with('success', 'Journal Entry updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update Journal Entry: ' . $e->getMessage());
        }
    }

    public function destroy(JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'draft') {
            return back()->with('error', 'Only draft journal entries can be deleted.');
        }

        $journalEntry->lines()->delete();
        $journalEntry->delete();

        return redirect()->route('admin.erp.accounting.journal-entries.index')
            ->with('success', 'Journal Entry deleted successfully.');
    }

    public function post(Request $request, JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'draft') {
            return back()->with('error', 'Only draft journal entries can be posted.');
        }

        $journalEntry->update([
            'status' => 'posted',
            'posted_by' => auth()->id(),
            'posted_at' => now(),
        ]);

        return back()->with('success', 'Journal Entry posted successfully.');
    }

    public function reverse(Request $request, JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'posted') {
            return back()->with('error', 'Only posted journal entries can be reversed.');
        }

        $reversalDate = $request->get('reversal_date', now()->toDateString());

        DB::beginTransaction();
        try {
            // Create reversal entry
            $reversal = JournalEntry::create([
                'company_id' => $journalEntry->company_id,
                'entry_number' => $journalEntry->entry_number . '-REV',
                'entry_date' => $reversalDate,
                'type' => 'adjustment',
                'status' => 'posted',
                'description' => 'Reversal of ' . $journalEntry->entry_number . ': ' . $journalEntry->description,
                'reference_type' => 'journal_entry',
                'reference_id' => $journalEntry->_id,
                'total_amount' => $journalEntry->total_amount,
                'created_by' => auth()->id(),
                'posted_by' => auth()->id(),
                'posted_at' => now(),
            ]);

            // Reverse each line
            foreach ($journalEntry->lines as $line) {
                JournalLine::create([
                    'journal_entry_id' => $reversal->_id,
                    'account_id' => $line->account_id,
                    'sequence' => $line->sequence,
                    'side' => $line->side === 'debit' ? 'credit' : 'debit',
                    'amount' => $line->amount,
                    'currency' => $line->currency,
                    'exchange_rate' => $line->exchange_rate,
                    'description' => $line->description,
                ]);
            }

            $journalEntry->update([
                'status' => 'reversed',
                'reversed_by' => auth()->id(),
                'reversed_at' => now(),
            ]);

            DB::commit();

            return back()->with('success', 'Journal Entry reversed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to reverse Journal Entry: ' . $e->getMessage());
        }
    }
}