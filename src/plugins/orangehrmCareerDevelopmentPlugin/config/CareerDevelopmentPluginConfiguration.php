<?php

use OrangeHRM\Core\Traits\ServiceContainerTrait;
use OrangeHRM\Framework\Http\Request;
use OrangeHRM\Framework\PluginConfigurationInterface;
use OrangeHRM\CareerDevelopment\Service\CareerDevelopmentService;

class CareerDevelopmentPluginConfiguration implements PluginConfigurationInterface
{
    use ServiceContainerTrait;

    const CAREER_DEVELOPMENT_SERVICE = 'careerDevelopmentService';

    public function initialize(Request $request): void
    {
        $this->getContainer()->register(
            self::CAREER_DEVELOPMENT_SERVICE, 
            CareerDevelopmentService::class
        );
    }
}
