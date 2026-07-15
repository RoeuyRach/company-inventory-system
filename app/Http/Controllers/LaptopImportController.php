<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use App\Models\Center;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class LaptopImportController extends Controller
{
    public function index()
    {
        return view('import.laptops');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('file');
        $filePath = $file->getRealPath();

        // Detect delimiter
        $fileHeader = file_get_contents($filePath, false, null, 0, 1000);
        $delimiter = (strpos($fileHeader, ';') !== false) ? ';' : ',';

        $handle = fopen($filePath, 'r');

        // Read header row (if exists)
        $headers = fgetcsv($handle, 0, $delimiter);

        // Default indices fallback layouts
        $remarkIndex = 10;
        $rlcIndex    = null;
        $centerIndex = null; // 💡 Track the center/location column

        if ($headers) {
            foreach ($headers as $index => $header) {
                $clean = strtolower(trim($header));

                // Detect Remark column
                if (in_array($clean, ['note', 'remark', 'remarks'])) {
                    $remarkIndex = $index;
                }

                // Detect RLC column
                if (in_array($clean, ['rlc', 'teacher'])) {
                    $rlcIndex = $index;
                }

                // 💡 Automatically detect Center / Location column name variations
                if (in_array($clean, ['center', 'center_code', 'location', 'site'])) {
                    $centerIndex = $index;
                }
            }
        }

        $importedCount = 0;

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {

            // Skip row if the unique tag number field is completely missing
            if (empty($row[1])) {
                continue;
            }

            // 🛠️ Convert text out of broken Excel formats to clean UTF-8
            $rawRemark = isset($row[$remarkIndex]) ? trim($row[$remarkIndex]) : '';
            $safeRemark = mb_convert_encoding($rawRemark, 'UTF-8', 'Windows-1252');

            // 💡 CENTER RESOLUTION ENGINE:
            $centerId = null;
            if ($centerIndex !== null && isset($row[$centerIndex])) {
                $centerNameOrCode = trim($row[$centerIndex]);

                if (!empty($centerNameOrCode)) {
                    // Find existing center or generate a fresh node on-the-fly!
                    $center = Center::firstOrCreate(
                        ['code' => strtoupper($centerNameOrCode)],
                        ['name' => $centerNameOrCode] // Set name matching the code dynamically
                    );
                    $centerId = $center->id;
                }
            }

            Laptop::updateOrCreate(
                [
                    'tag_number' => trim($row[1]),
                ],
                [
                    'brand'      => isset($row[3]) ? trim($row[3]) : 'Generic',
                    'model'      => null,
                    'condition'  => isset($row[4]) ? trim($row[4]) : 'Good',
                    'status'     => isset($row[7]) ? trim($row[7]) : 'Storage - CTEP',
                    
                    // 🟢 Directly map resolved database key IDs back to records
                    'center_id'  => $centerId,

                    'rlc' => ($rlcIndex !== null && isset($row[$rlcIndex]))
                        ? trim($row[$rlcIndex])
                        : null,

                    'remark' => $safeRemark !== '' ? $safeRemark : null,
                ]
            );

            $importedCount++;
        }

        fclose($handle);

        AuditLog::create([
            'module'  => 'Laptops',
            'action'  => 'IMPORT',
            'user_id' => auth()->id(),
            'details' => "Imported {$importedCount} laptops from CSV spreadsheet file source."
        ]);

        return back()->with('success', "Import completed: {$importedCount} laptops processed.");
    }
}