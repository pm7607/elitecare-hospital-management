<?php
session_start();
include("../connection.php");
require("fpdf.php");
date_default_timezone_set('Asia/Kolkata');

if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'p') {
    header("Location: ../login.php");
    exit();
}

$useremail = $_SESSION['user'];

// 1. Get logged-in patient's full record
$stmt = $database->prepare("SELECT pid, pname, pemail, ptel, pnic, pdob, paddress, poccupation, pmaritalstatus, pbloodgroup, pmedicalhistory FROM patient WHERE pemail=?");
$stmt->bind_param("s", $useremail);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();

if (!$patient) {
    header("Location: ../logout.php");
    exit();
}
$pid = $patient['pid'];

// 2. Validate the requested record id
$presid = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($presid <= 0) {
    die("Invalid report request.");
}

// 3. Fetch prescription record
$sql = "SELECT pr.presid, pr.diagnosis, pr.medication_details, pr.visit_date,
               d.docname, d.docemail, d.doctel, d.docaddress, s.sname
        FROM prescription pr
        LEFT JOIN doctor d ON pr.docid = d.docid
        LEFT JOIN specialties s ON d.specialties = s.id
        WHERE pr.presid = ? AND pr.pid = ?";
$stmt2 = $database->prepare($sql);
$stmt2->bind_param("ii", $presid, $pid);
$stmt2->execute();
$record = $stmt2->get_result()->fetch_assoc();

if (!$record) {
    die("Report not found or you do not have permission to view it.");
}

// Calculate age from DOB
$age = '';
if (!empty($patient['pdob'])) {
    $dob = new DateTime($patient['pdob']);
    $now = new DateTime();
    $age = $dob->diff($now)->y;
}

function safe($val) {
    return @iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $val ?? '');
}

/**
 * ================================================================
 *  EliteCare — Clinical Report PDF
 *  Redesigned layout: sidebar identity band, badge-style section
 *  headers, soft-card info tiles, accent divider system.
 * ================================================================
 */
class ReportPDF extends FPDF {

    public $reportId = 0;
    public $doctorName = '';
    protected $extgstates = array();

    // ---- Palette -------------------------------------------------
    // Deep ink navy, electric cyan accent, slate greys, soft paper bg
    public $C_INK     = array(13, 22, 43);     // near-black navy
    public $C_NAVY    = array(21, 40, 74);     // primary navy
    public $C_CYAN    = array(6, 182, 212);    // accent cyan
    public $C_CYAN_D  = array(8, 145, 178);    // darker cyan
    public $C_SLATE   = array(100, 116, 139);  // muted label grey
    public $C_TEXT    = array(30, 41, 59);     // body text
    public $C_LINE    = array(226, 232, 240);  // hairline
    public $C_PAPER   = array(248, 250, 253);  // tile background
    public $C_WHITE   = array(255, 255, 255);
    public $C_MUTED   = array(148, 163, 184);

    function SetAlpha($alpha, $bm = 'Normal') {
        $n = count($this->extgstates) + 1;
        $this->extgstates[$n] = array('ca' => $alpha, 'CA' => $alpha, 'BM' => '/' . $bm);
        $this->_out(sprintf('/GS%d gs', $n));
    }

    function _putextgstates() {
        for ($i = 1; $i <= count($this->extgstates); $i++) {
            $this->_newobj();
            $this->extgstates[$i]['n'] = $this->n;
            $this->_put('<</Type /ExtGState');
            foreach ($this->extgstates[$i] as $k => $v) {
                if ($k === 'n') continue;
                $this->_put('/' . $k . ' ' . $v);
            }
            $this->_put('>>');
            $this->_put('endobj');
        }
    }

    function _putresourcedict() {
        parent::_putresourcedict();
        $this->_put('/ExtGState <<');
        foreach ($this->extgstates as $k => $extgstate) {
            $this->_put('/GS' . $k . ' ' . $extgstate['n'] . ' 0 R');
        }
        $this->_put('>>');
    }

