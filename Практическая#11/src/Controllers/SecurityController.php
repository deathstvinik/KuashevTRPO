<?php
namespace App\Controllers;
use App\Core\View;
use App\Repositories\DatasetRepository;
class SecurityController {
    public function __construct(private DatasetRepository $dataset) {}
    public function index(): void { echo View::render('security', ['cases'=>$this->dataset->securityCases()]); }
}
