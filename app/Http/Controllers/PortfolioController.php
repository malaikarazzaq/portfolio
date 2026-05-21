<?php
namespace App\Http\Controllers;
use App\Models\Project;
use App\Models\Client;
use App\Models\Skill;

class PortfolioController extends Controller {
    public function index() {
        $projects = Project::all();
        $clients  = Client::all();
        $skills   = Skill::all();
        return view('portfolio', compact('projects', 'clients', 'skills'));
    }
}