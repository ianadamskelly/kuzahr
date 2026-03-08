<?php

namespace OrangeHRM\CareerDevelopment\Api;

use OrangeHRM\Core\Controller\PublicControllerInterface;
use OrangeHRM\Core\Traits\ServiceContainerTrait;
use OrangeHRM\CareerDevelopment\Service\CareerDevelopmentService;
use OrangeHRM\Entity\DevelopmentPlan;
use OrangeHRM\Framework\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use OrangeHRM\Pim\Dao\EmployeeDao;

class DevelopmentPlanAPI implements PublicControllerInterface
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
     * GET /api/v2/career_development/employees/{empNumber}/development-plans
     */
    public function getPlans(int $empNumber): JsonResponse
    {
        $goals = $this->getCareerDevelopmentService()->getCareerGoalsByEmployee($empNumber);
        $allPlans = [];
        foreach ($goals as $goal) {
            $plans = $this->getCareerDevelopmentService()->getDevelopmentPlansByGoal($goal->getId());
            foreach ($plans as $plan) {
                $allPlans[] = [
                    'id' => $plan->getId(),
                    'goalId' => $goal->getId(),
                    'areaOfDevelopment' => $goal->getTitle(),
                    'actionPlan' => $plan->getActionItem(),
                    'targetDate' => $plan->getTargetDate() ? $plan->getTargetDate()->format('Y-m-d') : null,
                    'status' => $goal->getStatus() // Plan status can be mapped to goal status or a default if missing
                ];
            }
        }
        return new JsonResponse(['data' => $allPlans]);
    }

    /**
     * POST /api/v2/career_development/goals/{goalId}/development-plans
     */
    public function postPlan(int $goalId, Request $request): JsonResponse
    {
        $content = $request->getContent();
        $data = json_decode($content, true) ?: [];
        
        // We need to fetch the Goal. Let's assume we can fetch it via Emp goals or DAO directly.
        // Wait, CareerDevelopmentDao doesn't have getCareerGoalById. 
        // We'll have to instantiate the dao or just fetch it.
        // Actually, we can use EntityManager directly to find the goal if necessary.
        $em = $this->getContainer()->get('doctrine.orm.entity_manager');
        $goal = $em->getRepository(\OrangeHRM\Entity\CareerGoal::class)->find($goalId);
        
        if (!$goal) {
            return new JsonResponse(['error' => 'Career Goal not found'], 404);
        }

        $plan = new DevelopmentPlan();
        $plan->setCareerGoal($goal);

        if (isset($data['actionPlan'])) {
            $plan->setActionItem($data['actionPlan']);
        }
        if (isset($data['targetDate'])) {
            try {
                $plan->setTargetDate(new \DateTime($data['targetDate']));
            } catch (\Exception $e) {
                // Ignore invalid date strings
            }
        }

        $this->getCareerDevelopmentService()->saveDevelopmentPlan($plan);

        return new JsonResponse([
            'success' => true,
            'data' => [
                'id' => $plan->getId(),
                'goalId' => $goal->getId(),
                'areaOfDevelopment' => $goal->getTitle(),
                'actionPlan' => $plan->getActionItem(),
                'targetDate' => $plan->getTargetDate() ? $plan->getTargetDate()->format('Y-m-d') : null,
                'status' => $goal->getStatus()
            ]
        ], 201);
    }

    /**
     * PUT /api/v2/career_development/development-plans/{id}
     */
    public function putPlan(int $id, Request $request): JsonResponse
    {
        $em = $this->getContainer()->get('doctrine.orm.entity_manager');
        $plan = $em->getRepository(\OrangeHRM\Entity\DevelopmentPlan::class)->find($id);

        if (!$plan) {
            return new JsonResponse(['error' => 'Development Plan not found'], 404);
        }

        $content = $request->getContent();
        $data = json_decode($content, true) ?: [];

        if (isset($data['actionPlan'])) {
            $plan->setActionItem($data['actionPlan']);
        }
        if (isset($data['targetDate'])) {
            try {
                $plan->setTargetDate(new \DateTime($data['targetDate']));
            } catch (\Exception $e) {
                // Ignore invalid date strings
            }
        }

        $this->getCareerDevelopmentService()->saveDevelopmentPlan($plan);

        return new JsonResponse([
            'success' => true,
            'data' => [
                'id' => $plan->getId(),
                'goalId' => $plan->getCareerGoal()->getId(),
                'areaOfDevelopment' => $plan->getCareerGoal()->getTitle(),
                'actionPlan' => $plan->getActionItem(),
                'targetDate' => $plan->getTargetDate() ? $plan->getTargetDate()->format('Y-m-d') : null,
                'status' => $plan->getCareerGoal()->getStatus()
            ]
        ]);
    }
}
