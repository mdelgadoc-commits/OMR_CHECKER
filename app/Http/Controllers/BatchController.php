<?php
namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\CardTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BatchController extends Controller
{
    const MAX_FILE_SIZE = 25 * 1024 * 1024; // 25MB (~5 cartillas Addison)

    public function index() {
        return response()->json(Batch::with('cardTemplate', 'uploader')->latest()->get());
    }

    public function store(Request $request) {
        $request->validate([
            'name'             => 'required|string',
            'card_template_id' => 'required|exists:card_templates,id',
            'file'             => 'required|file|mimes:zip,jpg,jpeg,pdf',
        ]);

        $file = $request->file('file');

        // Validar tamaño máximo
        if ($file->getSize() > self::MAX_FILE_SIZE) {
            $maxMB = self::MAX_FILE_SIZE / 1024 / 1024;
            return response()->json([
                'error' => "El archivo excede el límite de {$maxMB}MB permitido."
            ], 422);
        }

        // Guardar archivo
        $path = $file->store('batches', 'local');

        $batch = Batch::create([
            'name'             => $request->name,
            'card_template_id' => $request->card_template_id,
            'uploaded_by'      => $request->user()?->id ?? 1,
            'status'           => 'en_cola',
            'file_path'        => $path,
            'file_size'        => $file->getSize(),
        ]);

        return response()->json($batch->load('cardTemplate'), 201);
    }

    public function show(Batch $batch) {
        return response()->json($batch->load('cardTemplate', 'results'));
    }

    public function process(Request $request, Batch $batch) {
        if (!in_array($batch->status, ['en_cola', 'fallido'])) {
            return response()->json(['error' => 'Este lote ya fue procesado o está en proceso.'], 422);
        }

        $batch->update(['status' => 'procesando']);

        // Aquí irá la integración con OMRChecker (Python)
        // Por ahora retornamos el estado actualizado
        return response()->json([
            'message' => 'Lote enviado a procesamiento.',
            'batch'   => $batch->fresh(),
        ]);
    }

    public function update(Request $request, Batch $batch) {
        $data = $request->validate(['name' => 'sometimes|string']);
        $batch->update($data);
        return response()->json($batch);
    }

    public function destroy(Batch $batch) {
        if ($batch->file_path) {
            Storage::disk('local')->delete($batch->file_path);
        }
        $batch->delete();
        return response()->json(['message' => 'Lote eliminado']);
    }
}
