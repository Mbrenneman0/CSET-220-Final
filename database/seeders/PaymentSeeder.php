<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\Payment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach(Patient::all() as $patient){
            if((bool)random_int(0,1)){
                //user did not make any payments
                continue;
            }
            $paid_full = (random_int(0 , 100) > 70); //weighted 30%
            $balance = $patient->totalBill();
            $remaining = round(
                $paid_full ? $balance : max(1, $balance * random_int(1,99)/100),
                2
            );
            $num_payments = random_int(1,min(10, (int) floor($remaining)));
            for($payments_left = $num_payments; $payments_left > 0; $payments_left--)
                {
                    if($payments_left == 1)
                        {
                            $payment = $remaining;
                        }
                    else
                        {
                            $max_payment = $remaining - ($payments_left - 1);
                            $payment = max(
                                1,
                                min(
                                    (floor($remaining)/($payments_left)) * (random_int(0, 150)/100),
                                    $max_payment
                                )
                            );
                        }
                    $payment = round($payment, 2);
                    Payment::factory()
                        ->for($patient)
                        ->withDateRange($patient->admission_date, now())
                        ->withAmount($payment)->create();
                    $remaining -= $payment;
                }
            
        }
    }
}