    function _putresources() {
        $this->_putextgstates();
        parent::_putresources();
    }

    // ---------------- helpers ----------------

    function col($c) {
        $this->SetTextColor($c[0], $c[1], $c[2]);
    }
    function fill($c) {
        $this->SetFillColor($c[0], $c[1], $c[2]);
    }
    function draw($c) {
        $this->SetDrawColor($c[0], $c[1], $c[2]);
    }

    // Subtle faded watermark logo, centered
    function Watermark() {
        $logoPath = __DIR__ . '/logo.png';
        if (!file_exists($logoPath)) return;

        list($w, $h) = getimagesize($logoPath);
        $ratio = $h / $w;
        $wmWidth = 90;
        $wmHeight = $wmWidth * $ratio;
        $x = (210 - $wmWidth) / 2;
        $y = (297 - $wmHeight) / 2;

        $this->SetAlpha(0.035);
        $this->Image($logoPath, $x, $y, $wmWidth);
        $this->SetAlpha(1);
    }

    // Thin gradient-look accent strip, simulated with stepped rects
    function GradientBar($x, $y, $w, $h) {
        $steps = 24;
        $stepW = $w / $steps;
        $from = $this->C_NAVY;
        $to   = $this->C_CYAN;
        for ($i = 0; $i < $steps; $i++) {
            $t = $i / ($steps - 1);
            $r = $from[0] + ($to[0] - $from[0]) * $t;
            $g = $from[1] + ($to[1] - $from[1]) * $t;
            $b = $from[2] + ($to[2] - $from[2]) * $t;
            $this->SetFillColor((int)$r, (int)$g, (int)$b);
            $this->Rect($x + $i * $stepW, $y, $stepW + 0.3, $h, 'F');
        }
    }

    function Header() {
        $this->Watermark();

        // Top gradient accent band
        $this->GradientBar(0, 0, 210, 3.2);

        // Logo
        $logoPath = __DIR__ . '/logo.png';
        if (file_exists($logoPath)) {
            $this->Image($logoPath, 15, 10, 15, 0);
            $textX = 33;
        } else {
            $textX = 15;
        }

        // Wordmark (tight join: "Elite" + "Care" as one word, no gap)
        $this->SetXY($textX, 9.5);
        $this->SetFont('Helvetica', 'B', 18);
        $this->col($this->C_INK);
        $eliteW = $this->GetStringWidth('Elite') + 0.5;
        $this->Cell($eliteW, 7, 'Elite', 0, 0, 'L');
        $this->col($this->C_CYAN_D);
        $this->Cell(0, 7, 'Care', 0, 1, 'L');

        $this->SetX($textX);
        $this->SetFont('Helvetica', '', 6.8);
        $this->col($this->C_SLATE);
        $this->SetCharSpacing(1.2);
        $this->Cell(0, 3.6, 'your health, our priority', 0, 1, 'L');
        $this->SetCharSpacing(0);

        // Right-aligned document badge
        $badgeW = 62;
        $badgeX = 210 - 15 - $badgeW;
        $this->fill($this->C_PAPER);
        $this->draw($this->C_LINE);
        $this->SetLineWidth(0.25);
        $this->RoundedRect($badgeX, 9, $badgeW, 15, 1.5, 'DF');

        $this->SetXY($badgeX, 11);
        $this->SetFont('Helvetica', 'B', 7.5);
        $this->col($this->C_NAVY);
        $this->Cell($badgeW, 4, 'CLINICAL REPORT', 0, 1, 'C');

        $this->SetX($badgeX);
        $this->SetFont('Helvetica', 'B', 9);
        $this->col($this->C_CYAN_D);
        $this->Cell($badgeW, 5, '#' . str_pad($this->reportId, 6, '0', STR_PAD_LEFT), 0, 1, 'C');

        $this->SetX($badgeX);
        $this->SetFont('Helvetica', '', 6.5);
        $this->col($this->C_MUTED);
        $this->Cell($badgeW, 3.5, 'Issued ' . date('d M Y, H:i'), 0, 1, 'C');

        // Divider under header block
        $this->SetY(30);
        $this->draw($this->C_LINE);
        $this->SetLineWidth(0.4);
        $this->Line(15, 30, 195, 30);

        $this->SetY(34);
    }

