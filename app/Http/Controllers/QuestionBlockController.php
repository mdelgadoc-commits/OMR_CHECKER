<?php
namespace App\Http\Controllers;

use App\Models\CardTemplate;
use App\Models\QuestionBlock;
use Illuminate\Http\Request;

class QuestionBlockController extends Controller
{
    public function index(CardTemplate $cardTemplate) {
        return response()->json($cardTemplate->questionBlocks()->with('course')->get());
    }

    public function store(Request $request, CardTemplate $cardTemplate) {
        $data = $request->validate([
            'course_id'      => 'required|exists:courses,id',
            'question_start' => 'required|integer|min:1',
            'question_end'   => 'required|integer|gte:question_start',
            'coordinates'    => 'required|array',
        ]);

        $data['total_questions'] = $data['question_end'] - $data['question_start'] + 1;
        $data['card_template_id'] = $cardTemplate->id;

        // Validar que la suma no exceda las preguntas calificadas
        $currentSum = $cardTemplate->questionBlocks()->sum('total_questions');
        if ($currentSum + $data['total_questions'] > $cardTemplate->graded_questions) {
            return response()->json([
                'error' => 'La suma de preguntas excedería el total declarado ('.$cardTemplate->graded_questions.').'
            ], 422);
        }

        $block = QuestionBlock::create($data);
        return response()->json($block->load('course'), 201);
    }

    public function show(CardTemplate $cardTemplate, QuestionBlock $block) {
        return response()->json($block->load('course'));
    }

    public function update(Request $request, CardTemplate $cardTemplate, QuestionBlock $block) {
        $data = $request->validate([
            'course_id'      => 'sometimes|exists:courses,id',
            'question_start' => 'sometimes|integer',
            'question_end'   => 'sometimes|integer',
            'coordinates'    => 'sometimes|array',
        ]);
        if (isset($data['question_start'], $data['question_end'])) {
            $data['total_questions'] = $data['question_end'] - $data['question_start'] + 1;
        }
        $block->update($data);
        return response()->json($block);
    }

    public function destroy(CardTemplate $cardTemplate, QuestionBlock $block) {
        $block->delete();
        return response()->json(['message' => 'Bloque eliminado']);
    }
}
