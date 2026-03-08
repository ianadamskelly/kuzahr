<?php

namespace OrangeHRM\CareerDevelopment\Service;

use OrangeHRM\CareerDevelopment\Dao\CareerDevelopmentDao;
use OrangeHRM\Entity\CareerGoal;
use OrangeHRM\Entity\DevelopmentPlan;
use OrangeHRM\Entity\SkillGapAnalysis;

class CareerDevelopmentService
{
    protected CareerDevelopmentDao $careerDevelopmentDao;

    public function getCareerDevelopmentDao(): CareerDevelopmentDao
    {
        return $this->careerDevelopmentDao ??= new CareerDevelopmentDao();
    }

    public function saveCareerGoal(CareerGoal $goal): CareerGoal
    {
        return $this->getCareerDevelopmentDao()->saveCareerGoal($goal);
    }

    public function getCareerGoalsByEmployee(int $empNumber): array
    {
        return $this->getCareerDevelopmentDao()->getCareerGoalsByEmployee($empNumber);
    }

    public function saveDevelopmentPlan(DevelopmentPlan $plan): DevelopmentPlan
    {
        return $this->getCareerDevelopmentDao()->saveDevelopmentPlan($plan);
    }

    public function getDevelopmentPlansByGoal(int $goalId): array
    {
        return $this->getCareerDevelopmentDao()->getDevelopmentPlansByGoal($goalId);
    }

    public function saveSkillGapAnalysis(SkillGapAnalysis $analysis): SkillGapAnalysis
    {
        return $this->getCareerDevelopmentDao()->saveSkillGapAnalysis($analysis);
    }

    public function getSkillGapAnalysesByEmployee(int $empNumber): array
    {
        return $this->getCareerDevelopmentDao()->getSkillGapAnalysesByEmployee($empNumber);
    }
}
