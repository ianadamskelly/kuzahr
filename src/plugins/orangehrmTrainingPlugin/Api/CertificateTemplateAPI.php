<?php

namespace OrangeHRM\Training\Api;

use OrangeHRM\Core\Api\AbstractAPI;
use OrangeHRM\Training\Service\TrainingService;
use OrangeHRM\Framework\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class CertificateTemplateAPI extends AbstractAPI
{
    protected TrainingService $trainingService;

    public function getTrainingService(): TrainingService
    {
        if (!isset($this->trainingService)) {
            $this->trainingService = $this->getContainer()->get(\TrainingPluginConfiguration::TRAINING_SERVICE);
        }
        return $this->trainingService;
    }

    /**
     * GET /api/v2/training/courses/{courseId}/certificate-template
     * @param int $courseId
     */
    public function getCertificateTemplate(int $courseId): ?array
    {
        $template = $this->getTrainingService()->getCertificateTemplateByCourse($courseId);
        if (!$template) {
            return null;
        }

        return [
            'id' => $template->getId(),
            'backgroundImagePath' => $template->getBackgroundImagePath(),
            'layoutConfig' => $template->getLayoutConfig()
        ];
    }

    /**
     * POST /api/v2/training/courses/{courseId}/certificate-template
     * @param int $courseId
     * @param Request $request
     */
    public function saveCertificateTemplate(int $courseId, Request $request): JsonResponse
    {
        $data = $request->getJson();

        $template = $this->getTrainingService()->getCertificateTemplateByCourse($courseId);
        if (!$template) {
            $template = new \OrangeHRM\Entity\CertificateTemplate();
            $courseDao = new \OrangeHRM\Training\Dao\TrainingDao();
            $course = $courseDao->getCourseById($courseId);
            if (!$course) {
                return new JsonResponse(['error' => 'Course not found'], 404);
            }
            $template->setCourse($course);
        }

        if (isset($data['backgroundImagePath'])) {
            $template->setBackgroundImagePath($data['backgroundImagePath']);
        }
        if (isset($data['layoutConfig'])) {
            // Store as raw JSON string payload
            $template->setLayoutConfig(is_array($data['layoutConfig']) ? json_encode($data['layoutConfig']) : $data['layoutConfig']);
        }

        $this->getTrainingService()->saveCertificateTemplate($template);

        return new JsonResponse([
            'success' => true,
            'data' => [
                'id' => $template->getId(),
                'backgroundImagePath' => $template->getBackgroundImagePath(),
                'layoutConfig' => $template->getLayoutConfig()
            ]
        ]);
    }
}