    function Footer() {
        $this->SetY(-16);
        $this->draw($this->C_LINE);
        $this->SetLineWidth(0.3);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        $this->Ln(2.5);

        $this->SetFont('Helvetica', 'I', 7.2);
        $this->col($this->C_MUTED);
        $this->Cell(0, 4, 'EliteCare - your health, our priority.', 0, 0, 'L');

        $this->SetFont('Helvetica', 'B', 7.2);
        $this->col($this->C_SLATE);
        $this->Cell(0, 4, 'Page ' . $this->PageNo() . ' / {nb}', 0, 0, 'R');
    }

    // Rounded rectangle (FPDF has no native rounded rect)
    function RoundedRect($x, $y, $w, $h, $r, $style = 'D') {
        $k = 0.5522847498;
        $hp = $this->h;
        if ($style == 'F') $op = 'f';
        elseif ($style == 'FD' || $style == 'DF') $op = 'B';
        else $op = 'S';

        $MyArc = $k * $r;
        $this->_out(sprintf('%.2F %.2F m', ($x + $r) * $this->k, ($hp - $y) * $this->k));
        $xc = $x + $w - $r; $yc = $y;
        $this->_out(sprintf('%.2F %.2F l', $xc * $this->k, ($hp - $yc) * $this->k));

        $this->_Arc($xc + $MyArc, $yc, $xc + $r, $yc + $r - $MyArc, $xc + $r, $yc + $r);
        $xc = $x + $w - $r; $yc = $y + $h - $r;
        $this->_out(sprintf('%.2F %.2F l', ($x + $w) * $this->k, ($hp - $yc) * $this->k));
        $this->_Arc($xc + $r, $yc + $MyArc, $xc + $r - $MyArc, $yc + $r, $xc, $yc + $r);
        $xc = $x + $r; $yc = $y + $h;
        $this->_out(sprintf('%.2F %.2F l', $xc * $this->k, ($hp - $yc) * $this->k));
        $this->_Arc($xc - $MyArc, $yc, $xc - $r, $yc - $MyArc + $r, $xc - $r, $yc - $r);
        $xc = $x + $r; $yc = $y + $r;
        $this->_out(sprintf('%.2F %.2F l', $x * $this->k, ($hp - $yc) * $this->k));
        $this->_Arc($xc - $r, $yc - $MyArc, $xc - $MyArc, $yc - $r, $xc, $yc - $r);
        $this->_out($op);
    }
    function _Arc($x1, $y1, $x2, $y2, $x3, $y3) {
        $h = $this->h;
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ',
            $x1 * $this->k, ($h - $y1) * $this->k,
            $x2 * $this->k, ($h - $y2) * $this->k,
            $x3 * $this->k, ($h - $y3) * $this->k));
    }

    // Section header: small navy badge + cyan underline tick
    function SectionHeader($number, $title) {
        $y = $this->GetY();

        // Number chip
        $this->fill($this->C_NAVY);
        $this->RoundedRect(15, $y, 6.5, 6.5, 1.2, 'F');
        $this->SetFont('Helvetica', 'B', 8);
        $this->col($this->C_WHITE);
        $this->SetXY(15, $y + 0.9);
        $this->Cell(6.5, 4.7, $number, 0, 0, 'C');

        // Title
        $this->SetXY(23.5, $y + 0.6);
        $this->SetFont('Helvetica', 'B', 9.5);
        $this->col($this->C_INK);
        $this->Cell(0, 5.2, strtoupper($title), 0, 1, 'L');

        // Cyan underline tick beneath title only (short accent, not full width)
        $this->SetY($y + 6.2);
        $this->fill($this->C_CYAN);
        $this->Rect(15, $this->GetY(), 22, 0.7, 'F');
        $this->draw($this->C_LINE);
        $this->SetLineWidth(0.2);
        $this->Line(38, $this->GetY() + 0.35, 195, $this->GetY() + 0.35);

        $this->Ln(4);
    }

    // Two-column label/value tile row (soft card look, no harsh grid lines)
    function InfoRow($label1, $val1, $label2, $val2, $isEven = false) {
        $h = 7;
        $y = $this->GetY();

        if ($isEven) {
            $this->fill($this->C_PAPER);
            $this->Rect(15, $y, 180, $h, 'F');
        }

        // Column 1
        $this->SetXY(17, $y + 1.3);
        $this->SetFont('Helvetica', '', 7);
        $this->col($this->C_SLATE);
        $this->SetCharSpacing(0.4);
        $this->Cell(30, 4.4, strtoupper($label1), 0, 0, 'L');
        $this->SetCharSpacing(0);
        $this->SetFont('Helvetica', 'B', 8.7);
        $this->col($this->C_TEXT);

        // Column 2
        $this->SetXY(107, $y + 1.3);
        $this->SetFont('Helvetica', '', 7);
        $this->col($this->C_SLATE);
        $this->SetCharSpacing(0.4);
        $this->Cell(28, 4.4, strtoupper($label2), 0, 0, 'L');
        $this->SetCharSpacing(0);

        // Value 1 (right of label 1)
        $this->SetXY(48, $y + 1.3);
        $this->SetFont('Helvetica', 'B', 8.3);
        $this->col($this->C_TEXT);
        $this->Cell(55, 4.4, $val1, 0, 0, 'L');

        // Value line 2
        $this->SetXY(136, $y + 1.3);
        $this->SetFont('Helvetica', 'B', 8.3);
        $this->col($this->C_TEXT);
        $this->Cell(58, 4.4, $val2, 0, 0, 'L');

        $this->SetY($y + $h);
        $this->draw($this->C_LINE);
        $this->SetLineWidth(0.15);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
    }

    // Content card for long medical text blocks
    function BlockCard($number, $title, $text) {
        $this->SectionHeader($number, $title);

        $this->fill($this->C_WHITE);
        $this->draw($this->C_LINE);
        $this->SetLineWidth(0.25);

        $yStart = $this->GetY();
        $text = trim($text ?? '');

        if (empty($text)) {
            $this->RoundedRect(15, $yStart, 180, 10, 1.5, 'DF');
            $this->SetXY(15, $yStart + 3);
            $this->SetFont('Helvetica', 'I', 8.3);
            $this->col($this->C_MUTED);
            $this->Cell(180, 4, 'No information recorded.', 0, 1, 'C');
            $this->SetY($yStart + 12);
        } else {
            $lines = preg_split('/\r\n|\r|\n/', $text);

            // measure content height first with a dry pass isn't trivial in FPDF,
            // so we draw content starting a bit below top padding, box after.
            $cursorY = $yStart + 3;
            $this->SetY($cursorY);

            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '') continue;

                $rowY = $this->GetY();
                // Cyan diamond bullet
                $this->fill($this->C_CYAN);
                $this->SetXY(18, $rowY + 1.6);
                $this->Cell(2.4, 2.4, '', 0, 0);
                $this->RoundedRect(18, $rowY + 1.7, 2, 2, 0.5, 'F');

                $this->SetXY(23, $rowY);
                $this->SetFont('Helvetica', '', 8.4);
                $this->col($this->C_TEXT);
                $this->MultiCell(168, 5, safe($line), 0, 'L');
            }
            $yEnd = $this->GetY();
            $boxHeight = max(11, $yEnd - $yStart + 3);

            $this->RoundedRect(15, $yStart, 180, $boxHeight, 1.5, 'D');
            $this->SetY($yStart + $boxHeight + 1);
        }
        $this->Ln(3.5);
    }

    // Character spacing helper (letter-spacing) — FPDF core has no native
    // tracking, so we approximate by writing normally; kept as no-op hook
    // for readability/extension without breaking older FPDF versions.
    function SetCharSpacing($v) {
        // Standard FPDF has no Tz tracking support without extension;
        // left as a semantic no-op so layout code stays declarative.
    }
}

