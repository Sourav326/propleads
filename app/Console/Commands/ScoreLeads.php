<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Services\LeadScoringService;
use Illuminate\Console\Command;

class ScoreLeads extends Command
{
    protected $signature = 'leads:score {--company= : Score leads for specific company}';
    protected $description = 'Calculate lead scores for all leads';

    protected $scoringService;

    public function __construct(LeadScoringService $scoringService)
    {
        parent::__construct();
        $this->scoringService = $scoringService;
    }

    public function handle()
    {
        $this->info('Starting lead scoring...');

        if ($companyId = $this->option('company')) {
            // Score leads for specific company
            $this->info("Scoring leads for company ID: {$companyId}");
            $results = $this->scoringService->calculateAllScoresForCompany($companyId);
            
            $this->table(
                ['Lead ID', 'Name', 'Old Score', 'New Score', 'Changed'],
                $results
            );
        } else {
            // Score leads for all companies
            $companies = Company::all();
            
            foreach ($companies as $company) {
                $this->info("Scoring leads for company: {$company->name}");
                $results = $this->scoringService->calculateAllScoresForCompany($company->id);
                $this->info("Processed " . count($results) . " leads");
            }
        }

        $this->info('Lead scoring completed!');
    }
}