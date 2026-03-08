<?php

namespace OrangeHRM\Surveys\Dao;

use OrangeHRM\Core\Dao\BaseDao;
use OrangeHRM\Entity\Survey;
use OrangeHRM\Entity\SurveyQuestion;
use OrangeHRM\Entity\SurveyResponse;

class SurveysDao extends BaseDao
{
    public function saveSurvey(Survey $survey): Survey
    {
        $this->persist($survey);
        return $survey;
    }

    public function getSurveyById(int $id): ?Survey
    {
        return $this->getRepository(Survey::class)->findOneBy(['id' => $id]);
    }

    public function getAllSurveys(): array
    {
        return $this->getRepository(Survey::class)->findAll();
    }

    public function saveQuestion(SurveyQuestion $question): SurveyQuestion
    {
        $this->persist($question);
        return $question;
    }

    public function getQuestionsForSurvey(int $surveyId): array
    {
        return $this->getRepository(SurveyQuestion::class)->findBy(['survey' => $surveyId]);
    }

    public function saveResponse(SurveyResponse $response): SurveyResponse
    {
        $this->persist($response);
        return $response;
    }

    public function getResponsesForQuestion(int $questionId): array
    {
        return $this->getRepository(SurveyResponse::class)->findBy(['question' => $questionId]);
    }
}
