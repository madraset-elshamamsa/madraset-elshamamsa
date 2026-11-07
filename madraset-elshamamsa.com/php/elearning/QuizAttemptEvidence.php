<?php
require_once __DIR__ . '/QuizService.php';

/** Never reconstruct evidence from the current grading definition. */
final class QuizAttemptEvidence
{
    public static function project(array $row): array
    {
        $result=self::metadata($row)+['feedback_available'=>false,'questions'=>[]];
        if (!(bool)$row['available'] || !$row['definition_json'] || !$row['feedback_json']) return $result;
        try {
            $definition=json_decode($row['definition_json'],true,64,JSON_THROW_ON_ERROR);
            $saved=json_decode($row['feedback_json'],true,64,JSON_THROW_ON_ERROR);
            if (($definition['type']??'')==='crossword') {
                $public=CrosswordQuiz::learner($definition);
                $editable=array_diff_key($saved['submitted_grid']??[],array_flip($definition['prefills']));
                $graded=CrosswordQuiz::grade($definition,$editable);
                if (($saved['policy']??'')!==$graded['policy'] || $saved['feedback']!==$graded['feedback']
                    || $saved['submitted_grid']!==$graded['submitted_grid']
                    || (float)$saved['score_percentage']!==(float)$graded['score_percentage']
                    || (float)$row['score_percentage']!==(float)$graded['score_percentage']) return $result;
                return array_merge($result,['type'=>'crossword','feedback_available'=>true,
                    'crossword'=>$public,'feedback'=>$graded['feedback'],'submitted_grid'=>$saved['submitted_grid'],
                    'letter_accuracy'=>$graded['letter_accuracy'],'missing_marks'=>$graded['missing_marks']]);
            }
            $quiz=QuizDefinition::learner($definition);
            if (!is_array($saved['feedback']??null) || count($saved['feedback'])!==count($quiz['questions'])) return $result;
            $feedback=array_column($saved['feedback'],null,'question_id'); $questions=[];
            foreach ($quiz['questions'] as $q) {
                $f=$feedback[$q['id']]??null; $ids=array_column($q['answers'],'id');
                if (!$f || !in_array($f['selected_answer_id']??null,$ids,true) || !in_array($f['correct_answer_id']??null,$ids,true) || !is_string($f['explanation']??null)) return $result;
                $questions[]=$q+['selected_answer_id'=>$f['selected_answer_id'],'correct_answer_id'=>$f['correct_answer_id'],
                    'correct'=>$f['selected_answer_id']===$f['correct_answer_id'],'explanation'=>$f['explanation']];
            }
            $result['questions']=$questions; $result['feedback_available']=true;
        } catch (Throwable $e) { error_log('Saved quiz evidence unavailable for attempt '.(int)$row['id']); }
        return $result;
    }
    public static function metadata(array $row): array
    {
        return ['attempt_id'=>(int)$row['id'],'quiz_id'=>(int)$row['quiz_id'],'score_percentage'=>(float)$row['score_percentage'],
            'passed'=>(bool)$row['passed'],'created_at'=>self::date($row['created_at']),
            'quiz_version'=>$row['quiz_version']===null?null:(int)$row['quiz_version']];
    }
    public static function date(?string $value): ?string
    {
        return $value===null?null:(new DateTimeImmutable($value,new DateTimeZone('Africa/Cairo')))->format(DATE_ATOM);
    }
}
