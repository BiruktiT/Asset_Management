<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department;
use App\Models\Category;
use App\Models\Asset;
use App\Models\Assignment;
use App\Models\Maintenance;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@jimma.edu.et',
            'password' => bcrypt('password'),
        ]);

        // Create staff user
        User::create([
            'name' => 'John Doe',
            'email' => 'staff@jimma.edu.et',
            'password' => bcrypt('password'),
        ]);

        // Create departments
        $departments = [
            ['name' => 'Computer Science', 'description' => 'Computer Science Department'],
            ['name' => 'Electrical Engineering', 'description' => 'Electrical Engineering Department'],
            ['name' => 'Mechanical Engineering', 'description' => 'Mechanical Engineering Department'],
            ['name' => 'Civil Engineering', 'description' => 'Civil Engineering Department'],
            ['name' => 'Administration', 'description' => 'University Administration'],
            ['name' => 'Library', 'description' => 'University Library'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        // Create categories
        $categories = [
            ['name' => 'Computers', 'description' => 'Desktop and laptop computers'],
            ['name' => 'Printers', 'description' => 'Printers and scanners'],
            ['name' => 'Networking', 'description' => 'Network equipment'],
            ['name' => 'Furniture', 'description' => 'Office furniture'],
            ['name' => 'Lab Equipment', 'description' => 'Laboratory equipment'],
            ['name' => 'Projectors', 'description' => 'Projectors and displays'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create sample assets
        $assets = [
            [
                'asset_tag' => 'JU-CS-001',
                'name' => 'Dell Desktop Computer',
                'description' => 'Dell Optiplex 3070, Intel i5, 8GB RAM, 256GB SSD',
                'category_id' => 1,
                'department_id' => 1,
                'model' => 'Optiplex 3070',
                'serial_number' => 'SN123456',
                'purchase_price' => 45000,
                'purchase_date' => '2023-01-15',
                'status' => 'available',
            ],
            [
                'asset_tag' => 'JU-CS-002',
                'name' => 'HP Laser Printer',
                'description' => 'HP LaserJet Pro M404dn',
                'category_id' => 2,
                'department_id' => 1,
                'model' => 'LaserJet Pro M404dn',
                'serial_number' => 'SN789012',
                'purchase_price' => 25000,
                'purchase_date' => '2023-02-20',
                'status' => 'available',
            ],
            [
                'asset_tag' => 'JU-EE-001',
                'name' => 'Oscilloscope',
                'description' => 'Digital Storage Oscilloscope, 100MHz',
                'category_id' => 5,
                'department_id' => 2,
                'model' => 'DSO-X 2002A',
                'serial_number' => 'SN789012',
                'purchase_price' => 120000,
                'purchase_date' => '2023-02-20',
                'status' => 'available',
            ],
            [
                'asset_tag' => 'JU-ME-001',
                'name' => '3D Printer',
                'description' => 'Creality Ender 3 Pro 3D Printer',
                'category_id' => 5,
                'department_id' => 3,
                'model' => 'Ender 3 Pro',
                'serial_number' => 'SN345678',
                'purchase_price' => 35000,
                'purchase_date' => '2023-03-10',
                'status' => 'assigned',
            ],
            [
                'asset_tag' => 'JU-ADM-001',
                'name' => 'Conference Table',
                'description' => 'Large wooden conference table',
                'category_id' => 4,
                'department_id' => 5,
                'model' => 'Executive-200',
                'serial_number' => 'SN901234',
                'purchase_price' => 75000,
                'purchase_date' => '2023-01-05',
                'status' => 'available',
            ],
        ];

        foreach ($assets as $asset) {
            Asset::create($asset);
        }

        // Create sample assignments
        $assignments = [
            [
                'asset_id' => 4,
                'user_id' => 2,
                'assigned_date' => '2023-04-01',
                'notes' => 'Assigned for research project',
            ],
        ];

        foreach ($assignments as $assignment) {
            Assignment::create($assignment);
        }

        // Create sample maintenance records
        $maintenances = [
            [
                'asset_id' => 2,
                'description' => 'Routine maintenance and toner replacement',
                'scheduled_date' => '2023-05-15',
                'status' => 'scheduled',
                'cost' => 5000,
                'notes' => 'Scheduled maintenance',
            ],
        ];

        foreach ($maintenances as $maintenance) {
            Maintenance::create($maintenance);
        }
    }
}