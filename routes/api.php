<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\RolePermissionController;
use App\Http\Controllers\Api\v1\UserController;
use App\Http\Controllers\Api\v1\MatpelController;
use App\Http\Controllers\Api\v1\JurusanController;
use App\Http\Controllers\Api\v1\PesertaController;
use App\Http\Controllers\Api\v1\BanksoalController;
use App\Http\Controllers\Api\v1\SoalController;
use App\Http\Controllers\Api\v1\UjianController;
use App\Http\Controllers\Api\v1\DirectoryController;
use App\Http\Controllers\Api\v1\ServerController;
use App\Http\Controllers\Api\v1\SekolahController;
use App\Http\Controllers\Api\v1\HigherController;
use App\Http\Controllers\Api\v1\PusatController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/**
 * @version 1
 * api response for v1
 */

Route::prefix('v1')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('/logout', [AuthController::class, 'logout']);

        Route::get('roles', [RolePermissionController::class, 'getAllRole']);
        Route::get('permissions', [RolePermissionController::class, 'getallPermission']);
        Route::post('role-permission', [RolePermissionController::class, 'getRolePermission']);
        Route::post('set-role-permission', [RolePermissionController::class, 'setRolePermission']);
        Route::post('set-role-user', [RolePermissionController::class, 'setRoleUser']);

        Route::get('user-authenticated', [UserController::class, 'getUserLogin']);
        Route::get('user-lists', [UserController::class, 'userLists']);

        Route::get('matpel/list', [MatpelController::class, 'getAll']);
        Route::apiResource('matpel', MatpelController::class);
        Route::apiResource('jurusans', JurusanController::class);

        Route::apiResource('peserta', PesertaController::class)->except('show', 'update');
        Route::post('peserta/upload', [PesertaController::class, 'import']);

        Route::get('banksoal/get-all', [BanksoalController::class, 'getAll']);
        Route::get('banksoal/active', [BanksoalController::class, 'active']);
        Route::apiResource('banksoal', BanksoalController::class);

        Route::resource('/soal', SoalController::class)->only('show');
        Route::get('soal/banksoal/{id}', [SoalController::class, 'getSoalByBanksoal']);
        Route::get('all-soal/banksoal/{id}', [SoalController::class, 'getSoalByBanksoalAll']);
        Route::get('all-soal/banksoal/analys/{id}', [SoalController::class, 'getSoalByBanksoalAnalys']);
        Route::post('soal/banksoal', [SoalController::class, 'storeSoalBanksoal']);
        Route::post('soal/banksoal/paste', [SoalController::class, 'storeSoalBanksoalPaste']);
        Route::post('soal/banksoal/edit', [SoalController::class, 'updateSoalBanksoal']);
        Route::delete('soal/banksoal/{id}', [SoalController::class, 'destroySoalBanksoal']);

        Route::apiResource('ujian', UjianController::class);
        Route::post('event-ujian', [UjianController::class, 'storeEventUjian']);
        Route::get('event-ujian', [UjianController::class, 'getEventUjian']);
        Route::get('ujian/list', [UjianController::class, 'getAll']);
        Route::post('ujian/set-status', [UjianController::class, 'setStatus']);
        Route::post('ujian/change-token', [UjianController::class, 'changeToken']);
        Route::get('ujian/get-peserta/{id}', [UjianController::class, 'getPeserta']);
        Route::get('ujian/hasil/{id}', [UjianController::class, 'getHasil']);
        Route::post('hasil/filter', [UjianController::class, 'getByFilter']);
        Route::get('ujian/esay/koreksi/{id}', [UjianController::class, 'getEsay']);
        Route::post('ujian/esay/input', [UjianController::class, 'inputEsay']);
        Route::get('ujian/banksoal/{id}', [UjianController::class, 'getByBanksoal']);
        Route::get('ujian/esay/exists', [UjianController::class, 'getExistsEsay']);
        Route::get('ujian/result/sekolah/jadwal/{id}', [UjianController::class, 'getSekolahByJadwal']);
        Route::post('ujian/result/sekolah/hasil', [UjianController::class, 'getHasilByJadwalAndSekolah']);
        Route::post('ujian/result/sekolah/banksoal', [UjianController::class, 'getBanksoalByJadwalAndSekolah']);
        Route::post('ujian/resul/capaian-siswa', [UjianController::class, 'getCapaianSiswa']);
        Route::post('ujian/esay/rujukan', [UjianController::class, 'setRujukan']);

        Route::apiResource('directory', DirectoryController::class);
        Route::post('directory/filemedia', [DirectoryController::class, 'storeFilemedia']);
        Route::post('file/upload', [DirectoryController::class, 'uploadFile']);
        Route::delete('directory/filemedia/{id}', [DirectoryController::class, 'deleteFilemedia']);
        Route::post('upload/file-audio', [DirectoryController::class, 'uploadAudio']);
        Route::get('directory/banksoal/{id}', [DirectoryController::class, 'getDirectoryBanksoal']);

        Route::get('server/list', [ServerController::class, 'getAll']);
        Route::apiResource('server', ServerController::class);
        Route::post('server/changed/{id}', [ServerController::class, 'changeStatus']);
        Route::post('server/reset-serial/{id}', [ServerController::class, 'resetSerial']);

        Route::apiResource('sekolah', SekolahController::class);
        Route::get('all-sekolah', [SekolahController::class, 'allSekolah']);
        Route::get('jurusan', [SekolahController::class, 'allJurusan']);
        Route::get('agama', [SekolahController::class, 'allAgama']);

        /**
         * Higher actions
         * @since 1.0.1
         */
        Route::get('heager/generate/hasil-ujian', [HigherController::class, 'generateHasilUjian']);
        Route::get('heager/generate/anayls', [HigherController::class, 'generateAnalys']);
        Route::get('heager/arsip/jawaban', [HigherController::class, 'arsipJawaban']);
    });
});


/**
 * @version 1
 * api response for v1
 * Response to local server
 */
Route::prefix('v1')->group(function () {
    Route::post('pusat/test-sync', [PusatController::class, 'testSync']);
    Route::post('pusat/register-server', [PusatController::class, 'registerServer']);
    Route::post('pusat/connect', [PusatController::class, 'connect']);
    Route::post('pusat/upload-hasil', [PusatController::class, 'uploadHasil']);
    Route::post('pusat/cbt-sync', [PusatController::class, 'cbtSync']);
});