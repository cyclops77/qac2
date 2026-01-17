<?php

namespace App\Services;

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\BatchUpdateSpreadsheetRequest;
use Google\Service\Sheets\ValueRange;

class GoogleSheetService
{
    protected Sheets $service;
    protected string $spreadsheetId;

    public function __construct()
    {
        $client = new Client();
        $client->setApplicationName('Laravel Google Sheets');
        $client->setScopes([Sheets::SPREADSHEETS]);
        $client->setAuthConfig(storage_path('app/google/credentials.json'));

        $this->service = new Sheets($client);
        $this->spreadsheetId = env('GOOGLE_SHEETS_SPREADSHEET_ID');
    }

    /** =============================
     *  GET ALL SHEET NAMES
     *  ============================= */
    public function getSheetNames(): array
    {
        $spreadsheet = $this->service->spreadsheets->get($this->spreadsheetId);

        return collect($spreadsheet->getSheets())
            ->pluck('properties.title')
            ->toArray();
    }

    /** =============================
     *  CREATE SHEET IF NOT EXISTS
     *  ============================= */
    public function createSheet(string $sheetName): void
    {
        if (in_array($sheetName, $this->getSheetNames())) {
            return;
        }

        $request = new BatchUpdateSpreadsheetRequest([
            'requests' => [
                [
                    'addSheet' => [
                        'properties' => [
                            'title' => $sheetName
                        ]
                    ]
                ]
            ]
        ]);

        $this->service->spreadsheets->batchUpdate($this->spreadsheetId, $request);
    }

    /** =============================
     *  SET HEADER (A1, B1, C1 ...)
     *  ============================= */
    public function setHeader(string $sheetName, array $headers): void
    {
        $this->service->spreadsheets_values->update(
            $this->spreadsheetId,
            $sheetName . '!A1',
            new ValueRange([
                'values' => [$headers]
            ]),
            [
                'valueInputOption' => 'RAW'
            ]
        );
    }

    /** =============================
     *  APPEND SINGLE ROW
     *  ============================= */
    public function appendRow(string $sheetName, array $row): void
    {
        $this->service->spreadsheets_values->append(
            $this->spreadsheetId,
            $sheetName,
            new ValueRange([
                'values' => [$row]
            ]),
            [
                'valueInputOption' => 'RAW',
                'insertDataOption' => 'INSERT_ROWS'
            ]
        );
    }

    /** =============================
     *  APPEND MULTIPLE ROWS
     *  ============================= */
    public function appendRows(string $sheetName, array $rows): void
    {
        $this->service->spreadsheets_values->append(
            $this->spreadsheetId,
            $sheetName,
            new ValueRange([
                'values' => $rows
            ]),
            [
                'valueInputOption' => 'RAW',
                'insertDataOption' => 'INSERT_ROWS'
            ]
        );
    }
}
