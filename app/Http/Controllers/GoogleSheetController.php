<?php

namespace App\Http\Controllers;

use Google\Client;
use Google\Service\Sheets;

class GoogleSheetController extends Controller
{
    public function export()
    {
        $client = new Client();
        $client->setApplicationName('Laravel Google Sheets');
        $client->setScopes([Sheets::SPREADSHEETS]);
        $client->setAuthConfig(storage_path('app/google/credentials.json'));

        $service = new Sheets($client);

        $spreadsheetId = env('GOOGLE_SHEETS_SPREADSHEET_ID');
        $sheetName = 'Sheet Ha'; // ganti sesuai nama tab kamu

        // 1. Pastikan header ada
        $headerRange = $sheetName . '!A1:D1';

        $headers = [
            ['Nama', 'Email', 'Umur', 'Created At']
        ];

        $service->spreadsheets_values->update(
            $spreadsheetId,
            $headerRange,
            new Sheets\ValueRange([
                'values' => $headers
            ]),
            ['valueInputOption' => 'RAW']
        );

        // 2. Data baru yang ingin ditambahkan
        $newRow = [
            'Budi',
            'budi@mail.com',
            25,
            now()->format('Y-m-d H:i:s')
        ];

        // 3. Append ke bawah
        $service->spreadsheets_values->append(
            $spreadsheetId,
            $sheetName,
            new Sheets\ValueRange([
                'values' => [$newRow]
            ]),
            [
                'valueInputOption' => 'RAW',
                'insertDataOption' => 'INSERT_ROWS'
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'Berhasil menambahkan data ke Google Sheet',
            'data' => $newRow
        ]);
    }

    public function createSheet()
    {
        $client = new Client();
        $client->setApplicationName('Laravel Google Sheets');
        $client->setScopes([Sheets::SPREADSHEETS]);
        $client->setAuthConfig(storage_path('app/google/credentials.json'));

        $service = new Sheets($client);

        $spreadsheetId = env('GOOGLE_SHEETS_SPREADSHEET_ID');
        $sheetName = 'Laporan_Januari';

        // Request tambah sheet
        $batchUpdateRequest = new Sheets\BatchUpdateSpreadsheetRequest([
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

        $service->spreadsheets->batchUpdate($spreadsheetId, $batchUpdateRequest);

        return 'Sheet berhasil dibuat: ' . $sheetName;
    }
}
