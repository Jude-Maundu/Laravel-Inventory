<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Laptop Dell XPS',
                'category' => 'Equipment',
                'status' => 'Available',
                'location' => 'Warehouse',
                'assigned_to' => null,
                'assigned_by' => null,
                'last_updated_by' => 'admin',
                'last_updated_at' => now(),
                'notes' => 'Brand new laptop'
            ],
            [
                'name' => 'Power Tool Set',
                'category' => 'Tool',
                'status' => 'Assigned',
                'location' => 'Site A',
                'assigned_to' => 'User1',
                'assigned_by' => 'Manager',
                'last_updated_by' => 'Manager',
                'last_updated_at' => now(),
                'notes' => 'For construction project'
            ],
            [
                'name' => 'Projector',
                'category' => 'Equipment',
                'status' => 'In Use',
                'location' => 'Site B',
                'assigned_to' => 'User2',
                'assigned_by' => 'Manager',
                'last_updated_by' => 'User2',
                'last_updated_at' => now(),
                'notes' => 'Conference room'
            ],
            [
                'name' => 'Drill Machine',
                'category' => 'Tool',
                'status' => 'Damaged',
                'location' => 'Warehouse',
                'assigned_to' => null,
                'assigned_by' => null,
                'last_updated_by' => 'Staff',
                'last_updated_at' => now(),
                'notes' => 'Broken handle'
            ],
            [
                'name' => 'Server Rack',
                'category' => 'Equipment',
                'status' => 'Under Repair',
                'location' => 'Warehouse',
                'assigned_to' => null,
                'assigned_by' => null,
                'last_updated_by' => 'Admin',
                'last_updated_at' => now(),
                'notes' => 'Hardware issue'
            ],
            [
                'name' => 'Monitor HP',
                'category' => 'Equipment',
                'status' => 'Available',
                'location' => 'Warehouse',
                'assigned_to' => null,
                'assigned_by' => null,
                'last_updated_by' => 'admin',
                'last_updated_at' => now(),
                'notes' => '24 inch monitor'
            ],
            [
                'name' => 'Table Saw',
                'category' => 'Tool',
                'status' => 'Under Inspection',
                'location' => 'Site A',
                'assigned_to' => 'User3',
                'assigned_by' => 'Manager',
                'last_updated_by' => 'Staff',
                'last_updated_at' => now(),
                'notes' => 'Safety check'
            ],
            [
                'name' => 'Printer Canon',
                'category' => 'Equipment',
                'status' => 'Cleaning',
                'location' => 'Warehouse',
                'assigned_to' => null,
                'assigned_by' => null,
                'last_updated_by' => 'Staff',
                'last_updated_at' => now(),
                'notes' => 'Maintenance'
            ],
            [
                'name' => 'Impact Wrench',
                'category' => 'Tool',
                'status' => 'Repaired',
                'location' => 'Warehouse',
                'assigned_to' => null,
                'assigned_by' => null,
                'last_updated_by' => 'Admin',
                'last_updated_at' => now(),
                'notes' => 'Fixed and tested'
            ],
            [
                'name' => 'Air Compressor',
                'category' => 'Equipment',
                'status' => 'Irreparable',
                'location' => 'Warehouse',
                'assigned_to' => null,
                'assigned_by' => null,
                'last_updated_by' => 'Admin',
                'last_updated_at' => now(),
                'notes' => 'Beyond repair'
            ]
        ];

        \DB::table('items')->insert($items);
    }
}