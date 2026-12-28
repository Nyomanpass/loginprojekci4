<?php

use App\Models\BarangModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class BarangTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh = true;

    private function loginAs(string $role): self
    {
        return $this->withSession(['is_logged_in' => true, 'role' => $role, 'nama' => 'Test User']);
    }

    private function submit(string $path, array $data = [])
    {
        $security = service('security');
        return $this->withHeaders([$security->getHeaderName() => $security->getHash()])->post($path, $data);
    }

    private function item(): array
    {
        return ['kode' => 'BRG-TEST', 'nama' => 'Barang Test', 'stok' => '5', 'satuan' => 'pcs', 'harga' => '12000.50', 'keterangan' => 'Catatan'];
    }

    public function testAdminCanCreateUpdateDelete(): void
    {
        $this->loginAs('admin')->get('barang/create')->assertOK();
        $this->submit('barang/store', $this->item())->assertRedirectTo(site_url('barang'));
        $model = new BarangModel();
        $row = $model->first();
        $this->assertSame('Barang Test', $row['nama']);
        $this->get('barang/edit/' . $row['id'])->assertOK();
        $data = $this->item();
        $data['nama'] = 'Barang Diubah';
        $this->submit('barang/update/' . $row['id'], $data)->assertRedirectTo(site_url('barang'));
        $this->assertSame('Barang Diubah', $model->find($row['id'])['nama']);
        $this->submit('barang/delete/' . $row['id'])->assertRedirectTo(site_url('barang'));
        $this->assertNull($model->find($row['id']));
    }

    public function testStaffCanOnlyReadEvenUsingDirectRequests(): void
    {
        $model = new BarangModel();
        $id = $model->insert($this->item());
        $page = $this->loginAs('staff')->get('barang');
        $page->assertOK();
        $page->assertSee('Barang Test');
        $page->assertDontSee('Tambah Barang');
        $page->assertDontSee('Hapus');
        $this->get('barang/create')->assertStatus(403);
        $this->get('barang/edit/' . $id)->assertStatus(403);
        $this->submit('barang/store', $this->item())->assertStatus(403);
        $this->submit('barang/update/' . $id, ['nama' => 'Dilarang'])->assertStatus(403);
        $this->submit('barang/delete/' . $id)->assertStatus(403);
        $this->assertSame('Barang Test', $model->find($id)['nama']);
        $this->assertSame(1, $model->countAllResults());
    }

    public function testGuestAndUnknownRolesCannotRead(): void
    {
        $this->get('barang')->assertRedirectTo(site_url('login'));
        $this->loginAs('other')->get('barang')->assertStatus(403);
    }

    public function testInvalidAndDuplicateDataAreRejected(): void
    {
        $this->loginAs('admin');
        $data = $this->item();
        $data['stok'] = '-1';
        $this->submit('barang/store', $data)->assertRedirectTo(site_url('barang/create'));
        $model = new BarangModel();
        $this->assertSame(0, $model->countAllResults());
        $model->insert($this->item());
        $this->submit('barang/store', $this->item())->assertRedirectTo(site_url('barang/create'));
        $this->assertSame(1, $model->countAllResults());
    }

    public function testMissingBarangReturns404(): void
    {
        $this->loginAs('admin');
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->get('barang/edit/99999');
    }
}
