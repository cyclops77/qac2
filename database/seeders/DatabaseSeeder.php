<?php

namespace Database\Seeders;

use App\Models\Feature;
use App\Models\FeatureAction;
use App\Models\Module;
use App\Models\TestCase;
use App\Models\TestCaseType;
use App\Models\TestType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        foreach (['UI Testing','Function Testing', 'Negative Testing', 'Hidden Client Side Testing', 'Validity Testing'] as $key => $value) {
            TestType::create([
                'name' => $value,
            ]);
        }

        // Module::create([
        //     'name' => 'Client Management',
        //     'desc' => 'Manajemen data client'
        // ]);
        // Module::create([
        //     'name' => 'Product Management',
        //     'desc' => 'Manajemen data produk'
        // ]);


        // Feature::create([
        //     'module_id' => 1,
        //     'name' => 'Client',
        //     'desc' => 'Manajemen data klien',
        // ]);
        // Feature::create([
        //     'module_id' => 1,
        //     'name' => 'Perusahaan Client',
        //     'desc' => 'Manajemen data perusahaan klien',
        // ]);
        // FeatureAction::create([
        //     'feature_id' => 2,
        //     'name' => 'List / Index',
        //     'desc' => 'Menyajikan data list perusahaan client',
        //     'manual_book' => 'Pengguna dapat mengakses list perusahaan client'
        // ]);
        // FeatureAction::create([
        //     'feature_id' => 2,
        //     'name' => 'Edit',
        //     'desc' => 'Menyajikan & mengubah data detail perusahaan client yang akan di edit',
        //     'manual_book' => 'Pengguna dapat melihat data yang hendak di ubah'            
        // ]);
        


        // FeatureAction::create([
        //     'feature_id' => 1,
        //     'name' => 'List / Index',
        //     'desc' => 'Menyajikan data list client',
        //     'manual_book' => 'Pengguna dapat mengakses list client'
        // ]);
        // FeatureAction::create([
        //     'feature_id' => 1,
        //     'name' => 'Edit',
        //     'desc' => 'Menyajikan & mengubah data detail client yang akan di edit',
        //     'manual_book' => 'Pengguna dapat melihat data yang hendak di ubah'
        // ]);
        // FeatureAction::create([
        //     'feature_id' => 1,
        //     'name' => 'Update',
        //     'desc' => 'Mengubah data klien',
        //     'shown_data' => 0,
        //     'manual_book' => 'Pengguna dapat mengubah semua entitas atau input yang tersedia dalam form edit (Khusus field yang dapat diubah)'
        // ]);
        // FeatureAction::create([
        //     'feature_id' => 1,
        //     'name' => 'Create',
        //     'desc' => 'Menyajikan form untuk membuat data client sesuai dengan inputan baik itu bersifat required atau non required',
        //     'manual_book' => 'Pengguna dapat membuat data client'
        // ]);
        // FeatureAction::create([
        //     'feature_id' => 1,
        //     'name' => 'Store',
        //     'desc' => 'Menyimpan data client ke dalam database yang kemudian dapat tampil pada list data client',
        //     'shown_data' => 0,
        //     'manual_book' => 'Pengguna dapat membuat data client dan menyimpannya sehingga dapat tampil ke data list client'
        // ]);

        // TestCase::create([
        //     'id' => 1,
        //     'feature_action_id' => 1,
        //     'precondition' => 'Data list client sebelumnya sudah ada',
        //     'steps' => 'Membuka fitur dari sidebar yaitu <b>CLIENT</b>',
        //     'test_data' => 'All data client',
        //     'expected_result' => 'Menampilkan data client yang telah ada atau telah terinput sebelumnya',
        //     'actual_result' => 'Menampilkan data client yang telah ada atau telah terinput sebelumnya',
        //     'status' => 'done',
        // ]);
        // TestCaseType::create([
        //     'test_case_id' => 1,
        //     'test_type_id' => 2,
        // ]);

        // TestCase::create([
        //     'id' => 2,            
        //     'feature_action_id' => 1,
        //     'precondition' => 'Data list client sebelumnya sudah ada',
        //     'steps' => 'Membuka fitur dari sidebar yaitu <b>CLIENT</b> kemudian memasukkan keyword kemudian memasukkan 1 keyword yang ADA kemudian yang TIDAK ADA',
        //     'test_data' => 'All data client, keywords input',
        //     'expected_result' => 'Menampilkan data client yang telah ada atau telah terinput sebelumnya dan sesuai dengan keyword yang dimasukan',
        //     'actual_result' => 'Menampilkan data client yang telah ada atau telah terinput sebelumnya dan sesuai dengan keyword yang dimasukan',
        //     'status' => 'done',
        // ]);
        // TestCaseType::create([
        //     'test_case_id' => 2,
        //     'test_type_id' => 2,
        // ]);
        // TestCaseType::create([
        //     'test_case_id' => 2,
        //     'test_type_id' => 3,
        // ]);

        // TestCase::create([
        //     'id' => 3,
        //     'feature_action_id' => 2,
        //     'precondition' => 'Mengubah data client yang sudah ada',
        //     'steps' => 'Membuka fitur dari sidebar yaitu <b>CLIENT</b> kemudian klik edit data',
        //     'test_data' => 'All data client',
        //     'expected_result' => 'Menampilkan data client yang akan di edit',
        //     'actual_result' => 'Menampilkan data client yang akan di edit',
        //     'status' => 'done',
        // ]);
        // TestCaseType::create([
        //     'test_case_id' => 3,
        //     'test_type_id' => 2,
        // ]);
        // TestCaseType::create([
        //     'test_case_id' => 3,
        //     'test_type_id' => 3,
        // ]);

        // TestCase::create([
        //     'id' => 4,
        //     'feature_action_id' => 3,
        //     'precondition' => 'Mengubah semua data client yang sudah diinput sebelumnya',
        //     'steps' => 'Membuka fitur dari sidebar yaitu <b>CLIENT</b> kemudian klik edit data, kemudian isi data client yang lama dengan data client yang baru',
        //     'test_data' => 'All data client',
        //     'expected_result' => 'Menampilkan message berhasil mengubah data client',
        //     'actual_result' => 'Menampilkan message berhasil mengubah data client',
        //     'status' => 'done',
        // ]);
        // TestCaseType::create([
        //     'test_case_id' => 3,
        //     'test_type_id' => 2,
        // ]);
        // TestCaseType::create([
        //     'test_case_id' => 4,
        //     'test_type_id' => 3,
        // ]);

        // TestCase::create([
        //     'id' => 5,
        //     'feature_action_id' => 3,
        //     'precondition' => 'Mengubah semua data client yang sudah diinput sebelumnya dengan inputan kosong pada field yang bersifat required',
        //     'steps' => 'Membuka fitur dari sidebar yaitu <b>CLIENT</b> kemudian klik edit data, kemudian isi data client yang lama dengan data client yang baru dan mengosokngkan beberapa field yang required',
        //     'test_data' => 'All data client',
        //     'expected_result' => 'Silahkan lengkapi field input yang tersedia',
        //     'actual_result' => 'Silahkan lengkapi field input yang tersedia',
        //     'status' => 'done',
        // ]);
        // TestCaseType::create([
        //     'test_case_id' => 3,
        //     'test_type_id' => 2,
        // ]);
        // TestCaseType::create([
        //     'test_case_id' => 4,
        //     'test_type_id' => 3,
        // ]);
    }
}
