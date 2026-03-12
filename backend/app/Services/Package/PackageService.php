<?php

namespace App\Services\Package;

use App\Models\Package;

class PackageService
{
    public function all(int $pag = 10)
    {
        return Package::query()->orderBy('id', 'desc')->paginate($pag);
    }

    public function create(array $data)
    {
        $exams = $data['exams'] ?? [];

        unset($data['exams']);

        $package = Package::create($data);

        $package->exams()->sync($exams);

        return $package->load('exams');
    }

    public function find(int $id)
    {
        return Package::with('exams')->findOrFail($id);
    }

    public function update(Package $package, array $data)
    {
        $package->update($data);
        return $package;
    }

    public function delete(Package $package)
    {
        $package->delete();
    }
}