<?php

namespace OrangeHRM\Surveys\Service;

use OrangeHRM\Surveys\Dao\SurveysDao;
use OrangeHRM\Entity\Survey;
use OrangeHRM\Entity\SurveyQuestion;
use OrangeHRM\Entity\SurveyResponse;

class SurveysService
{
    protected SurveysDao $surveysDao;

    public function getSurveysDao(): SurveysDao
    {
        return $this->surveysDao ??= new SurveysDao();
    }

    public function saveSurvey(Survey $survey): Survey
    {
        return $this->getSurveysDao()->saveSurvey($survey);
    }

    public function getSurveyById(int $id): ?Survey
    {
        return $this->getSurveysDao()->getSurveyById($id);
    }

    public function getAllSurveys(): array
    {
        return $this->getSurveysDao()->getAllSurveys();
    }

    public function saveQuestion(SurveyQuestion $question): SurveyQuestion
    {
        return $this->getSurveysDao()->saveQuestion($question);
    }

    public function getQuestionsForSurvey(int $surveyId): array
    {
        return $this->getSurveysDao()->getQuestionsForSurvey($surveyId);
    }

    public function saveResponse(SurveyResponse $response): SurveyResponse
    {
        return $this->getSurveysDao()->saveResponse($response);
    }

    public function getResponsesForQuestion(int $questionId): array
    {
        return $this->getSurveysDao()->getResponsesForQuestion($questionId);
    }
}
