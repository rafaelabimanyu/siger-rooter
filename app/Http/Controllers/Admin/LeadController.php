<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLeadRequest;
use App\Http\Requests\Admin\UpdateLeadRequest;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);

        $leads = $this->filteredQuery($filters)
            ->orderByDesc('received_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $metrics = [
            'new_today' => Lead::query()
                ->where('status', 'baru')
                ->where('received_at', '>=', now()->startOfDay())
                ->count(),
            'waiting_estimate' => Lead::query()->withStatus('menunggu_estimasi')->count(),
            'scheduled' => Lead::query()->withStatus('terjadwal')->count(),
        ];

        return view('admin.leads.index', [
            'leads' => $leads,
            'metrics' => $metrics,
            'filters' => $filters,
            'statuses' => config('siger.lead_statuses', []),
            'sources' => config('siger.lead_sources', []),
            'services' => config('siger.services', []),
            'cities' => config('siger.areas.cities', []),
        ]);
    }

    public function store(StoreLeadRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Lead::create([
            'received_at' => now(),
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'area' => $data['area'],
            'problem_type' => $data['problem_type'],
            'problem_notes' => $data['problem_notes'] ?? null,
            'lead_source' => $data['lead_source'],
            'source_page' => '/admin/leads',
            'status' => $data['status'],
            'estimate_note' => $data['estimate_note'] ?? null,
            'follow_up_note' => $data['follow_up_note'] ?? null,
        ]);

        return redirect()
            ->route('admin.leads.index')
            ->with('status', 'Lead manual berhasil ditambahkan.');
    }

    public function update(UpdateLeadRequest $request, Lead $lead): RedirectResponse
    {
        $lead->update($request->validated());

        return back()->with('status', 'Status lead #LD-'.str_pad((string) $lead->id, 3, '0', STR_PAD_LEFT).' diperbarui.');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return back()->with('status', 'Data lead berhasil dihapus.');
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->extractFilters($request);
        $leads = $this->filteredQuery($filters)
            ->orderByDesc('received_at')
            ->orderByDesc('id')
            ->get();

        $filename = 'siger-rooter-leads-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($leads): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'ID',
                'Waktu Masuk',
                'Nama Pelanggan',
                'Nomor WA',
                'Area',
                'Kendala',
                'Catatan',
                'Sumber',
                'Status',
                'Catatan Estimasi',
                'Catatan Follow Up',
            ]);

            foreach ($leads as $lead) {
                fputcsv($handle, [
                    '#LD-'.str_pad((string) $lead->id, 3, '0', STR_PAD_LEFT),
                    $lead->received_at?->format('Y-m-d H:i') ?? '',
                    $this->escapeCsvCell($lead->customer_name),
                    $this->escapeCsvCell($lead->customer_phone),
                    $this->escapeCsvCell($lead->area),
                    $this->escapeCsvCell($lead->problem_type),
                    $this->escapeCsvCell((string) ($lead->problem_notes ?? '')),
                    $this->escapeCsvCell((string) config("siger.lead_sources.{$lead->lead_source}", $lead->lead_source)),
                    $this->escapeCsvCell((string) config("siger.lead_statuses.{$lead->status}", $lead->status)),
                    $this->escapeCsvCell((string) ($lead->estimate_note ?? '')),
                    $this->escapeCsvCell((string) ($lead->follow_up_note ?? '')),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{q: string, status: string, source: string, area: string}
     */
    private function extractFilters(Request $request): array
    {
        $status = (string) $request->query('status', '');
        if (! array_key_exists($status, config('siger.lead_statuses', []))) {
            $status = '';
        }

        $source = (string) $request->query('source', '');
        if (! array_key_exists($source, config('siger.lead_sources', []))) {
            $source = '';
        }

        return [
            'q' => trim((string) $request->query('q', '')),
            'status' => $status,
            'source' => $source,
            'area' => trim((string) $request->query('area', '')),
        ];
    }

    /**
     * @param  array{q: string, status: string, source: string, area: string}  $filters
     * @return Builder<Lead>
     */
    private function filteredQuery(array $filters): Builder
    {
        return Lead::query()
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $escaped = addcslashes($filters['q'], '%_\\');
                $query->where(function (Builder $nested) use ($escaped): void {
                    $nested->where('customer_name', 'like', '%'.$escaped.'%')
                        ->orWhere('customer_phone', 'like', '%'.$escaped.'%')
                        ->orWhere('area', 'like', '%'.$escaped.'%')
                        ->orWhere('problem_type', 'like', '%'.$escaped.'%');
                });
            })
            ->when($filters['status'] !== '', fn (Builder $query) => $query->where('status', $filters['status']))
            ->when($filters['source'] !== '', fn (Builder $query) => $query->where('lead_source', $filters['source']))
            ->when($filters['area'] !== '', function (Builder $query) use ($filters): void {
                $escapedArea = addcslashes($filters['area'], '%_\\');
                $query->where('area', 'like', '%'.$escapedArea.'%');
            });
    }

    private function escapeCsvCell(string $value): string
    {
        $trimmed = ltrim($value, " \t\r\n");

        if ($trimmed !== '' && in_array($trimmed[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
