<?php

namespace OrangeHRM\CareerDevelopment\Controller;

use OrangeHRM\Core\Controller\AbstractVueController;
use OrangeHRM\Core\Vue\Component;
use OrangeHRM\Framework\Http\Request;

class MySkillGapsController extends AbstractVueController
{
    /**
     * @inheritDoc
     */
    public function preRender(Request $request): void
    {
        $component = new Component('my-skill-gaps');
        $this->setComponent($component);
    }
}
