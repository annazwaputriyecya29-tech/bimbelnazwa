<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\SiswaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_it_can_create_update_and_delete_a_student(): void
    {
        $data = $this->validStudentData();

        $this->post(route('siswa.store'), $data)
            ->assertRedirect(route('siswa.index'));

        $this->assertDatabaseHas('siswas', [
            'nama_siswa' => $data['nama_siswa'],
            'kelas' => $data['kelas'],
        ]);

        $siswa = Siswa::query()->firstOrFail();
        $updatedData = array_replace($data, [
            'nama_siswa' => 'Nama Siswa Diperbarui',
        ]);

        $this->put(route('siswa.update', $siswa), $updatedData)
            ->assertRedirect(route('siswa.index'));

        $this->assertDatabaseHas('siswas', [
            'id' => $siswa->id,
            'nama_siswa' => 'Nama Siswa Diperbarui',
        ]);

        $this->delete(route('siswa.destroy', $siswa))
            ->assertRedirect(route('siswa.index'));

        $this->assertDatabaseMissing('siswas', ['id' => $siswa->id]);
    }

    public function test_student_list_supports_search_and_pagination(): void
    {
        Siswa::factory()->count(12)->create();
        Siswa::factory()->create([
            'nama_siswa' => 'Siswa Contoh Pencarian',
            'nama_orang_tua' => 'Wali Contoh',
        ]);

        $searchResponse = $this->get(route('siswa.index', ['search' => 'Wali Contoh']));
        $searchResponse->assertOk()->assertSee('Siswa Contoh Pencarian');
        $this->assertSame(1, $searchResponse->viewData('siswas')->total());

        $pageResponse = $this->get(route('siswa.index', ['page' => 2]));
        $pageResponse->assertOk();
        $this->assertSame(10, $pageResponse->viewData('siswas')->perPage());
        $this->assertSame(3, $pageResponse->viewData('siswas')->count());
    }

    public function test_student_gender_and_class_must_be_allowed_values(): void
    {
        $data = array_replace($this->validStudentData(), [
            'jenis_kelamin' => 'Tidak diketahui',
            'kelas' => 'Kelas tidak terdaftar',
        ]);

        $this->from(route('siswa.create'))
            ->post(route('siswa.store'), $data)
            ->assertRedirect(route('siswa.create'))
            ->assertSessionHasErrors(['jenis_kelamin', 'kelas']);

        $siswa = Siswa::factory()->create();

        $this->from(route('siswa.edit', $siswa))
            ->put(route('siswa.update', $siswa), $data)
            ->assertRedirect(route('siswa.edit', $siswa))
            ->assertSessionHasErrors(['jenis_kelamin', 'kelas']);

        $this->assertDatabaseCount('siswas', 1);
    }

    public function test_siswa_seeder_adds_sample_data_only_when_table_is_empty(): void
    {
        $this->seed(SiswaSeeder::class);
        $this->assertDatabaseCount('siswas', 10);

        $this->seed(SiswaSeeder::class);
        $this->assertDatabaseCount('siswas', 10);
    }

    /**
     * @return array<string, mixed>
     */
    private function validStudentData(): array
    {
        return [
            'nama_siswa' => 'Siswa Contoh',
            'nama_orang_tua' => 'Orang Tua Contoh',
            'jenis_kelamin' => 'Laki-laki',
            'umur' => 8,
            'kelas' => 'SD Kelas 2',
            'no_hp' => '081234567890',
            'alamat' => 'Jalan Contoh No. 1',
        ];
    }
}
