<?php
namespace App\Http\Controllers;

use App\Models\CardTemplate;
use Illuminate\Http\Request;

class CardTemplateController extends Controller
{
    public function index() {
        return response()->json(CardTemplate::with('questionBlocks.course')->get());
    }

    public function store(Request $request) {
        // Solo Admin puede guardar plantillas
        if ($request->user()?->role !== 'admin') {
            return response()->json(['error' => 'Solo administradores pueden registrar plantillas.'], 403);
        }

        $data = $request->validate([
            'name'              => 'required|string',
            'model'             => 'required|in:faraday_80,faraday_40,addison_120',
            'total_questions'   => 'required|integer|min:1',
            'graded_questions'  => 'required|integer|min:1|lte:total_questions',
            'bubble_coordinates'=> 'required|array',
        ]);

        $data['created_by'] = $request->user()?->id ?? 1;
        $template = CardTemplate::create($data);

        return response()->json($template, 201);
    }

    public function show(CardTemplate $cardTemplate) {
        return response()->json($cardTemplate->load('questionBlocks.course'));
    }

    public function validateBlocks(CardTemplate $cardTemplate) {
        $valid = $cardTemplate->validateBlockSum();
        return response()->json([
            'valid'           => $valid,
            'graded_questions'=> $cardTemplate->graded_questions,
            'block_sum'       => $cardTemplate->questionBlocks()->sum('total_questions'),
            'message'         => $valid
                ? 'La suma de preguntas por bloque coincide con el total declarado.'
                : 'ERROR: La suma de bloques no coincide con el total de preguntas calificadas.',
        ]);
    }

    public function update(Request $request, CardTemplate $cardTemplate) {
        $data = $request->validate([
            'name'              => 'sometimes|string',
            'graded_questions'  => 'sometimes|integer',
            'bubble_coordinates'=> 'sometimes|array',
            'metadata'          => 'sometimes|array',
        ]);
        $cardTemplate->update($data);
        return response()->json($cardTemplate);
    }

    public function destroy(CardTemplate $cardTemplate) {
        $cardTemplate->delete();
        return response()->json(['message' => 'Plantilla eliminada']);
    }
}
