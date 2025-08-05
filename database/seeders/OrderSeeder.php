<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing orders
        DB::table('orders')->truncate();

        $faker = Faker::create();

        $orderTypes = ['Learning Workshops', 'Ongoing Classes', 'Custom Enrollments', 'Assessment Tests', 'Coding Challenges'];
        $paymentStatuses = ['Paid', 'Failed', 'Pending'];

        // Indian names array
        $indianNames = [
            'Arjun Sharma', 'Priya Patel', 'Rahul Kumar', 'Sneha Gupta', 'Amit Singh',
            'Kavya Reddy', 'Vikash Yadav', 'Pooja Agarwal', 'Rohan Joshi', 'Anita Verma',
            'Sanjay Mehta', 'Ritu Kapoor', 'Ajay Pandey', 'Neha Tiwari', 'Deepak Mishra',
            'Shweta Jain', 'Manish Chandra', 'Divya Rao', 'Suresh Nair', 'Meera Iyer',
            'Rajesh Kulkarni', 'Sunita Bhatt', 'Arun Saxena', 'Preeti Malhotra', 'Nitin Shah',
            'Rekha Srivastava', 'Gaurav Bansal', 'Sapna Chopra', 'Harish Thakur', 'Nidhi Goyal',
            'Kiran Desai', 'Manoj Goel', 'Swati Arora', 'Vinod Bhatia', 'Seema Khanna',
            'Rohit Aggarwal', 'Asha Mittal', 'Naveen Singhal', 'Renu Jindal', 'Pankaj Sethi',
            'Kalpana Dixit', 'Sachin Varma', 'Anshika Mishra', 'Mohit Rajput', 'Smita Bakshi',
            'Lalit Sinha', 'Vaishali Dutta', 'Ravi Bajaj', 'Leela Tripathi', 'Sunil Kashyap'
        ];

        for ($i = 0; $i < 50; $i++) {
            $name = $indianNames[$i];
            $firstName = explode(' ', $name)[0];
            $lastName = explode(' ', $name)[1];

            // Create email based on name
            $emailProviders = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com'];
            $emailPrefix = strtolower($firstName . '.' . $lastName);
            $email = $emailPrefix . '@' . $faker->randomElement($emailProviders);

            DB::table('orders')->insert([
                'user_name' => $name,
                'user_email' => $email,
                'amount' => $faker->randomFloat(2, 50, 2000),
                'payment_status' => $faker->randomElement($paymentStatuses),
                'order_type' => $faker->randomElement($orderTypes),
                'gst_included' => $faker->boolean,
                'created_at' => $faker->dateTimeBetween('-30 days', 'now'),
                'updated_at' => now(),
            ]);
        }
    }
}
