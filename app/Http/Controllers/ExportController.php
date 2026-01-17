<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use Google\Client;
use Google\Service\Drive;

class ExportController extends Controller
{
    public function index(Request $request)
    {
        $data = Module::with(['features.featureActions.testCases.testType'])->get();
        
        if ($request->test == 'data'){
            return $data;
        }
        $spreadsheet = new Spreadsheet();

        // ===== Sheet 1 =====
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Test Scenario');
        $startRowNumber = 3;
        
        $sheet1->setCellValue("B$startRowNumber", 'No');
        $sheet1->setCellValue("C$startRowNumber", 'Modul');
        $sheet1->setCellValue("D$startRowNumber", 'Fitur');
        $sheet1->setCellValue("E$startRowNumber", 'Deskripsi Fitur');
        $sheet1->setCellValue("F$startRowNumber", 'Kode');
        $sheet1->setCellValue("G$startRowNumber", 'Sub Fitur');
        $sheet1->setCellValue("H$startRowNumber", 'Judul Per Kebutuhan');
        
        foreach (['B','C','D','E','F','G','H'] as $key => $abc) {
            $sheet1->getStyle($abc.$startRowNumber)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);
        }

        $sheet1->getRowDimension($startRowNumber)->setRowHeight(35);
        $sheet1->getStyle("$startRowNumber")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);
        foreach (['B','C','D','E','F','G','H'] as $key => $abc) {
            $sheet1->getStyle("$abc$startRowNumber")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '000000'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => '9fc4e7',
                    ],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);

        }
        
        

        
        $sheet1->getColumnDimension('B')->setWidth(7.5);
        $sheet1->getColumnDimension('C')->setWidth(20);
        $sheet1->getColumnDimension('D')->setWidth(15);
        $sheet1->getColumnDimension('E')->setWidth(20);
        $sheet1->getColumnDimension('F')->setWidth(15);
        $sheet1->getColumnDimension('G')->setWidth(25);
        $sheet1->getColumnDimension('H')->setWidth(40);
        $sheet1->getStyle('C')->getAlignment()->setWrapText(true);
        $sheet1->getStyle('D')->getAlignment()->setWrapText(true);
        $sheet1->getStyle('E')->getAlignment()->setWrapText(true);
        $sheet1->getStyle('G')->getAlignment()->setWrapText(true);
        $sheet1->getStyle('H')->getAlignment()->setWrapText(true);
        
        foreach ($data as $key => $module) {
            $modulNumStartAt = $startRowNumber+1;
            foreach ($module->features as $keyFeature => $feature) {
                $featureNumStartAt = $startRowNumber+1;
                foreach ($feature->featureActions as $keyFeatureAction => $featureAction) {
                    $startRowNumber++;
                    $sheet1->setCellValue("B$startRowNumber", $module->id);
                    $sheet1->setCellValue("C$startRowNumber", $module->name);
                    $sheet1->setCellValue("D$startRowNumber", $feature->name);
                    $sheet1->setCellValue("E$startRowNumber", $this->htmlToRichText($feature->desc));
                    $featureActionCode = strtoupper(substr(hash('sha256', $featureAction->id), 0, 10));
                    $sheet1->setCellValue("F$startRowNumber", $featureActionCode);
                    $featureAction->codeAt = "F$startRowNumber";
                    $sheet1->setCellValue("G$startRowNumber", $this->htmlToRichText($featureAction->desc));                    
                    $sheet1->setCellValue("H$startRowNumber", $this->htmlToRichText($featureAction->desc));                    
                    // return $featureAction;
                    foreach (['E','F','G','H'] as $key => $abc) {
                        $sheet1->getStyle("$abc$startRowNumber")
                            ->getAlignment()
                            ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                            ->setVertical(Alignment::VERTICAL_TOP);
                    }     
                    foreach (['A','B','C','D','E','F'] as $key => $abc) {
                        $sheet1->getStyle("$abc$startRowNumber")
                            ->getAlignment()
                            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                            ->setVertical(Alignment::VERTICAL_CENTER);
                    }
                    foreach (['B','C','D','E','F','G','H'] as $key => $abc) {
                        $sheet1->getStyle($abc.$startRowNumber)
                            ->getBorders()
                            ->getAllBorders()
                            ->setBorderStyle(Border::BORDER_THIN);
                    }
         
                }
                $featureNumEndAt = $startRowNumber;
                if ($featureNumStartAt < $featureNumEndAt) {
                    $sheet1->mergeCells("D{$featureNumStartAt}:D{$featureNumEndAt}");
                    $sheet1->mergeCells("E{$featureNumStartAt}:E{$featureNumEndAt}");
                }
            }
            $moduleNumEndAt = $startRowNumber;
            if ($modulNumStartAt < $moduleNumEndAt) {
                $sheet1->mergeCells("B{$modulNumStartAt}:B{$moduleNumEndAt}");
                $sheet1->mergeCells("C{$modulNumStartAt}:C{$moduleNumEndAt}");
            }
        }


        // ===== Sheet 2 =====
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Test Case');
        $startRowNumber = 3;
        $sheet2->setCellValue("B$startRowNumber", 'Test Case ID');
        $sheet2->setCellValue("C$startRowNumber", 'Scenario ID');
        $sheet2->setCellValue("D$startRowNumber", 'Module');
        $sheet2->setCellValue("E$startRowNumber", 'Feature');
        $sheet2->setCellValue("F$startRowNumber", 'Feature Action');
        $sheet2->setCellValue("G$startRowNumber", 'Test Type');
        $sheet2->setCellValue("H$startRowNumber", 'Precondition');
        $sheet2->setCellValue("I$startRowNumber", 'Test Steps');
        $sheet2->setCellValue("J$startRowNumber", 'Test Data');
        $sheet2->setCellValue("K$startRowNumber", 'Expected Result');
        $sheet2->setCellValue("L$startRowNumber", 'Actual Result');
        $sheet2->setCellValue("M$startRowNumber", 'Status');
        $sheet2->setCellValue("N$startRowNumber", 'Bug Attachments');
        $sheet2->getRowDimension($startRowNumber)->setRowHeight(35);
        foreach (["B","C","D","E","F","G","H","I","J","K","L","M","N"] as $key => $abc) {
            $sheet2->getStyle($abc.$startRowNumber)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);
        }

        $sheet2->getColumnDimension('B')->setWidth(12.5);
        $sheet2->getColumnDimension('C')->setWidth(12.5);
        $sheet2->getColumnDimension('D')->setWidth(30);
        $sheet2->getColumnDimension('E')->setWidth(30);
        $sheet2->getColumnDimension('F')->setWidth(15);
        $sheet2->getColumnDimension('G')->setWidth(40);
        $sheet2->getColumnDimension('H')->setWidth(40);
        $sheet2->getColumnDimension('I')->setWidth(30);
        $sheet2->getColumnDimension('J')->setWidth(40);
        $sheet2->getColumnDimension('J')->setWidth(40);
        $sheet2->getColumnDimension('K')->setWidth(40);
        $sheet2->getColumnDimension('L')->setWidth(40);
        $sheet2->getColumnDimension('M')->setWidth(40);
        $sheet2->getColumnDimension('N')->setWidth(35);


        // foreach (["E","F","G","H","I","J","K","M","N"] as $key => $abc) {
        // }
        
        foreach (["B","C","D","E","F","G","H","I","J","K","L","M","N"] as $key => $abc) {
            $sheet2->getStyle("$abc")->getAlignment()->setWrapText(true);        
            $sheet2->getStyle("$abc$startRowNumber")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '000000'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => '9fc4e7',
                    ],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);
        }


        foreach ($data as $key => $module) {
            $modulNumStartAt = $startRowNumber+1;
            foreach ($module->features as $keyFeature => $feature) {
                $featureNumStartAt = $startRowNumber+1;
                foreach ($feature->featureActions as $keyFeatureAction => $featureAction) {
                    foreach ($featureAction->testCases as $keyTestCase => $testCase) {
                        $startTestCaseNum = $startRowNumber+1;
                        foreach ($testCase->testType as $keyTestType => $testType){
                            $startRowNumber++;
                            $sheet2->setCellValue("B$startRowNumber", strtoupper(substr(hash('sha256', $featureAction->id), 0, 10)));
                            $sheet2->setCellValue("C$startRowNumber", "='Test Scenario'!{$featureAction->codeAt}");
                            $sheet2->setCellValue("D$startRowNumber", $module->name);
                            $sheet2->setCellValue("E$startRowNumber", $feature->name);
                            $sheet2->setCellValue("F$startRowNumber", $featureAction->name);
                            $sheet2->setCellValue("G$startRowNumber", $testType->name);
                            $sheet2->setCellValue("H$startRowNumber", $this->htmlToRichText($testCase->precondition));
                            $sheet2->setCellValue("I$startRowNumber", $this->htmlToRichText($testCase->steps));
                            $sheet2->setCellValue("J$startRowNumber", $this->htmlToRichText($testCase->test_data));
                            $sheet2->setCellValue("K$startRowNumber", $this->htmlToRichText($testCase->expected_result));
                            $sheet2->setCellValue("L$startRowNumber", $this->htmlToRichText($testCase->actual_result));
                            $sheet2->setCellValue("M$startRowNumber", strtoupper($testCase->status));
                            $sheet2->setCellValue("N$startRowNumber", $testCase->bug_attachment);
                            $sheet2->getRowDimension($startRowNumber)->setRowHeight(20);
                            
                            $testTypeNumEndAt = $startRowNumber;
                            if ($startTestCaseNum < $testTypeNumEndAt) {
                                foreach (["B","C","D","E","F","H","I","J","K","L","M","N"] as $abc){
                                    $sheet2->mergeCells("$abc$startTestCaseNum:$abc$testTypeNumEndAt");
                                }
                            }
                            foreach (['B','C','D','E','F','G','H','I','J','K','L','M',"N"] as $key => $abc) {
                                $sheet2->getStyle($abc.$startRowNumber)
                                    ->getBorders()
                                    ->getAllBorders()
                                    ->setBorderStyle(Border::BORDER_THIN);
                                if(!in_array($abc,['B','C','D','E','F','L'])){
                                    $sheet2->getStyle("$abc$startRowNumber")
                                        ->getAlignment()
                                        ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                                        ->setVertical(Alignment::VERTICAL_TOP);
                                }else{
                                    $sheet2->getStyle("$abc$startRowNumber")
                                        ->getAlignment()
                                        ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                                        ->setVertical(Alignment::VERTICAL_TOP);
                                }
                            }
                        }
                    }
                }
            }
        }
        $lastCol = $sheet2->getHighestColumn();
        $sheet2->setAutoFilter("B3:{$lastCol}{$startRowNumber}");
        $sheet2->freezePane('B4');





        // ===== Sheet 3 =====
        $sheet3 = $spreadsheet->createSheet();
        $sheet3->setTitle('Title Definition');
        $startRowNumber = 3;
        $sheet3->setCellValue("B$startRowNumber", 'No');
        $sheet3->setCellValue("C$startRowNumber", 'Modul');
        $sheet3->setCellValue("D$startRowNumber", 'Judul Kebutuhan');
        $sheet3->setCellValue("E$startRowNumber", 'Fitur');
        $sheet3->setCellValue("F$startRowNumber", 'Kode');
        $sheet3->setCellValue("G$startRowNumber", 'Sub Fitur');
        $sheet3->setCellValue("H$startRowNumber", 'Judul Kebutuhan Sub Fitur');

        $sheet3->getRowDimension($startRowNumber)->setRowHeight(35);
        foreach (["B","C","D","E","F","G","H"] as $key => $abc) {
            $sheet3->getStyle($abc.$startRowNumber)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);
        }

        $sheet3->getColumnDimension('B')->setWidth(7.5);
        $sheet3->getColumnDimension('C')->setWidth(12.5);
        $sheet3->getColumnDimension('D')->setWidth(30);
        $sheet3->getColumnDimension('E')->setWidth(30);
        $sheet3->getColumnDimension('F')->setWidth(15);
        $sheet3->getColumnDimension('G')->setWidth(40);
        $sheet3->getColumnDimension('H')->setWidth(40);


        foreach (["C","D","E","G","H"] as $key => $abc) {
            $sheet3->getStyle("$abc")->getAlignment()->setWrapText(true);        
        }

        foreach (["B","C","D","E","F","G","H"] as $key => $abc) {
            $sheet3->getStyle("$abc$startRowNumber")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '000000'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => '9fc4e7',
                    ],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);
        }


        foreach ($data as $key => $module) {
            $modulNumStartAt = $startRowNumber+1;
            foreach ($module->features as $keyFeature => $feature) {
                $featureNumStartAt = $startRowNumber+1;
                foreach ($feature->featureActions as $keyFeatureAction => $featureAction) {
                    $startRowNumber++;
                    $sheet3->setCellValue("B$startRowNumber", $module->id);
                    $sheet3->setCellValue("C$startRowNumber", $module->name);
                    $sheet3->setCellValue("D$startRowNumber", $this->htmlToRichText($module->desc));
                    $sheet3->setCellValue("E$startRowNumber", $feature->name);
                    $featureActionCode = strtoupper(substr(hash('sha256', $featureAction->id), 0, 10));
                    $sheet3->setCellValue("F$startRowNumber", $featureActionCode);
                    $sheet3->setCellValue("G$startRowNumber", 'Data ' . $feature->name . ' - ' . $featureAction->name);                    
                    $sheet3->setCellValue("H$startRowNumber", $this->htmlToRichText($featureAction->desc));                    
                    // return $featureAction;
                    foreach (['E','F','G','H'] as $key => $abc) {
                        $sheet3->getStyle("$abc$startRowNumber")
                            ->getAlignment()
                            ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                            ->setVertical(Alignment::VERTICAL_TOP);
                    }     
                    foreach (['A','B','C','D','E','F'] as $key => $abc) {
                        $sheet3->getStyle("$abc$startRowNumber")
                            ->getAlignment()
                            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                            ->setVertical(Alignment::VERTICAL_CENTER);
                    }
                    foreach (['B','C','D','E','F','G','H'] as $key => $abc) {
                        $sheet3->getStyle($abc.$startRowNumber)
                            ->getBorders()
                            ->getAllBorders()
                            ->setBorderStyle(Border::BORDER_THIN);
                    }
         
                }
                $featureNumEndAt = $startRowNumber;
                if ($featureNumStartAt < $featureNumEndAt) {
                    $sheet3->mergeCells("E{$featureNumStartAt}:E{$featureNumEndAt}");
                }
            }
            $moduleNumEndAt = $startRowNumber;
            if ($modulNumStartAt < $moduleNumEndAt) {
                $sheet3->mergeCells("B{$modulNumStartAt}:B{$moduleNumEndAt}");
                $sheet3->mergeCells("C{$modulNumStartAt}:C{$moduleNumEndAt}");
                $sheet3->mergeCells("D{$modulNumStartAt}:D{$moduleNumEndAt}");
            }
        }



        // ===== Sheet 4 =====
        $sheet4 = $spreadsheet->createSheet();
        $sheet4->setTitle('Manual Book');
        $startRowNumber = 3;
        $sheet4->setCellValue("B$startRowNumber", 'Kode Modul');
        $sheet4->setCellValue("C$startRowNumber", 'Modul');
        $sheet4->setCellValue("D$startRowNumber", 'Deskripsi Kebutuhan');
        $sheet4->setCellValue("E$startRowNumber", 'Kode Fitur');
        $sheet4->setCellValue("F$startRowNumber", 'Fitur');
        $sheet4->setCellValue("G$startRowNumber", 'Keterangan Fitur');
        $sheet4->setCellValue("H$startRowNumber", 'Sub Fitur');
        $sheet4->setCellValue("I$startRowNumber", 'Keterangan Sub Fitur');
        $sheet4->setCellValue("J$startRowNumber", 'Cara Penggunaan');
        $sheet4->getRowDimension($startRowNumber)->setRowHeight(35);        
        $sheet4->getColumnDimension('B')->setWidth(12.5);
        $sheet4->getColumnDimension('C')->setWidth(12.5);
        $sheet4->getColumnDimension('D')->setWidth(30);
        $sheet4->getColumnDimension('E')->setWidth(30);
        $sheet4->getColumnDimension('F')->setWidth(15);
        $sheet4->getColumnDimension('G')->setWidth(40);
        $sheet4->getColumnDimension('H')->setWidth(30);
        $sheet4->getColumnDimension('I')->setWidth(30);
        $sheet4->getColumnDimension('J')->setWidth(50);


        foreach (["C","D","E","F","G","H","I","J"] as $key => $abc) {
            $sheet4->getStyle("$abc")->getAlignment()->setWrapText(true);        
            $sheet4->getStyle($abc.$startRowNumber)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);
        }

        foreach (["B","C","D","E","F","G","H","I","J"] as $key => $abc) {
            $sheet4->getStyle("$abc$startRowNumber")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '000000'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => '9fc4e7',
                    ],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);
        }
        
        foreach ($data as $key => $module) {
            $modulNumStartAt = $startRowNumber+1;
            foreach ($module->features as $keyFeature => $feature) {
                $featureNumStartAt = $startRowNumber+1;
                foreach ($feature->featureActions as $keyFeatureAction => $featureAction) {
                    $startRowNumber++;
                    $moduleCode = strtoupper(substr(hash('sha256', 'MDL-'.$module->id), 0, 10));
                    $sheet4->setCellValue("B$startRowNumber", $moduleCode);
                    $sheet4->setCellValue("C$startRowNumber", $module->name);
                    $sheet4->setCellValue("D$startRowNumber", $this->htmlToRichText($module->desc));
                    $featureActionCode = strtoupper(substr(hash('sha256', $featureAction->id), 0, 10));
                    $sheet4->setCellValue("E$startRowNumber", 'FEAT-'.$featureActionCode);
                    $sheet4->setCellValue("F$startRowNumber", $feature->name);
                    $sheet4->setCellValue("G$startRowNumber", $this->htmlToRichText($feature->desc));
                    $sheet4->setCellValue("H$startRowNumber", 'Data ' . $feature->name . ' - ' . $featureAction->name);                    
                    $sheet4->setCellValue("I$startRowNumber", $this->htmlToRichText($featureAction->desc));                    
                    $sheet4->setCellValue("J$startRowNumber", $this->htmlToRichText($featureAction->manual_book));                    
                    // return $featureAction;
                    foreach (['E','F','G','H','I','J'] as $key => $abc) {
                        $sheet4->getStyle("$abc$startRowNumber")
                            ->getAlignment()
                            ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                            ->setVertical(Alignment::VERTICAL_TOP);
                    }     
                    foreach (['A','B','C','D','E','F'] as $key => $abc) {
                        $sheet4->getStyle("$abc$startRowNumber")
                            ->getAlignment()
                            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                            ->setVertical(Alignment::VERTICAL_CENTER);
                    }
                    foreach (['B','C','D','E','F','G','H','I','J'] as $key => $abc) {
                        $sheet4->getStyle($abc.$startRowNumber)
                            ->getBorders()
                            ->getAllBorders()
                            ->setBorderStyle(Border::BORDER_THIN);
                    }
         
                }
                $featureNumEndAt = $startRowNumber;
                if ($featureNumStartAt < $featureNumEndAt) {
                    $sheet4->mergeCells("E{$featureNumStartAt}:E{$featureNumEndAt}");
                }
            }
            $moduleNumEndAt = $startRowNumber;
            if ($modulNumStartAt < $moduleNumEndAt) {
                $sheet4->mergeCells("B{$modulNumStartAt}:B{$moduleNumEndAt}");
                $sheet4->mergeCells("C{$modulNumStartAt}:C{$moduleNumEndAt}");
                $sheet4->mergeCells("D{$modulNumStartAt}:D{$moduleNumEndAt}");
            }
        }








        
        $writer = new Xlsx($spreadsheet);
        $fileName = 'contoh-dua-sheet.xlsx';

        $path = storage_path("app/public/$fileName");
        $writer->save($path);

        if($request->download_local){
            return response()->download($path);
        }


        // GDRIVE ?????? ////
        $client = new Client();
        $client->setAuthConfig(storage_path('app/google/credentials.json'));
        $client->setScopes([Drive::DRIVE]);

        $drive = new Drive($client);

        $spreadsheetId = env('GOOGLE_SHEETS_SPREADSHEET_ID');

        $content = file_get_contents($path);

        // UPDATE file existing (replace)
        $drive->files->update(
            $spreadsheetId,
            new Drive\DriveFile(),
            [
                'data' => $content,
                'mimeType' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'uploadType' => 'multipart',
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'Google Spreadsheet berhasil ditimpa dengan ss.xlsx'
        ]);


        // 

        // return $data;
    }

    private function htmlToRichText($html)
    {
        $html = str_replace(['<p>', '</p>'], '', $html);
        $html = html_entity_decode($html);

        $richText = new RichText();

        // support <b>, <strong>, <i>, <em>, <br>
        $html = str_replace(
            ['<strong>', '</strong>', '<b>', '</b>', '<em>', '</em>', '<i>', '</i>', '<br>', '<br/>', '<br />'],
            ['[[B]]', '[[/B]]', '[[B]]', '[[/B]]', '[[I]]', '[[/I]]', '[[I]]', '[[/I]]', "\n", "\n", "\n"],
            $html
        );

        $tokens = preg_split('/(\[\[\/?B\]\]|\[\[\/?I\]\])/', $html, -1, PREG_SPLIT_DELIM_CAPTURE);

        $bold = false;
        $italic = false;

        foreach ($tokens as $token) {
            if ($token === '[[B]]') { $bold = true; continue; }
            if ($token === '[[/B]]') { $bold = false; continue; }
            if ($token === '[[I]]') { $italic = true; continue; }
            if ($token === '[[/I]]') { $italic = false; continue; }

            $run = $richText->createTextRun($token);
            $run->getFont()->setBold($bold);
            $run->getFont()->setItalic($italic);
        }

        return $richText;
    }
    private function walkNodes($nodes, RichText $richText, $style = [])
    {
        foreach ($nodes as $node) {

            if ($node->nodeType === XML_TEXT_NODE) {
                $run = $richText->createTextRun($node->nodeValue);

                if (!empty($style['bold'])) {
                    $run->getFont()->setBold(true);
                }

                if (!empty($style['italic'])) {
                    $run->getFont()->setItalic(true);
                }
            }

            if ($node->nodeType === XML_ELEMENT_NODE) {
                $newStyle = $style;

                if (in_array($node->nodeName, ['b', 'strong'])) {
                    $newStyle['bold'] = true;
                }

                if (in_array($node->nodeName, ['i', 'em'])) {
                    $newStyle['italic'] = true;
                }

                if ($node->nodeName === 'br') {
                    $richText->createTextRun("\n");
                }

                $this->walkNodes($node->childNodes, $richText, $newStyle);
            }
        }
    }

}
