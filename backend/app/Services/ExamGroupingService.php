<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\Package;
use Illuminate\Support\Collection;

class ExamGroupingService
{
    public function groupExamsByPackageAndGroup(array $requestData): Collection
    {
        $allExams = collect();
        $packagedExams = collect();

        // Process selected packages
        if (isset($requestData['packages']) && is_array($requestData['packages'])) {
            foreach ($requestData['packages'] as $packageId) {
                $package = Package::with('exams')->find($packageId);
                if ($package) {
                    $packagedExams->push($package);
                }
            }
        }

        // Process individual exams (create "Exames avulsos" package)
        if (isset($requestData['individual_exams']) && is_array($requestData['individual_exams'])) {
            $individualExams = Exam::whereIn('id', $requestData['individual_exams'])->get();
            if ($individualExams->isNotEmpty()) {
                $individualPackage = new Package();
                $individualPackage->name = 'Exames avulsos';
                $individualPackage->setRelation('exams', $individualExams);
                $packagedExams->push($individualPackage);
            }
        }

        // Group by exam group
        return $this->groupPackagesByExamGroup($packagedExams);
    }

    private function groupPackagesByExamGroup(Collection $packages): Collection
    {
        $grouped = collect();

        foreach ($packages as $package) {
            foreach ($package->exams as $exam) {
                $group = $exam->group;
                
                if (!$grouped->has($group)) {
                    $grouped->put($group, collect());
                }

                // Find if package already exists in this group
                $existingPackage = $grouped->get($group)->first(function ($p) use ($package) {
                    return $p->name === $package->name;
                });

                if (!$existingPackage) {
                    // Create new package for this group
                    $newPackage = new Package();
                    $newPackage->name = $package->name;
                    $newPackage->observations = $package->observations;
                    $newPackage->setRelation('exams', collect());
                    
                    $grouped->get($group)->push($newPackage);
                    $existingPackage = $newPackage;
                }

                // Add exam to package
                $existingPackage->exams->push($exam);
            }
        }

        return $grouped;
    }
}