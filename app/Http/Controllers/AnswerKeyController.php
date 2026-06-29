<?php
namespace App\Http\Controllers;

use App\Models\AnswerKey;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnswerKeyController extends Controller
{
    public function index(Batch $batch) {
        return response()->json($batch->answerKeys()->get());
    }

    public function store(Request $request, Batch $batch) {
        $request->validate([
            'tema'  => 'nullable|string|max:10',
            'area'  => 'nullable|string|max:50',
            'file'  => 'required|file|mimes:jpg,jpeg,pdf',
        ]);

        $file = $request->file('file');
        $path = $file->store('answer_keys', 'local');

        $key = AnswerKey::create([
            'card_template_id' => $batch->card_template_id,
            'batch_id'         => $batch->id,
            'tema'             => strtoupper($request->tema ?? ''),
            'area'             => $request->area ?? '',
            'answers'          => [],
            'key_image_path'   => $path,
            'status'           => 'pendiente',
        ]);

        return response()->json($key, 201);
    }

    public function destroy(AnswerKey $answerKey) {
        if ($answerKey->key_image_path) {
            Storage::disk('local')->delete($answerKey->key_image_path);
        }
        $answerKey->delete();
        return response()->json(['message' => 'Clave eliminada']);
    }
}
