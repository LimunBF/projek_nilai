<?php

namespace App\Services;

// Kita tambahkan 'use' untuk Google Client dan Service
use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Illuminate\Http\UploadedFile;

class GoogleDriveService
{
    /**
     * @var \Google\Service\Drive $service
     * Ini adalah mesin API Google Drive
     */
    protected $service;

    public function __construct()
    {
        // 1. Buat Google Client baru
        $client = new Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        
        // 2. Ambil Refresh Token dari .env
        $refreshToken = env('GOOGLE_DRIVE_REFRESH_TOKEN');

        // 3. Langsung gunakan token itu untuk mendapatkan Access Token baru
        $client->fetchAccessTokenWithRefreshToken($refreshToken);

        // 3. Buat service Google Drive yang siap dipakai
        $this->service = new Drive($client);
    }

    /**
     * Membuat folder baru di Google Drive dan mengembalikan ID folder tersebut.
     * (Fungsi ini sudah benar, tidak perlu diubah)
     *
     * @param string $folderName Nama folder yang akan dibuat
     * @return string ID dari folder yang baru dibuat
     */
    public function createFolder(string $folderName): string
    {
        $fileMetadata = new DriveFile([
            'name' => $folderName,
            'mimeType' => 'application/vnd.google-apps.folder'
        ]);

        $rootFolderId = env('GOOGLE_DRIVE_ROOT_FOLDER_ID');
        if ($rootFolderId) {
            $fileMetadata->setParents([$rootFolderId]);
        }

        $folder = $this->service->files->create($fileMetadata, [
            'fields' => 'id'
        ]);

        return $folder->id;
    }

    /**
     * Meng-upload file ke folder tertentu di Google Drive dan mengembalikan ID file-nya.
     * (Fungsi ini sudah benar, tidak perlu diubah)
     *
     * @param UploadedFile $file File yang di-upload (dari form)
     * @param string $folderId ID folder GDrive tempat menyimpan file
     * @return string ID dari file yang baru di-upload
     */
    public function uploadFile(UploadedFile $file, string $folderId): string
    {
        $fileMetadata = new DriveFile([
            'name' => $file->getClientOriginalName(),
            'parents' => [$folderId]
        ]);

        $content = file_get_contents($file->getRealPath());

        $newFile = $this->service->files->create($fileMetadata, [
            'data' => $content,
            'mimeType' => $file->getClientMimeType(),
            'uploadType' => 'multipart',
            'fields' => 'id'
        ]);

        return $newFile->id;
    }
}