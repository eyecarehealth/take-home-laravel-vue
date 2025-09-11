<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Package;
use App\Models\Exam;

class PackageTest extends TestCase
{
    public function test_package_can_be_created_with_required_fields()
    {
        $packageData = [
            'name' => 'Pacote Glaucoma',
            'observations' => 'Conjunto de exames para glaucoma'
        ];

        $package = new Package($packageData);

        $this->assertEquals('Pacote Glaucoma', $package->name);
        $this->assertEquals('Conjunto de exames para glaucoma', $package->observations);
    }

    public function test_package_observations_can_be_null()
    {
        $packageData = [
            'name' => 'Teste',
            'observations' => null
        ];

        $package = new Package($packageData);
        
        $this->assertNull($package->observations);
    }

    public function test_package_belongs_to_many_exams()
    {
        $package = new Package();
        
        $this->assertInstanceOf(
            \Illuminate\Database\Eloquent\Relations\BelongsToMany::class,
            $package->exams()
        );
    }

    public function test_package_fillable_attributes()
    {
        $package = new Package();
        
        $expected = ['name', 'observations'];
        
        $this->assertEquals($expected, $package->getFillable());
    }
}