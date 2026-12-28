<?php

use App\Filters\AuthFilter;
use App\Filters\RoleFilter;
use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class AccountAccessTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
        $db = db_connect();
        $db->query('CREATE TABLE IF NOT EXISTS db_users (id INTEGER PRIMARY KEY AUTOINCREMENT, nama TEXT, username TEXT UNIQUE, password TEXT, role TEXT, is_active INTEGER, created_at TEXT, updated_at TEXT)');
        $db->table('users')->emptyTable();
        session()->set(['is_logged_in' => true, 'user_id' => 1, 'role' => 'admin']);
        (new UserModel())->insert(['id' => 1, 'nama' => 'Admin', 'username' => 'admin_test', 'password' => password_hash('initial-password', PASSWORD_DEFAULT), 'role' => 'admin', 'is_active' => 1]);
        session()->set('user_id', (new UserModel())->where('username', 'admin_test')->first()['id']);
    }

    private function submit(string $path, array $data = [])
    {
        $data[csrf_token()] = csrf_hash();
        return $this->withSession(session()->get())->post($path, $data);
    }

    public function testStaffIsForbidden(): void
    {
        session()->set('role', 'staff');
        $response = (new RoleFilter())->before(service('request'), ['admin']);
        $this->assertSame(403, $response->getStatusCode());
    }

    public function testDisabledAccountLosesAccess(): void
    {
        (new UserModel())->update(session()->get('user_id'), ['is_active' => 0]);
        $response = (new AuthFilter())->before(service('request'));
        $this->assertSame(302, $response->getStatusCode());
        $this->assertFalse((bool) session()->get('is_logged_in'));
    }

    public function testRoleRefreshesFromDatabase(): void
    {
        (new UserModel())->update(session()->get('user_id'), ['role' => 'staff']);
        (new AuthFilter())->before(service('request'));
        $this->assertSame('staff', session()->get('role'));
    }

    public function testCreateUpdateAndDeleteAccount(): void
    {
        $data = ['nama' => 'Test Staff', 'username' => 'staff_test', 'role' => 'staff', 'is_active' => '1', 'password' => 'new-password', 'password_confirm' => 'new-password'];
        $this->submit('akun/store', $data)->assertRedirectTo(site_url('akun'));
        $model = new UserModel();
        $user = $model->where('username', 'staff_test')->first();
        $this->assertNotNull($user);
        $this->assertTrue(password_verify('new-password', $user['password']));
        $data['password'] = $data['password_confirm'] = '';
        $data['nama'] = 'Updated Staff';
        $this->submit('akun/update/' . $user['id'], $data)->assertRedirectTo(site_url('akun'));
        $this->assertSame($user['password'], $model->find($user['id'])['password']);
        $data['password'] = $data['password_confirm'] = 'replacement-password';
        $this->submit('akun/update/' . $user['id'], $data)->assertRedirectTo(site_url('akun'));
        $this->assertTrue(password_verify('replacement-password', $model->find($user['id'])['password']));
        $this->submit('akun/delete/' . $user['id'])->assertRedirectTo(site_url('akun'));
        $this->assertNull($model->find($user['id']));
    }

    public function testStaffCannotAccessAccountRoutes(): void
    {
        (new UserModel())->update(session()->get('user_id'), ['role' => 'staff']);
        foreach (['akun', 'akun/create', 'akun/edit/1'] as $path) {
            $this->withSession(session()->get())->get($path)->assertStatus(403);
        }
        foreach (['akun/store', 'akun/update/1', 'akun/delete/1'] as $path) {
            $this->submit($path)->assertStatus(403);
        }
    }

    public function testMismatchedPasswordDoesNotCreateAccount(): void
    {
        $this->submit('akun/store', ['nama' => 'Invalid', 'username' => 'invalid_test', 'role' => 'staff', 'is_active' => '1', 'password' => 'test-password', 'password_confirm' => 'different-password'])
            ->assertRedirectTo(site_url('akun/create'));
        $this->assertNull((new UserModel())->where('username', 'invalid_test')->first());
    }

    public function testCannotDeleteOwnAccount(): void
    {
        $id = session()->get('user_id');
        $this->submit('akun/delete/' . $id)->assertRedirectTo(site_url('akun'));
        $this->assertNotNull((new UserModel())->find($id));
    }
}
