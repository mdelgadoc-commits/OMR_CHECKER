<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\CardTemplate;
use App\Models\QuestionBlock;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@faraday.edu.pe'],
            ['name' => 'Admin Faraday', 'password' => bcrypt('admin123')]
        );

        $cursos = [
            ['name' => 'Matemática', 'code' => 'MAT'],
            ['name' => 'Física', 'code' => 'FIS'],
            ['name' => 'Química', 'code' => 'QUI'],
            ['name' => 'Biología', 'code' => 'BIO'],
            ['name' => 'Historia', 'code' => 'HIS'],
        ];
        foreach ($cursos as $curso) {
            Course::firstOrCreate(['code' => $curso['code']], $curso);
        }

        $template = CardTemplate::firstOrCreate(
            ['name' => 'Faraday 80 Preguntas'],
            [
                'model'              => 'faraday_80',
                'total_questions'    => 80,
                'graded_questions'   => 80,
                'bubble_coordinates' => [
                    'cols'=>2, 'rows'=>40, 'options'=>['A','B','C','D','E'],
                    'col1'=>['x_start'=>320,'y_start'=>88,'x_gap'=>18,'y_gap'=>11.5],
                    'col2'=>['x_start'=>560,'y_start'=>88,'x_gap'=>18,'y_gap'=>11.5],
                ],
                'created_by' => $admin->id,
            ]
        );

        $bloques = [
            ['course_code'=>'MAT','start'=>1, 'end'=>20],
            ['course_code'=>'FIS','start'=>21,'end'=>35],
            ['course_code'=>'QUI','start'=>36,'end'=>50],
            ['course_code'=>'BIO','start'=>51,'end'=>65],
            ['course_code'=>'HIS','start'=>66,'end'=>80],
        ];

        foreach ($bloques as $b) {
            $course = Course::where('code', $b['course_code'])->first();
            QuestionBlock::firstOrCreate(
                ['card_template_id'=>$template->id,'course_id'=>$course->id],
                [
                    'question_start'  => $b['start'],
                    'question_end'    => $b['end'],
                    'total_questions' => $b['end'] - $b['start'] + 1,
                    'coordinates'     => ['x'=>0,'y'=>0],
                ]
            );
        }
    }
}
