<?php

use OrangeHRM\Core\Traits\ServiceContainerTrait;
use OrangeHRM\Framework\Http\Request;
use OrangeHRM\Framework\PluginConfigurationInterface;
use OrangeHRM\Surveys\Service\SurveysService;

class SurveysPluginConfiguration implements PluginConfigurationInterface
{
    use ServiceContainerTrait;

    const SURVEYS_SERVICE = 'surveysService';

    public function initialize(Request $request): void
    {
        $this->getContainer()->register(self::SURVEYS_SERVICE, SurveysService::class);
    }
}
