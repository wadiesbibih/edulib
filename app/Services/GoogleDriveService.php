<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class GoogleDriveService
{
    protected Client $client;
    protected Drive $drive;
    protected string $folderId;

    public function __construct()
    {
        // Validate required configuration
        $this->validateConfiguration();
        
        $this->client = new Client();
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        $this->client->refreshToken(config('services.google.refresh_token'));
        $this->client->setAccessType('offline');
        $this->client->setScopes([Drive::DRIVE]);
        
        $this->drive = new Drive($this->client);
        $this->folderId = config('services.google.drive_folder_id');
    }

    /**
     * Validate that all required Google Drive configuration is present
     */
    protected function validateConfiguration(): void
    {
        $requiredConfigs = [
            'services.google.client_id',
            'services.google.client_secret',
            'services.google.refresh_token',
            'services.google.drive_folder_id',
        ];

        foreach ($requiredConfigs as $configKey) {
            $value = config($configKey);
            if (empty($value)) {
                throw new \RuntimeException("Missing required Google Drive configuration: {$configKey}");
            }
        }
    }

    /**
     * Upload a PDF file to Google Drive
     */
    public function uploadPdf(UploadedFile $file, string $fileName): string
    {
        try {
            // Validate file is actually a PDF by checking magic bytes
            $this->validatePdfFile($file);
            
            // Sanitize filename to prevent path traversal
            $safeFileName = $this->sanitizeFileName($fileName);
            
            $fileContent = file_get_contents($file->getRealPath());
            
            if ($fileContent === false) {
                throw new \RuntimeException('Failed to read file content');
            }
            
            $fileMetadata = new Drive\DriveFile([
                'name' => $safeFileName,
                'parents' => [$this->folderId],
                'mimeType' => 'application/pdf'
            ]);

            $file = $this->drive->files->create($fileMetadata, [
                'data' => $fileContent,
                'mimeType' => 'application/pdf',
                'uploadType' => 'multipart',
                'fields' => 'id, webViewLink, webContentLink'
            ]);

            // Make the file publicly accessible
            $this->makeFilePublic($file->id);

            return $file->id;
        } catch (\Google\Service\Exception $e) {
            \Log::error('Google Drive API Error: ' . $e->getMessage());
            throw new \RuntimeException('Failed to upload file to Google Drive: ' . $e->getMessage());
        } catch (\Exception $e) {
            \Log::error('File Upload Error: ' . $e->getMessage());
            throw new \RuntimeException('Failed to upload file: ' . $e->getMessage());
        }
    }

    /**
     * Validate that the file is actually a PDF
     */
    protected function validatePdfFile(UploadedFile $file): void
    {
        $filePath = $file->getRealPath();
        if ($filePath === false || !file_exists($filePath)) {
            throw new \InvalidArgumentException('Invalid file path');
        }

        // Read the first 4 bytes to check for PDF signature (%PDF)
        $handle = fopen($filePath, 'rb');
        if ($handle === false) {
            throw new \InvalidArgumentException('Cannot open file');
        }

        $header = fread($handle, 4);
        fclose($handle);

        if ($header !== '%PDF') {
            throw new \InvalidArgumentException('Invalid PDF file format');
        }
    }

    /**
     * Sanitize filename to prevent path traversal and other attacks
     */
    protected function sanitizeFileName(string $fileName): string
    {
        // Remove any path information
        $fileName = basename($fileName);
        
        // Remove special characters except dots and underscores
        $fileName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
        
        // Prevent hidden files (starting with dot)
        $fileName = ltrim($fileName, '.');
        
        // Limit filename length
        $fileName = substr($fileName, 0, 200);
        
        // Ensure it ends with .pdf
        if (!strtolower(pathinfo($fileName, PATHINFO_EXTENSION)) === 'pdf') {
            $fileName .= '.pdf';
        }

        return $fileName;
    }

    /**
     * Make a file publicly accessible
     */
    protected function makeFilePublic(string $fileId): void
    {
        $permission = new Drive\Permission([
            'type' => 'anyone',
            'role' => 'reader',
        ]);

        $this->drive->permissions->create($fileId, $permission);
    }

    /**
     * Get the public URL for viewing a PDF
     */
    public function getViewUrl(string $fileId): string
    {
        return "https://drive.google.com/file/d/{$fileId}/preview";
    }

    /**
     * Get the direct download URL for a PDF
     */
    public function getDownloadUrl(string $fileId): string
    {
        return "https://drive.google.com/uc?export=download&id={$fileId}";
    }

    /**
     * Delete a file from Google Drive
     */
    public function deleteFile(string $fileId): void
    {
        try {
            $this->drive->files->delete($fileId);
        } catch (\Google\Service\Exception $e) {
            // Log but don't throw - file might already be deleted
            \Log::warning('Failed to delete file from Google Drive: ' . $e->getMessage());
        } catch (\Exception $e) {
            \Log::error('Error deleting file from Google Drive: ' . $e->getMessage());
        }
    }

    /**
     * Update an existing file with a new PDF
     */
    public function updatePdf(string $oldFileId, UploadedFile $file, string $fileName): string
    {
        // Delete old file
        if ($oldFileId) {
            $this->deleteFile($oldFileId);
        }

        // Upload new file
        return $this->uploadPdf($file, $fileName);
    }
}