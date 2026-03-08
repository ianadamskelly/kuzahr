<?php

namespace OrangeHRM\Surveys\Api;

use OrangeHRM\Core\Controller\PublicControllerInterface;
use OrangeHRM\Core\Traits\ServiceContainerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use OrangeHRM\Surveys\Service\SurveysService;
use OrangeHRM\Entity\Survey;

class SurveyAPI implements PublicControllerInterface
{
    use ServiceContainerTrait;
    protected SurveysService $surveysService;

    public function getSurveysService(): SurveysService
    {
        if (!isset($this->surveysService)) {
            $this->surveysService = $this->getContainer()->get(\SurveysPluginConfiguration::SURVEYS_SERVICE);
        }
        return $this->surveysService;
    }

    /**
     * GET /api/v2/surveys
     */
    public function getSurveys(): JsonResponse
    {
        $surveys = $this->getSurveysService()->getAllSurveys();
        $data = array_map(function (Survey $survey) {
            return [
                'id' => $survey->getId(),
                'title' => $survey->getTitle(),
                'description' => $survey->getDescription(),
                'isActive' => $survey->isActive(),
                'createdAt' => $survey->getCreatedAt()->format('Y-m-d H:i:s')
            ];
        }, $surveys);

        return new JsonResponse(['data' => $data]);
    }

    /**
     * POST /api/v2/surveys
     */
    public function postSurvey(\OrangeHRM\Framework\Http\Request $request): \Symfony\Component\HttpFoundation\JsonResponse
    {
        $content = $request->getContent();
        $data = json_decode($content, true) ?: [];

        $survey = new Survey();
        if (isset($data['title'])) {
            $survey->setTitle($data['title']);
        }
        if (isset($data['description'])) {
            $survey->setDescription($data['description']);
        }
        if (isset($data['isActive'])) {
            $survey->setIsActive((bool)$data['isActive']);
        }

        $this->getSurveysService()->saveSurvey($survey);

        return new \Symfony\Component\HttpFoundation\JsonResponse([
            'success' => true,
            'data' => [
                'id' => $survey->getId(),
                'title' => $survey->getTitle(),
                'description' => $survey->getDescription(),
                'isActive' => $survey->isActive(),
                'createdAt' => $survey->getCreatedAt()->format('Y-m-d H:i:s')
            ]
        ], 201);
    }

    /**
     * PUT /api/v2/surveys/{id}
     */
    public function putSurvey(int $id, \OrangeHRM\Framework\Http\Request $request): \Symfony\Component\HttpFoundation\JsonResponse
    {
        $survey = $this->getSurveysService()->getSurveyById($id);

        if (!$survey) {
            return new \Symfony\Component\HttpFoundation\JsonResponse(['error' => 'Survey not found'], 404);
        }

        $content = $request->getContent();
        $data = json_decode($content, true) ?: [];

        if (isset($data['title'])) {
            $survey->setTitle($data['title']);
        }
        if (isset($data['description'])) {
            $survey->setDescription($data['description']);
        }
        if (isset($data['isActive'])) {
            $survey->setIsActive((bool)$data['isActive']);
        }

        $this->getSurveysService()->saveSurvey($survey);

        return new \Symfony\Component\HttpFoundation\JsonResponse([
            'success' => true,
            'data' => [
                'id' => $survey->getId(),
                'title' => $survey->getTitle(),
                'description' => $survey->getDescription(),
                'isActive' => $survey->isActive(),
                'createdAt' => $survey->getCreatedAt()->format('Y-m-d H:i:s')
            ]
        ]);
    }
}
