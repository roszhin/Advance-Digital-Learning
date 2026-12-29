<?php
/**
 * Export Helper for CSV and Excel (XLSX / XML-XLS) Generation
 *
 * Provides standalone, zero-dependency, server-side export generators.
 */

/**
 * Send clean CSV download to the client.
 *
 * @param string $filename Download filename (e.g. Student_Progress_2026-09-10.csv)
 * @param array $headers Array of column header names
 * @param array $rows Array of rows, each being an array of string/number values
 */
function sendCsvExport(string $filename, array $headers, array $rows): void {
    while (ob_get_level()) {
        ob_end_clean();
    }

    if (!headers_sent()) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0, no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
    }

    $out = fopen('php://output', 'w');
    if ($out === false) {
        exit;
    }

    // Output UTF-8 BOM so Microsoft Excel interprets accents and symbols properly
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

    fputcsv($out, $headers);
    foreach ($rows as $row) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
}

/**
 * Send real XLSX download using ZipArchive OpenXML.
 * Falls back to XML Spreadsheet 2003 (.xls) if ZipArchive is unavailable.
 *
 * @param string $filename Download filename (e.g. Student_Progress_2026-09-10.xlsx)
 * @param array $headers Array of column header names
 * @param array $rows Array of rows, each being an array of string/number values
 */
