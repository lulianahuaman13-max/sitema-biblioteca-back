<?php

namespace App\Http\Controllers\Api\Admin;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Writer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\Student;

class StudentCardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    public function getStudentCard($id)
    {
        $students = Student::with(['degree', 'section'])
        ->where('id', $id)->get();

        return $this->generateCard($students);
    }

    public function getStudentsCard(Request $request)
    {
        $students = Student::with(['degree', 'section'])
        ->where([
            ['degree_id', $request->degree_id],
            ['section_id', $request->section_id],
        ])->get();

        return $this->generateCard($students);
    }

    private function generateCard($students)
    {
        $renderer = new ImageRenderer(
            new RendererStyle(100), 
            new SvgImageBackEnd() 
        );
        $writer = new Writer($renderer);

        $qrcodes = [];

        foreach ($students as $student){
            $qrcode = $writer->writeString($student->dni);
            $qrcodes[] = [
                'student' => $student,
                'qrcode' => $qrcode
            ];
        }     

        $pdf = PDF::loadView('layounts/studentCard', [
            'qrcodes' => $qrcodes,
        ]);

        return $pdf->download('carnet-estudiante.pdf');
    }

}
