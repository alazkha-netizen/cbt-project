<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\RoomImage;
use App\Models\Facility;
use App\Models\Booking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users
        $admin = User::create([
            'name' => 'Administrator Wikrama',
            'email' => 'admin@wikrama.sch.id',
            'phone' => '081234567890',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'phone' => '08123456789',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);

        $user2 = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@gmail.com',
            'phone' => '08987654321',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);

        // 2. Facilities
        $facilitiesData = [
            ['name' => 'WiFi', 'icon' => 'fa-wifi', 'description' => 'Akses internet cepat nirkabel gratis di seluruh area kamar'],
            ['name' => 'AC', 'icon' => 'fa-snowflake', 'description' => 'Pendingin ruangan dengan pengatur suhu mandiri'],
            ['name' => 'TV', 'icon' => 'fa-tv', 'description' => 'Smart LED TV 43 inch dengan siaran kabel & streaming'],
            ['name' => 'Kulkas Mini', 'icon' => 'fa-box', 'description' => 'Kulkas pendingin minuman & makanan ringan'],
            ['name' => 'Balkon', 'icon' => 'fa-door-open', 'description' => 'Balkon pribadi dengan pemandangan kota atau taman'],
            ['name' => 'Bathtub', 'icon' => 'fa-bath', 'description' => 'Bak mandi air hangat dengan amenities premium'],
            ['name' => 'Sarapan Gratis', 'icon' => 'fa-utensils', 'description' => 'Buffet sarapan pagi untuk 2 orang'],
            ['name' => 'Safe Deposit', 'icon' => 'fa-vault', 'description' => 'Brankas keamanan elektronik'],
        ];

        $facilityModels = [];
        foreach ($facilitiesData as $item) {
            $facilityModels[$item['name']] = Facility::create($item);
        }

        // 3. Room Types
        $standardType = RoomType::create([
            'name' => 'Standard',
            'description' => 'Kamar modern berukuran 22 m² yang nyaman dan fungsional, ideal untuk solo traveler maupun pasangan.',
            'price_per_night' => 350000,
            'capacity' => 2,
        ]);

        $deluxeType = RoomType::create([
            'name' => 'Deluxe',
            'description' => 'Kamar elegan berukuran 32 m² dengan sentuhan interior mewah, ranjang King size, dan sofa santai.',
            'price_per_night' => 550000,
            'capacity' => 2,
        ]);

        $familyType = RoomType::create([
            'name' => 'Family',
            'description' => 'Kamar keluarga berukuran 42 m² dengan 2 ranjang Queen size dan ruang santai ekstra.',
            'price_per_night' => 850000,
            'capacity' => 4,
        ]);

        $suiteType = RoomType::create([
            'name' => 'Suite',
            'description' => 'Kamar prestisius berukuran 60-75 m² dengan living room terpisah, pemandangan kota terbaik, dan layanan VIP.',
            'price_per_night' => 1250000,
            'capacity' => 4,
        ]);

        // 4. Rooms
        $roomsData = [
            [
                'room_type_id' => $standardType->id,
                'room_number' => '#101',
                'name' => 'Standard Room A',
                'description' => 'Kamar Standard Room A bernuansa cerah dan tenang di lantai 1 dengan tempat tidur Queen nyaman.',
                'floor' => 1,
                'capacity' => 2,
                'size_m2' => 22.00,
                'price_per_night' => 350000,
                'status' => 'Tersedia',
                'facilities' => ['WiFi', 'AC', 'TV'],
                'images' => [
                    'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
                ]
            ],
            [
                'room_type_id' => $standardType->id,
                'room_number' => '#102',
                'name' => 'Standard Room B',
                'description' => 'Kamar Standard Room B dengan twin bed cocok untuk rekan kerja atau sahabat yang bepergian bersama.',
                'floor' => 1,
                'capacity' => 2,
                'size_m2' => 22.00,
                'price_per_night' => 350000,
                'status' => 'Terisi',
                'facilities' => ['WiFi', 'AC', 'TV'],
                'images' => [
                    'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80',
                ]
            ],
            [
                'room_type_id' => $deluxeType->id,
                'room_number' => '#201',
                'name' => 'Deluxe Room A',
                'description' => 'Kamar Deluxe Room A di lantai 2 menyuguhkan suasana hangat dengan perabotan mewah dan sofa bersantai.',
                'floor' => 2,
                'capacity' => 2,
                'size_m2' => 32.00,
                'price_per_night' => 550000,
                'status' => 'Tersedia',
                'facilities' => ['WiFi', 'AC', 'TV', 'Bathtub', 'Sarapan Gratis'],
                'images' => [
                    'https://images.unsplash.com/photo-1591088398332-8a7791972843?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1507652313519-d4e9174996dd?auto=format&fit=crop&w=800&q=80',
                ]
            ],
            [
                'room_type_id' => $deluxeType->id,
                'room_number' => '#202',
                'name' => 'Deluxe Room B',
                'description' => 'Kamar Deluxe Room B dengan jendela besar dan pencahayaan alami yang memukau menghadap kebun hotel.',
                'floor' => 2,
                'capacity' => 2,
                'size_m2' => 32.00,
                'price_per_night' => 550000,
                'status' => 'Tersedia',
                'facilities' => ['WiFi', 'AC', 'TV', 'Kulkas Mini', 'Sarapan Gratis'],
                'images' => [
                    'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
                ]
            ],
            [
                'room_type_id' => $familyType->id,
                'room_number' => '#301',
                'name' => 'Family Room A',
                'description' => 'Kamar Family Room A yang lapang, memiliki 2 ranjang ukuran besar untuk keluarga dengan anak.',
                'floor' => 3,
                'capacity' => 4,
                'size_m2' => 42.00,
                'price_per_night' => 850000,
                'status' => 'Tersedia',
                'facilities' => ['WiFi', 'AC', 'TV', 'Kulkas Mini', 'Sarapan Gratis', 'Safe Deposit'],
                'images' => [
                    'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=800&q=80',
                ]
            ],
            [
                'room_type_id' => $familyType->id,
                'room_number' => '#302',
                'name' => 'Family Room B',
                'description' => 'Kamar Family Room B dengan area bermain mini dan balkon langsung.',
                'floor' => 3,
                'capacity' => 4,
                'size_m2' => 42.00,
                'price_per_night' => 850000,
                'status' => 'Terisi',
                'facilities' => ['WiFi', 'AC', 'TV', 'Balkon', 'Sarapan Gratis'],
                'images' => [
                    'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
                ]
            ],
            [
                'room_type_id' => $suiteType->id,
                'room_number' => '#401',
                'name' => 'Executive Suite',
                'description' => 'Suite eksekutif eksklusif dengan lounge pribadi, kamar mandi marmer, bathtub mewah, dan panorama kota Bogor.',
                'floor' => 4,
                'capacity' => 4,
                'size_m2' => 60.00,
                'price_per_night' => 1250000,
                'status' => 'Tersedia',
                'facilities' => ['WiFi', 'AC', 'TV', 'Bathtub', 'Sarapan Gratis', 'Kulkas Mini', 'Balkon', 'Safe Deposit'],
                'images' => [
                    'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
                ]
            ],
            [
                'room_type_id' => $suiteType->id,
                'room_number' => '#402',
                'name' => 'Presidential Suite',
                'description' => 'Kemewahan tertinggi di Wikrama Hotel, dilengkapi private jacuzzi, dining table, dan butler service 24 jam.',
                'floor' => 4,
                'capacity' => 4,
                'size_m2' => 75.00,
                'price_per_night' => 1750000,
                'status' => 'Tersedia',
                'facilities' => ['WiFi', 'AC', 'TV', 'Bathtub', 'Sarapan Gratis', 'Kulkas Mini', 'Balkon', 'Safe Deposit'],
                'images' => [
                    'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80',
                ]
            ],
        ];

        $createdRooms = [];
        foreach ($roomsData as $rData) {
            $room = Room::create([
                'room_type_id' => $rData['room_type_id'],
                'room_number' => $rData['room_number'],
                'name' => $rData['name'],
                'description' => $rData['description'],
                'floor' => $rData['floor'],
                'capacity' => $rData['capacity'],
                'size_m2' => $rData['size_m2'],
                'price_per_night' => $rData['price_per_night'],
                'status' => $rData['status'],
            ]);

            // attach facilities
            foreach ($rData['facilities'] as $facName) {
                if (isset($facilityModels[$facName])) {
                    $room->facilities()->attach($facilityModels[$facName]->id);
                }
            }

            // attach images
            foreach ($rData['images'] as $idx => $imgUrl) {
                RoomImage::create([
                    'room_id' => $room->id,
                    'image_path' => $imgUrl,
                    'is_primary' => ($idx === 0),
                    'sort_order' => $idx,
                ]);
            }

            $createdRooms[$rData['room_number']] = $room;
        }

        // 5. Initial Bookings
        $deluxeA = $createdRooms['#201'];
        $checkIn = now()->addDays(2)->format('Y-m-d');
        $checkOut = now()->addDays(4)->format('Y-m-d');
        $nights = 2;
        $subtotal = $deluxeA->price_per_night * $nights;
        $tax = $subtotal * 0.10;
        $total = $subtotal + $tax;

        Booking::create([
            'booking_code' => 'WH-2025-1929',
            'user_id' => $user->id,
            'room_id' => $deluxeA->id,
            'guest_name' => $user->name,
            'guest_phone' => $user->phone,
            'guest_count' => 2,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'nights' => $nights,
            'subtotal' => $subtotal,
            'tax_service' => $tax,
            'total_payment' => $total,
            'notes' => 'Tolong siapkan kamar di lantai bebas asap rokok.',
            'status' => 'Pending',
        ]);

        $stdB = $createdRooms['#102'];
        Booking::create([
            'booking_code' => 'WH-2025-1044',
            'user_id' => $user2->id,
            'room_id' => $stdB->id,
            'guest_name' => $user2->name,
            'guest_phone' => $user2->phone,
            'guest_count' => 2,
            'check_in' => now()->subDay()->format('Y-m-d'),
            'check_out' => now()->addDay()->format('Y-m-d'),
            'nights' => 2,
            'subtotal' => $stdB->price_per_night * 2,
            'tax_service' => ($stdB->price_per_night * 2) * 0.10,
            'total_payment' => ($stdB->price_per_night * 2) * 1.10,
            'notes' => 'Early check-in pukul 11 siang jika memungkinkan.',
            'status' => 'Confirmed',
        ]);
    }
}
