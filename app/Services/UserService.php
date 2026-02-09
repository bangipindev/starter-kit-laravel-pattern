<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Traits\JsonResponse;

class UserService
{
    use JsonResponse;
    protected $repo;
    protected $permissionrepo;

    public function __construct()
    {
        $this->repo                 =   new UserRepository();
    }

    public function template()
    {
        try {

            $data = [];
            return $this->sendResponseSuccess($data, 'successfully');
        } catch (ValidationException $e) {

            return $this->sendResponseFailure([], 'Validasi Gagal: ' . $e->getMessage());
        } catch (QueryException $e) {

            return $this->sendResponseFailure([], 'Terjadi kesalahan pada database: ' . $e->getMessage());
        } catch (\Exception $e) {

            return $this->sendResponseFailure([], 'Terjadi kesalahan internal: ' . $e->getMessage());
        }
    }

    public function user_store($request)
    {
        try {
            $input      =   $request->all();
            $validator  =   Validator::make($input, [
                "nama"              =>  'required|string',
                "email"             =>  'required|email',
                "password"          =>  'required',
                "role"              =>  'required|in:superadmin,admin',
                "subsidiary"        =>  'required'
            ]);

            if ($validator->fails()) {
                return $this->sendResponseFailure([], $validator->errors()->first());
            }

            $user                   =   $this->repo->objectUser();
            $user->name             =   $request->nama;
            $user->email            =   $request->email;
            $user->company_id       =   $request->subsidiary;
            $user->password         =   Hash::make($request->password);
            $user->account_role     =   $request->role;
            $user->account_type     =   1;
            $user->status           =   1;
            $user->status_integrasi =   0;
            $user->save();

            return $this->sendResponseSuccess($user, 'Tambah user berhasil');
        } catch (ValidationException $e) {

            return $this->sendResponseFailure([], 'Validasi Gagal: ' . $e->getMessage());
        } catch (QueryException $e) {

            return $this->sendResponseFailure([], 'Terjadi kesalahan pada database: ' . $e->getMessage());
        } catch (\Exception $e) {

            return $this->sendResponseFailure([], 'Terjadi kesalahan internal: ' . $e->getMessage());
        }
    }

    public function save_permission_users($request)
    {
        try {

            $user                   =   $this->permissionrepo->objectPermission();
            $user->id               =   $request->id;
            $user->function_name    =   $request->function;
            $user->function_desc    =   $request->nama;
            $user->status           =   1;
            $user->status_integrasi =   0;

            $user->save();

            return $this->sendResponseSuccess($user, 'Tambah Permission berhasil');
        } catch (ValidationException $e) {

            return $this->sendResponseFailure([], 'Validasi Gagal: ' . $e->getMessage());
        } catch (QueryException $e) {

            return $this->sendResponseFailure([], 'Terjadi kesalahan pada database: ' . $e->getMessage());
        } catch (\Exception $e) {

            return $this->sendResponseFailure([], 'Terjadi kesalahan internal: ' . $e->getMessage());
        }
    }

    public function update_user($request)
    {
        try {
            $input          =   $request->all();
            $validator      =   Validator::make($input, [
                "x_code"            =>  ['required', Rule::exists('users', 'id')],
                "nama"              =>  'required|string',
                "email"             =>  'required|email',
                "role"              =>  'required'
            ]);

            if ($validator->fails()) {
                return $this->sendResponseFailure([], $validator->errors()->first());
            }

            $user                           =   $this->repo->findById($request->x_code);
            $user->name                     =   $request->nama;
            $user->email                    =   $request->email;
            $user->password                 =   $request->password ? Hash::make($request->password) : $user->password;
            $user->account_role             =   $request->role;
            $user->netsuite_internal_id     =   $request->netsuite_internal_id;
            $user->company_id               =   $request->subsidiary;
            $user->account_type             =   1;
            $user->save();

            return $this->sendResponseSuccess($user, 'Ubah user berhasil');
        } catch (ValidationException $e) {

            return $this->sendResponseFailure([], 'Validasi Gagal: ' . $e->getMessage());
        } catch (QueryException $e) {

            return $this->sendResponseFailure([], 'Terjadi kesalahan pada query database: ' . $e->getMessage());
        } catch (\Exception $e) {

            return $this->sendResponseFailure([], 'Terjadi kesalahan internal: ' . $e->getMessage());
        }
    }
}
