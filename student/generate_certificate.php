<?php
require_once __DIR__ . '/../config/session.php';
requireRole('student');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/fpdf/fpdf.php';

$student_id = $_SESSION['user_id'];
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

// Verify course completion
$stmt = $conn->prepare("SELECT * FROM enrollments WHERE student_id = ? AND course_id = ? AND status = 'completed'");
$stmt->execute([$student_id, $course_id]);
$enrollment = $stmt->fetch();

if (!$enrollment) {
    echo "You have not completed this course yet.";
    exit();
}

// Get Data for Certificate
$stmt = $conn->prepare("SELECT c.title, u.name as faculty_name FROM courses c JOIN users u ON c.faculty_id = u.id WHERE c.id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

$stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

// Calculate overall percentage
$stmt = $conn->prepare("
    SELECT AVG(qr.score_percentage) as overall_pct 
    FROM quiz_results qr 
    JOIN quizzes q ON qr.quiz_id = q.id 
    JOIN videos v ON q.video_id = v.id 
    WHERE qr.student_id = ? AND v.course_id = ?
");
$stmt->execute([$student_id, $course_id]);
$pct = $stmt->fetchColumn() ?: 0;

// Check if certificate already exists
$stmt = $conn->prepare("SELECT * FROM certificates WHERE student_id = ? AND course_id = ?");
$stmt->execute([$student_id, $course_id]);
$cert = $stmt->fetch();

if (!$cert) {
    $cert_number = 'ADL-' . date('Ymd') . '-' . rand(1000, 9999);
    $issue_date = date('Y-m-d H:i:s');
    
    $stmt = $conn->prepare("INSERT INTO certificates (student_id, course_id, certificate_number, issue_date, overall_percentage) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$student_id, $course_id, $cert_number, $issue_date, $pct]);
} else {
    $cert_number = $cert['certificate_number'];
    $issue_date = $cert['issue_date'];
}

// Generate PDF
class PDF extends FPDF {
    function Header() {
        // Use the generated AI Certificate Background Image
        $bg_path = __DIR__ . '/../assets/images/certificate_bg.jpg';
        if (file_exists($bg_path)) {
            $this->Image($bg_path, 0, 0, 297, 210);
        }
    }
}

$pdf = new PDF('L', 'mm', 'A4');
$pdf->AddPage();

// Ribbon or Header
$pdf->SetY(35);
$pdf->SetFont('Arial', 'B', 32);
$pdf->SetTextColor(43, 45, 66);
$pdf->Cell(0, 15, 'ADVANCED DIGITAL LEARNING', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 16);
$pdf->SetTextColor(200, 160, 50); // Gold
$pdf->Cell(0, 10, 'C E R T I F I C A T E   O F   C O M P L E T I O N', 0, 1, 'C');
$pdf->Ln(15);

$pdf->SetFont('Arial', '', 14);
$pdf->SetTextColor(80, 80, 80);
$pdf->Cell(0, 10, 'This is proudly presented to', 0, 1, 'C');
$pdf->Ln(5);

// Student Name
$pdf->SetFont('Arial', 'B', 36);
$pdf->SetTextColor(67, 97, 238); // Primary Blue
$pdf->Cell(0, 15, strtoupper($student['name']), 0, 1, 'C');

// Name underline
$pdf->SetLineWidth(0.5);
$pdf->SetDrawColor(67, 97, 238);
$name_width = $pdf->GetStringWidth(strtoupper($student['name'])) + 20;
$pdf->Line((297 - $name_width)/2, $pdf->GetY(), (297 + $name_width)/2, $pdf->GetY());
$pdf->Ln(10);

$pdf->SetFont('Arial', '', 14);
$pdf->SetTextColor(80, 80, 80);
$pdf->Cell(0, 10, 'for successfully completing the rigorous curriculum of', 0, 1, 'C');
$pdf->Ln(5);

// Course Title
$pdf->SetFont('Arial', 'B', 22);
$pdf->SetTextColor(43, 45, 66);
$pdf->Cell(0, 15, '"' . $course['title'] . '"', 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'I', 12);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(0, 8, 'with an outstanding overall performance of ' . number_format($pct, 2) . '%', 0, 1, 'C');
$pdf->Ln(15);

// Signatures & Details Footer
$pdf->SetY(-55);

// Left Block: Details
$pdf->SetX(20);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(80, 6, 'Certificate ID: ' . $cert_number, 0, 1, 'L');
$pdf->SetX(20);
$pdf->Cell(80, 6, 'Issue Date: ' . date('F j, Y', strtotime($issue_date)), 0, 1, 'L');

// Middle Block: Project Head
$pdf->SetY(-50);
$pdf->SetX(110);
$pdf->SetFont('Times', 'I', 22); // Fake signature font
$pdf->SetTextColor(43, 45, 66);
$pdf->Cell(70, 10, 'Dr. D S Misbha', 0, 1, 'C');
$pdf->Line(120, 170, 170, 170);
$pdf->SetX(110);
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(80, 80, 80);
$pdf->Cell(70, 6, 'Dr. D S Misbha', 0, 1, 'C');
$pdf->SetX(110);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(70, 4, 'Project Head', 0, 1, 'C');

// Right Block: HOD
$pdf->SetY(-50);
$pdf->SetX(190);
$pdf->SetFont('Times', 'I', 22); // Fake signature font
$pdf->SetTextColor(43, 45, 66);
$pdf->Cell(70, 10, 'Jai Singh', 0, 1, 'C');
$pdf->Line(200, 170, 250, 170);
$pdf->SetX(190);
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(80, 80, 80);
$pdf->Cell(70, 6, 'Jai Singh', 0, 1, 'C');
$pdf->SetX(190);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(70, 4, 'HOD', 0, 1, 'C');

$pdf->Output('I', 'Certificate_' . $cert_number . '.pdf');
?>
