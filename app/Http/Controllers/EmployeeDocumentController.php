<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeDocumentController extends Controller
{
    public function index(Employee $employee)
    {
        $employee->load('documents.uploader');
        return view('employee-documents.index', compact('employee'));
    }

    public function store(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'doc_type' => 'required|in:KTP,NPWP,KK,IJAZAH,SERTIFIKAT,KONTRAK,BPJS,OTHER',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            
            // Store file in private storage
            $path = $file->store('employee-documents/' . $employee->id, 'private');
            
            EmployeeDocument::create([
                'employee_id' => $employee->id,
                'doc_type' => $validated['doc_type'],
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_ext' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize(),
                'description' => $validated['description'] ?? null,
                'uploaded_by' => auth()->id(),
            ]);
        }

        return redirect()->route('employee-documents.index', $employee)
            ->with('success', 'Document uploaded successfully.');
    }

    public function download(EmployeeDocument $document)
    {
        if (!Storage::disk('private')->exists($document->file_path)) {
            abort(404, 'File not found.');
        }

        return Storage::disk('private')->download($document->file_path, $document->file_name);
    }

    public function destroy(EmployeeDocument $document)
    {
        $employeeId = $document->employee_id;
        
        // Delete file from storage
        $document->deleteFile();
        
        // Delete record
        $document->delete();

        return redirect()->route('employee-documents.index', $employeeId)
            ->with('success', 'Document deleted successfully.');
    }
}