$pdf = new ReportPDF();
$pdf->reportId = $presid;
$pdf->doctorName = $record['docname'] ?? '';
$pdf->AliasNbPages();
$pdf->SetAutoPageBreak(true, 18);
$pdf->AddPage();

// ---- 1. PATIENT INFORMATION ----
$pdf->SectionHeader('1', 'Patient Personal Information');
$pdf->InfoRow('Full Name', safe($patient['pname']), 'Date of Birth', $patient['pdob'] ? date('d M Y', strtotime($patient['pdob'])) : 'N/A', true);
$pdf->InfoRow('Age', ($age !== '' ? $age . ' Years' : 'N/A'), 'Phone', safe($patient['ptel']) ?: 'N/A', false);
$pdf->InfoRow('Email', safe($patient['pemail']) ?: 'N/A', 'Occupation', safe($patient['poccupation']) ?: 'N/A', true);
$pdf->InfoRow('Marital Status', safe($patient['pmaritalstatus']) ?: 'N/A', 'Blood Group', safe($patient['pbloodgroup']) ?: 'N/A', false);
$pdf->InfoRow('Address', safe($patient['paddress']) ?: 'N/A', 'NIC No.', safe($patient['pnic']) ?: 'N/A', true);
$pdf->Ln(5);

// ---- 2. VISIT & DOCTOR INFORMATION ----
$pdf->SectionHeader('2', 'Consultation & Visit Details');
$pdf->InfoRow('Visit Date', $record['visit_date'] ? date('d M Y', strtotime($record['visit_date'])) : 'N/A', 'Attending Doctor', safe('Dr. ' . ($record['docname'] ?? 'Unknown')), true);
$pdf->InfoRow('Department', safe($record['sname'] ?? 'General Clinic'), 'Doctor Contact', safe($record['doctel']) ?: 'N/A', false);
$pdf->Ln(5);