function sendExcelExport(string $filename, array $headers, array $rows): void {
    while (ob_get_level()) {
        ob_end_clean();
    }

    if (class_exists('ZipArchive')) {
        $tempFile = tempnam(sys_get_temp_dir(), 'xlsx_export_');
        $zip = new ZipArchive();
        if ($zip->open($tempFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            
            // 1. [Content_Types].xml
            $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
                . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                . '<Default Extension="xml" ContentType="application/xml"/>'
                . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
                . '</Types>';
            $zip->addFromString('[Content_Types].xml', $contentTypes);

            // 2. _rels/.rels
            $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
                . '</Relationships>';
            $zip->addFromString('_rels/.rels', $rels);

            // 3. xl/_rels/workbook.xml.rels
            $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
                . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
                . '</Relationships>';
            $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);

            // 4. xl/workbook.xml
            $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
                . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                . '<sheets><sheet name="Student Progress" sheetId="1" r:id="rId1"/></sheets>'
                . '</workbook>';
            $zip->addFromString('xl/workbook.xml', $workbook);

            // 5. xl/styles.xml
            $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
                . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                . '<fonts count="2">'
                . '<font><name val="Calibri"/><sz val="11"/><color theme="1"/></font>'
                . '<font><b/><name val="Calibri"/><sz val="11"/><color rgb="FFFFFFFF"/></font>'
                . '</fonts>'
                . '<fills count="3">'
                . '<fill><patternFill patternType="none"/></fill>'
                . '<fill><patternFill patternType="gray125"/></fill>'
                . '<fill><patternFill patternType="solid"><fgColor rgb="FF6D5EF6"/></patternFill></fill>'
                . '</fills>'
                . '<borders count="2">'
                . '<border><left/><right/><top/><bottom/><diagonal/></border>'
                . '<border><left style="thin"><color rgb="FFE2E8F0"/></left><right style="thin"><color rgb="FFE2E8F0"/></right><top style="thin"><color rgb="FFE2E8F0"/></top><bottom style="thin"><color rgb="FFE2E8F0"/></bottom><diagonal/></border>'
                . '</borders>'
                . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
                . '<cellXfs count="3">'
                . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0"/>'
                . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
                . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
                . '</cellXfs>'
                . '</styleSheet>';
            $zip->addFromString('xl/styles.xml', $styles);

            // 6. xl/worksheets/sheet1.xml
            $colLetter = function(int $colIdx): string {
                $letter = '';
                while ($colIdx >= 0) {
                    $letter = chr($colIdx % 26 + 65) . $letter;
                    $colIdx = intval($colIdx / 26) - 1;
                }
                return $letter;
            };

            $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
                . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                . '<cols>'
                . '<col min="1" max="1" width="26" customWidth="1"/>'
                . '<col min="2" max="2" width="30" customWidth="1"/>'
                . '<col min="3" max="3" width="36" customWidth="1"/>'
                . '<col min="4" max="4" width="18" customWidth="1"/>'
                . '<col min="5" max="5" width="15" customWidth="1"/>'
                . '<col min="6" max="6" width="16" customWidth="1"/>'
                . '<col min="7" max="7" width="18" customWidth="1"/>'
                . '<col min="8" max="8" width="22" customWidth="1"/>'
                . '</cols>'
                . '<sheetData>';

            $rowIdx = 1;
            // Header row
            $sheet .= '<row r="' . $rowIdx . '" ht="26" customHeight="1">';
            foreach ($headers as $cIdx => $val) {
                $cellRef = $colLetter($cIdx) . $rowIdx;
                $clean = htmlspecialchars((string)$val, ENT_XML1, 'UTF-8');
                $sheet .= '<c r="' . $cellRef . '" t="inlineStr" s="1"><is><t>' . $clean . '</t></is></c>';
            }
            $sheet .= '</row>';

            // Data rows
            foreach ($rows as $row) {
                $rowIdx++;
                $sheet .= '<row r="' . $rowIdx . '" ht="20" customHeight="1">';
                $cIdx = 0;
                foreach ($row as $val) {
                    $cellRef = $colLetter($cIdx) . $rowIdx;
                    $clean = htmlspecialchars((string)$val, ENT_XML1, 'UTF-8');
                    $sheet .= '<c r="' . $cellRef . '" t="inlineStr" s="2"><is><t>' . $clean . '</t></is></c>';
                    $cIdx++;
                }
                $sheet .= '</row>';
            }

            $sheet .= '</sheetData></worksheet>';
            $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
            $zip->close();

            if (file_exists($tempFile) && filesize($tempFile) > 0) {
                if (!preg_match('/\.xlsx$/i', $filename)) {
                    $filename = preg_replace('/\.xls$/i', '', $filename) . '.xlsx';
                }
                if (!headers_sent()) {
                    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                    header('Content-Disposition: attachment; filename="' . $filename . '"');
                    header('Content-Length: ' . filesize($tempFile));
                    header('Cache-Control: max-age=0, no-cache, no-store, must-revalidate');
                    header('Pragma: public');
                    header('Expires: 0');
                }
                readfile($tempFile);
                @unlink($tempFile);
                exit;
            }
        }
    }

    // Fallback: XML Spreadsheet 2003 (.xls)
    $xlsFilename = preg_replace('/\.xlsx$/i', '.xls', $filename);
    if (!headers_sent()) {
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $xlsFilename . '"');
        header('Cache-Control: max-age=0, no-cache, no-store, must-revalidate');
        header('Pragma: public');
        header('Expires: 0');
    }

    echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
    echo "<?mso-application progid=\"Excel.Sheet\"?>\n";
    echo "<Workbook xmlns=\"urn:schemas-microsoft-com:office:spreadsheet\"\n";
    echo " xmlns:o=\"urn:schemas-microsoft-com:office:office\"\n";
    echo " xmlns:x=\"urn:schemas-microsoft-com:office:excel\"\n";
    echo " xmlns:ss=\"urn:schemas-microsoft-com:office:spreadsheet\"\n";
    echo " xmlns:html=\"http://www.w3.org/TR/REC-html40\">\n";
    echo " <Styles>\n";
    echo "  <Style ss:ID=\"Header\">\n";
    echo "   <Font ss:Bold=\"1\" ss:Color=\"#FFFFFF\"/>\n";
    echo "   <Interior ss:Color=\"#6D5EF6\" ss:Pattern=\"Solid\"/>\n";
    echo "   <Alignment ss:Horizontal=\"Center\" ss:Vertical=\"Center\"/>\n";
    echo "  </Style>\n";
    echo "  <Style ss:ID=\"Data\">\n";
    echo "   <Alignment ss:Vertical=\"Center\"/>\n";
    echo "  </Style>\n";
    echo " </Styles>\n";
    echo " <Worksheet ss:Name=\"Student Progress\">\n";
    echo "  <Table>\n";
    echo "   <Row ss:StyleID=\"Header\">\n";
    foreach ($headers as $h) {
        echo "    <Cell><Data ss:Type=\"String\">" . htmlspecialchars((string)$h, ENT_XML1, 'UTF-8') . "</Data></Cell>\n";
    }
    echo "   </Row>\n";
    foreach ($rows as $r) {
        echo "   <Row ss:StyleID=\"Data\">\n";
        foreach ($r as $val) {
            echo "    <Cell><Data ss:Type=\"String\">" . htmlspecialchars((string)$val, ENT_XML1, 'UTF-8') . "</Data></Cell>\n";
        }
        echo "   </Row>\n";
    }
    echo "  </Table>\n";
    echo " </Worksheet>\n";
    echo "</Workbook>\n";
    exit;
}
