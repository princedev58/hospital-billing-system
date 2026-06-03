<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Patient;
use App\Models\Service;
use App\Models\Bill;
use App\Models\BillDetail;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@hospital.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);

        // Create sample services (Rwanda-specific pricing in RWF)
        $services = [
            ['name' => 'General Consultation', 'price' => 10000],
            ['name' => 'Specialist Consultation', 'price' => 25000],
            ['name' => 'Blood Test - Complete Blood Count', 'price' => 5000],
            ['name' => 'Blood Test - Malaria', 'price' => 3000],
            ['name' => 'Blood Test - Typhoid', 'price' => 4000],
            ['name' => 'X-Ray - Chest', 'price' => 15000],
            ['name' => 'X-Ray - Limb', 'price' => 12000],
            ['name' => 'Ultrasound - Abdominal', 'price' => 30000],
            ['name' => 'Ultrasound - Pelvic', 'price' => 35000],
            ['name' => 'CT Scan - Head', 'price' => 80000],
            ['name' => 'CT Scan - Body', 'price' => 120000],
            ['name' => 'MRI Scan', 'price' => 200000],
            ['name' => 'ECG/EKG', 'price' => 15000],
            ['name' => 'Vaccination - Routine', 'price' => 8000],
            ['name' => 'Dental Checkup & Cleaning', 'price' => 20000],
            ['name' => 'Eye Examination', 'price' => 15000],
            ['name' => 'Physiotherapy Session', 'price' => 15000],
            ['name' => 'Maternity - Normal Delivery', 'price' => 150000],
            ['name' => 'Maternity - C-Section', 'price' => 350000],
            ['name' => 'Emergency Room Visit', 'price' => 50000],
            ['name' => 'Ambulance Service', 'price' => 50000],
            ['name' => 'Hospital Admission - Per Day', 'price' => 75000],
            ['name' => 'Pharmacy - Prescription Filling', 'price' => 5000],
            ['name' => 'Laboratory - Urinalysis', 'price' => 4000],
            ['name' => 'Laboratory - Stool Analysis', 'price' => 5000],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        // Create sample patients (Rwandan names)
        $patients = [
            ['name' => 'Jean Pierre Habimana', 'phone' => '+250788100001'],
            ['name' => 'Alice Mukamana', 'phone' => '+250788100002'],
            ['name' => 'Patrick Niyonzima', 'phone' => '+250788100003'],
            ['name' => 'Grace Uwimana', 'phone' => '+250788100004'],
            ['name' => 'Eric Bizimana', 'phone' => '+250788100005'],
            ['name' => 'Diane Nyiransabimana', 'phone' => '+250788100006'],
            ['name' => 'Samuel Mugisha', 'phone' => '+250788100007'],
            ['name' => 'Jeannette Mukeshimana', 'phone' => '+250788100008'],
            ['name' => 'David Nshimiye', 'phone' => '+250788100009'],
            ['name' => 'Olivier Ndayisaba', 'phone' => '+250788100010'],
            ['name' => 'Chantal Ingabire', 'phone' => '+250788100011'],
            ['name' => 'Emmanuel Rwema', 'phone' => '+250788100012'],
        ];

        foreach ($patients as $patient) {
            Patient::create($patient);
        }

        // Create sample bills with details and payments
        $allPatients = Patient::all();
        $allServices = Service::all();
        $faker = \Faker\Factory::create();

        foreach ($allPatients->take(8) as $patient) {
            $numServices = rand(1, 4);
            $selectedServices = $allServices->random($numServices);

            $bill = Bill::create([
                'patient_id' => $patient->id,
                'date' => $faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
                'invoice_number' => Bill::generateInvoiceNumber(),
                'notes' => rand(0, 1) ? 'Routine visit' : null,
            ]);

            $totalAmount = 0;

            foreach ($selectedServices as $service) {
                $quantity = rand(1, 3);
                $total = $service->price * $quantity;
                $totalAmount += $total;

                BillDetail::create([
                    'bill_id' => $bill->id,
                    'service_id' => $service->id,
                    'quantity' => $quantity,
                    'price' => $service->price,
                    'total' => $total,
                ]);
            }

            $bill->update([
                'total_amount' => $totalAmount,
            ]);

            // Add payments to some bills
            if (rand(0, 1)) {
                $paidAmount = rand(0, 1) ? $totalAmount : ($totalAmount * 0.5);

                Payment::create([
                    'bill_id' => $bill->id,
                    'amount' => $paidAmount,
                    'payment_date' => $bill->date,
                    'payment_method' => $faker->randomElement(['cash', 'mobile_money', 'bank_transfer', 'insurance']),
                    'reference_number' => 'PAY-' . str_pad($bill->id, 6, '0', STR_PAD_LEFT),
                ]);

                if ($paidAmount >= $totalAmount) {
                    $bill->update(['payment_status' => 'paid']);
                } else {
                    $bill->update(['payment_status' => 'partial']);
                }
            }
        }
    }
}
