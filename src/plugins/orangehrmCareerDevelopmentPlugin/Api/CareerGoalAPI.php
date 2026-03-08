<?php

namespace OrangeHRM\CareerDevelopment\Api;

use OrangeHRM\Core\Controller\PublicControllerInterface;
use OrangeHRM\Core\Traits\ServiceContainerTrait;
use OrangeHRM\CareerDevelopment\Service\CareerDevelopmentService;
use OrangeHRM\Entity\CareerGoal;
use OrangeHRM\Framework\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use OrangeHRM\Pim\Dao\EmployeeDao;

class CareerGoalAPI implements PublicControllerInterface
{
    use ServiceContainerTrait;
    protected CareerDevelopmentService $careerDevelopmentService;

    public function getCareerDevelopmentService(): CareerDevelopmentService
    {
        if (!isset($this->careerDevelopmentService)) {
            $this->careerDevelopmentService = $this->getContainer()->get(\CareerDevelopmentPluginConfiguration::CAREER_DEVELOPMENT_SERVICE);
        }
        return $this->careerDevelopmentService;
    }

    /**
     * GET /api/v2/career-development/employees/{empNumber}/goals
     */
    public function getGoals(int $empNumber): JsonResponse
    {
        $goals = $this->getCareerDevelopmentService()->getCareerGoalsByEmployee($empNumber);
        $data = array_map(function (CareerGoal $goal) {
            return [
                'id' => $goal->getId(),
                'title' => $goal->getTitle(),
                'description' => $goal->getDescription(),
                'status' => $goal->getStatus()
            ];
        }, $goals);
        
        return new JsonResponse(['data' => $data]);
    }

    /**
     * POST /api/v2/career_development/employees/{empNumber}/goals
     */
    public function postGoal(int $empNumber, Request $request): JsonResponse
    {
        $content = $request->getContent();
        $data = json_decode($content, true) ?: [];
        
        $em = $this->getContainer()->get('doctrine.orm.entity_manager');
        $employeeDao = new EmployeeDao();
        $employee = $employeeDao->getEmployeeByEmpNumber($empNumber);

        if (!$employee) {
            return new JsonResponse(['error' => 'Employee not found'], 404);
        }

        $goal = new CareerGoal();
        $goal->setEmployee($employee);

        if (isset($data['title'])) {
            $goal->setTitle($data['title']);
        }
        if (isset($data['description'])) {
            $goal->setDescription($data['description']);
        }
        if (isset($data['status'])) {
            $goal->setStatus($data['status']);
        }

        $this->getCareerDevelopmentService()->saveCareerGoal($goal);

        return new JsonResponse([
            'success' => true,
            'data' => [
                'id' => $goal->getId(),
                'title' => $goal->getTitle(),
                'description' => $goal->getDescription(),
                'status' => $goal->getStatus()
            ]
        ], 201);
    }

    /**
     * PUT /api/v2/career_development/employees/{empNumber}/goals/{id}
     */
    public function putGoal(int $empNumber, int $id, Request $request): JsonResponse
    {
        // For simplicity, fetch all goals and find the matching one,
        // or just use a DAO method to get a goal by ID if available.
        // Let's check getter from DAO. Wait, CareerDevelopmentDao doesn't have getCareerGoalById.
        // We'll use getCareerGoalsByEmployee and find it.
        $goals = $this->getCareerDevelopmentService()->getCareerGoalsByEmployee($empNumber);
        $goal = null;
        foreach ($goals as $g) {
            if ((int)$g->getId() === $id) {
                $goal = $g;
                break;
            }
        }

        if (!$goal) {
            return new JsonResponse(['error' => 'Career Goal not found'], 404);
        }

        $content = $request->getContent();
        $data = json_decode($content, true) ?: [];

        if (isset($data['title'])) {
            $goal->setTitle($data['title']);
        }
        if (isset($data['description'])) {
            $goal->setDescription($data['description']);
        }
        if (isset($data['status'])) {
            $goal->setStatus($data['status']);
        }

        $this->getCareerDevelopmentService()->saveCareerGoal($goal);

        return new JsonResponse([
            'success' => true,
            'data' => [
                'id' => $goal->getId(),
                'title' => $goal->getTitle(),
                'description' => $goal->getDescription(),
                'status' => $goal->getStatus()
            ]
        ]);
    }
}
