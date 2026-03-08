<?php

namespace OrangeHRM\CareerDevelopment\Dao;

use OrangeHRM\Core\Dao\BaseDao;
use OrangeHRM\Entity\CareerGoal;
use OrangeHRM\Entity\DevelopmentPlan;
use OrangeHRM\Entity\SkillGapAnalysis;

class CareerDevelopmentDao extends BaseDao
{
    /**
     * @param CareerGoal $goal
     * @return CareerGoal
     */
    public function saveCareerGoal(CareerGoal $goal): CareerGoal
    {
        $this->persist($goal);
        return $goal;
    }

    /**
     * @param int $empNumber
     * @return CareerGoal[]
     */
    public function getCareerGoalsByEmployee(int $empNumber): array
    {
        return $this->getRepository(CareerGoal::class)->findBy(['employee' => $empNumber]);
    }

    /**
     * @param DevelopmentPlan $plan
     * @return DevelopmentPlan
     */
    public function saveDevelopmentPlan(DevelopmentPlan $plan): DevelopmentPlan
    {
        $this->persist($plan);
        return $plan;
    }

    /**
     * @param int $goalId
     * @return DevelopmentPlan[]
     */
    public function getDevelopmentPlansByGoal(int $goalId): array
    {
        return $this->getRepository(DevelopmentPlan::class)->findBy(['careerGoal' => $goalId]);
    }

    /**
     * @param SkillGapAnalysis $analysis
     * @return SkillGapAnalysis
     */
    public function saveSkillGapAnalysis(SkillGapAnalysis $analysis): SkillGapAnalysis
    {
        $this->persist($analysis);
        return $analysis;
    }

    /**
     * @param int $empNumber
     * @return SkillGapAnalysis[]
     */
    public function getSkillGapAnalysesByEmployee(int $empNumber): array
    {
        return $this->getRepository(SkillGapAnalysis::class)->findBy(['employee' => $empNumber]);
    }
}
