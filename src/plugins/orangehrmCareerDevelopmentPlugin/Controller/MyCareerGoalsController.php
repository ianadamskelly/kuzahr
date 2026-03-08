<?php

namespace OrangeHRM\CareerDevelopment\Controller;

use OrangeHRM\Core\Controller\AbstractVueController;
use OrangeHRM\Core\Vue\Component;
use OrangeHRM\Framework\Http\Request;

class MyCareerGoalsController extends AbstractVueController
{
    /**
     * @inheritDoc
     */
    public function preRender(Request $request): void
    {
        $component = new Component('my-career-goals');
        $this->setComponent($component);
    }
}
