<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'General Consultation',
                'Specialist Consultation',
                'Blood Test',
                'X-Ray',
                'Ultrasound',
                'CT Scan',
                'MRI Scan',
                'Surgery - Minor',
                'Surgery - Major',
                'Pharmacy - Prescription',
                'Vaccination',
                'Dental Checkup',
                'Eye Examination',
                'Physiotherapy Session',
                'Maternity Care',
                'Emergency Room Visit',
                'Laboratory Test',
                'ECG/EKG',
                'Ambulance Service',
                'Hospital Admission - Per Day',
            ]),
            'price' => fake()->randomFloat(2, 5000, 500000),
        ];
    }
}
