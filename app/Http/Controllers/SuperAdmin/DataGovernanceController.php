<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\SuperAdminService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataGovernanceController extends Controller
{
    public function __construct(
        protected SuperAdminService $superAdmin
    ) {
    }

    public function index(): View
    {
        return view('superadmin.data.index', [
            'summary' => $this->superAdmin->dataQualitySummary(),
            'title' => 'Data Governance',
            'breadcrumbs' => ['Super Admin', 'Data Governance'],
        ]);
    }

    public function export(Request $request, string $dataset): StreamedResponse
    {
        $rows = $this->superAdmin->exportDataset($dataset);
        $headers = $this->extractHeaders($rows);
        $filename = "schoolhub-{$dataset}-".now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($headers, $rows): void {
            $stream = fopen('php://output', 'wb');

            fputcsv($stream, $headers);

            foreach ($rows as $row) {
                fputcsv($stream, collect($headers)->map(fn (string $header) => $row[$header] ?? null)->all());
            }

            fclose($stream);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    protected function extractHeaders(Collection $rows): array
    {
        $first = $rows->first();

        if (! is_array($first)) {
            return ['data'];
        }

        return array_keys($first);
    }
}
