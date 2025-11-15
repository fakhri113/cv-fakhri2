<?php

namespace App\Controllers;

use App\Models\BiodataModel;
use App\Models\EducationModel;
use App\Models\ExperienceModel;
use App\Models\SkillsModel;
use App\Models\PortfolioModel;

class CVController extends BaseController
{
    public function index()
    {
        return $this->page('home');
    }

    public function page($page = 'home')
    {
        $bio      = new BiodataModel();
        $edu      = new EducationModel();
        $exp      = new ExperienceModel();
        $skill    = new SkillsModel();
        $port     = new PortfolioModel();

        $data = [
            'page'        => $page,
            'biodata'     => $bio->first(),
            'educations'  => $edu->orderBy('order_index','ASC')->findAll(),
            'experiences' => $exp->orderBy('order_index','ASC')->findAll(),
            'skills'      => $skill->orderBy('order_index','ASC')->findAll(),
            'portfolio'   => $port->orderBy('order_index','ASC')->findAll(),
        ];

        return view('cv/layout', $data);
    }
}
