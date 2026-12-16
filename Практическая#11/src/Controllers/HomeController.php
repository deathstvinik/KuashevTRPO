<?php
namespace App\Controllers;
use App\Core\View;
use App\Repositories\DatasetRepository;
class HomeController {
    public function __construct(private DatasetRepository $dataset) {}
    public function index(): void { echo View::render('home', ['checklist'=>$this->dataset->architectureChecklist(), 'routes'=>$this->dataset->routeTests()]); }
}
