<?php

namespace OrangeHRM\Training\Api;

use OrangeHRM\Core\Controller\PublicControllerInterface;
use OrangeHRM\Core\Traits\ServiceContainerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use OrangeHRM\Training\Service\TrainingService;
use OrangeHRM\Entity\Course;
use OrangeHRM\Entity\CourseMaterial;

class CourseAPI implements PublicControllerInterface
{
    use ServiceContainerTrait;
    protected TrainingService $trainingService;

    public function getTrainingService(): TrainingService
    {
        if (!isset($this->trainingService)) {
            $this->trainingService = $this->getContainer()->get(\TrainingPluginConfiguration::TRAINING_SERVICE);
        }
        return $this->trainingService;
    }

    /**
     * GET /api/v2/training/courses
     */
    public function getCourses(): JsonResponse
    {
        $courses = $this->getTrainingService()->getAllCourses();
        $data = array_map(function (Course $course) {
            return [
                'id' => $course->getId(),
                'title' => $course->getTitle(),
                'description' => $course->getDescription()
            ];
        }, $courses);
        
        return new JsonResponse(['data' => $data]);
    }

    /**
     * GET /api/v2/training/courses/{courseId}/materials
     * @param int $courseId
     */
    public function getCourseMaterials(int $courseId): JsonResponse
    {
        $materials = $this->getTrainingService()->getCourseMaterials($courseId);
        $data = array_map(function (CourseMaterial $material) {
            return [
                'id' => $material->getId(),
                'title' => $material->getTitle(),
                'description' => $material->getDescription(),
                'materialType' => $material->getMaterialType(),
                'content' => $material->getContent()
            ];
        }, $materials);
        
        return new JsonResponse(['data' => $data]);
    }

    /**
     * POST /api/v2/training/courses
     */
    public function postCourse(\OrangeHRM\Framework\Http\Request $request): \Symfony\Component\HttpFoundation\JsonResponse
    {
        $content = $request->getContent();
        $data = json_decode($content, true) ?: [];
        
        $course = new Course();
        if (isset($data['title'])) {
            $course->setTitle($data['title']);
        }
        if (isset($data['description'])) {
            $course->setDescription($data['description']);
        }

        $this->getTrainingService()->saveCourse($course);

        return new \Symfony\Component\HttpFoundation\JsonResponse([
            'success' => true,
            'data' => [
                'id' => $course->getId(),
                'title' => $course->getTitle(),
                'description' => $course->getDescription()
            ]
        ], 201);
    }

    /**
     * PUT /api/v2/training/courses/{id}
     */
    public function putCourse(int $id, \OrangeHRM\Framework\Http\Request $request): \Symfony\Component\HttpFoundation\JsonResponse
    {
        $course = $this->getTrainingService()->getCourseById($id);
        
        if (!$course) {
            return new \Symfony\Component\HttpFoundation\JsonResponse(['error' => 'Course not found'], 404);
        }

        $content = $request->getContent();
        $data = json_decode($content, true) ?: [];
        
        if (isset($data['title'])) {
            $course->setTitle($data['title']);
        }
        if (isset($data['description'])) {
            $course->setDescription($data['description']);
        }

        $this->getTrainingService()->saveCourse($course);

        return new \Symfony\Component\HttpFoundation\JsonResponse([
            'success' => true,
            'data' => [
                'id' => $course->getId(),
                'title' => $course->getTitle(),
                'description' => $course->getDescription()
            ]
        ]);
    }
}
