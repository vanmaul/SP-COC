<?php

namespace App\Services;

use App\Models\Attachment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttachmentService
{
    /**
     * Upload a file and create an attachment record.
     *
     * @param UploadedFile $file
     * @param string $attachableType
     * @param int $attachableId
     * @param string|null $description
     * @return Attachment
     */
    public function upload(UploadedFile $file, string $attachableType, int $attachableId, ?string $description = null): Attachment
    {
        // Generate unique filename
        $extension = $file->getClientOriginalExtension();
        $filename = Str::random(40) . '.' . $extension;
        
        // Determine folder based on attachable type
        $folder = $this->getFolderForType($attachableType);
        
        // Store file
        $path = $file->storeAs($folder, $filename, 'public');
        
        // Create attachment record
        return Attachment::create([
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $extension,
            'file_size' => $file->getSize(),
            'attachable_type' => $attachableType,
            'attachable_id' => $attachableId,
            'uploaded_by' => auth()->id(),
            'description' => $description,
        ]);
    }

    /**
     * Upload multiple files.
     *
     * @param array $files
     * @param string $attachableType
     * @param int $attachableId
     * @return array
     */
    public function uploadMultiple(array $files, string $attachableType, int $attachableId): array
    {
        $attachments = [];
        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $attachments[] = $this->upload($file, $attachableType, $attachableId);
            }
        }
        return $attachments;
    }

    /**
     * Delete an attachment.
     *
     * @param Attachment $attachment
     * @return bool
     */
    public function delete(Attachment $attachment): bool
    {
        return $attachment->deleteFile();
    }

    /**
     * Get folder path for attachment type.
     *
     * @param string $type
     * @return string
     */
    private function getFolderForType(string $type): string
    {
        $folders = [
            'App\Models\SuratPermintaan' => 'attachments/surat-permintaan',
            'App\Models\SuratPembelian' => 'attachments/surat-pembelian',
            'App\Models\SuratJalan' => 'attachments/surat-jalan',
            'App\Models\Barang' => 'attachments/barang',
        ];

        return $folders[$type] ?? 'attachments/other';
    }

    /**
     * Validate file.
     *
     * @param UploadedFile $file
     * @param array $allowedExtensions
     * @param int $maxSize (in KB)
     * @return array
     */
    public function validateFile(UploadedFile $file, array $allowedExtensions = [], int $maxSize = 5120): array
    {
        $errors = [];
        
        // Check size (default 5MB)
        if ($file->getSize() > $maxSize * 1024) {
            $errors[] = "File size must not exceed " . ($maxSize / 1024) . "MB";
        }
        
        // Check extension
        if (!empty($allowedExtensions)) {
            $extension = strtolower($file->getClientOriginalExtension());
            if (!in_array($extension, $allowedExtensions)) {
                $errors[] = "File type must be one of: " . implode(', ', $allowedExtensions);
            }
        }
        
        return $errors;
    }
}