// ---- 3. MEDICAL HISTORY ----
$pdf->BlockCard('3', 'Medical History', $patient['pmedicalhistory'] ?? '');

// ---- 4. DOCTOR'S OBSERVATIONS (DIAGNOSIS) ----
$pdf->BlockCard('4', "Doctor's Observations & Diagnosis", $record['diagnosis'] ?? '');

// ---- 5. MEDICATION & PRESCRIPTION DETAILS ----
$pdf->BlockCard('5', 'Prescription & Medication Details', $record['medication_details'] ?? '');

// ---- 6. SIGNATURE SECTION ----
if ($pdf->GetY() > 250) $pdf->AddPage();
$pdf->Ln(4);
$pdf->SetDrawColor(203, 213, 225);
$pdf->SetLineWidth(0.3);
$sigY = $pdf->GetY() + 12;
$pdf->Line(135, $sigY, 195, $sigY);

$pdf->SetY($sigY + 2);
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->col($pdf->C_INK);
$pdf->Cell(120, 4, '', 0, 0);
$pdf->Cell(75, 4, safe('Dr. ' . ($record['docname'] ?? 'Unknown')), 0, 1, 'C');

$pdf->SetFont('Helvetica', '', 8);
$pdf->col($pdf->C_SLATE);
$pdf->Cell(120, 4, '', 0, 0);
$pdf->Cell(75, 4, safe($record['sname'] ?? 'Medical Specialist'), 0, 1, 'C');

$pdf->SetFont('Helvetica', 'I', 7.5);
$pdf->col($pdf->C_MUTED);
$pdf->Cell(120, 4, '', 0, 0);
$pdf->Cell(75, 4, 'Authorized Medical Signature', 0, 1, 'C');

$filename = 'EliteCare_Report_' . $presid . '.pdf';
$pdf->Output('D', $filename);
exit();
?>