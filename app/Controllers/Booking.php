<?php namespace App\Controllers;
use App\Models\QuestionModel;
use App\Models\OptionModel;
use App\Models\ResponseModel;
use App\Models\ResponseAnswerModel;

class Booking extends BaseController
{
    public function index()
    {
        return view('booking_form');
    }

    // Return JSON for AJAX live updates
    public function loadQuestions()
    {
        $questionModel = new QuestionModel();
        $optionModel = new OptionModel();
        $questions = $questionModel->findAll();

        $response = [];
        foreach($questions as $q){
            $options = $optionModel->where('question_id',$q['id'])->findAll();
            $optsArr = [];
            foreach($options as $o){
                $optsArr[] = [
                    'id' => $o['id'],
                    'option_text' => $o['option_text'],
                    'disabled' => $o['current_count'] >= $o['limit_count']
                ];
            }
            $response[] = [
                'id' => $q['id'],
                'title' => $q['title'],
                'options' => $optsArr
            ];
        }

        return $this->response->setJSON($response);
    }

    // Handle AJAX submission
    public function submit()
    {
        $responseModel = new ResponseModel();
        $answerModel = new ResponseAnswerModel();
        $optionModel = new OptionModel();

        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');

        $response_id = $responseModel->insert(['name'=>$name,'email'=>$email]);

        foreach($this->request->getPost() as $key=>$val){
            if(strpos($key,'question_')===0){
                $question_id = str_replace('question_','',$key);
                $option_id = intval($val);

                $option = $optionModel->find($option_id);
                if($option['current_count'] >= $option['limit_count']){
                    return $this->response->setStatusCode(400)->setBody('Sorry, this option is full.');
                }

                $answerModel->insert([
                    'response_id'=>$response_id,
                    'question_id'=>$question_id,
                    'option_id'=>$option_id
                ]);

                // Update count
                $optionModel->update($option_id, ['current_count'=>$option['current_count']+1]);
            }
        }

        return $this->response->setBody('Thank you! Your booking has been recorded.');
    }
}