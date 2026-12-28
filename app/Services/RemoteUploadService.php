<?php

namespace App\Services;

use Config\Services;
use CodeIgniter\HTTP\Files\UploadedFile;

class RemoteUploadService
{
    protected string $uploadUrl;
    protected string $deleteUrl;
    protected string $token;
    protected string $baseUrl;

    public function __construct(private bool $verifyTls = false)
    {
        $this->uploadUrl = env('upload.server.url') ?: 'https://skj.nsnpao.go.th/upload.php';
        $this->deleteUrl = env('upload.server.delete.url') ?: 'https://skj.nsnpao.go.th/delete.php';
        $this->token     = (string) (env('upload.server.token') ?: 'Dekpiano2025!!');
        $this->baseUrl   = env('upload.server.baseurl') ?: 'https://skj.nsnpao.go.th/uploads/';
    }

    /**
     * Upload an instance of CodeIgniter UploadedFile directly to the remote server.
     *
     * @param UploadedFile $file
     * @param string $remoteSubPath e.g. 'news', 'news/album', 'news/content'
     * @param string|null $desiredFilename Custom filename if specified
     * @return array ['status' => 'success'|'error', 'filename' => ..., 'filePath' => ..., 'fullUrl' => ..., 'message' => ...]
     */
    public function uploadUploadedFile(UploadedFile $file, string $remoteSubPath, ?string $desiredFilename = null): array
    {
        if (! $file->isValid()) {
            return [
                'status'  => 'error',
                'message' => 'ไฟล์ที่อัปโหลดไม่ถูกต้อง: ' . $file->getErrorString() . ' (' . $file->getError() . ')',
            ];
        }

        $filename = $desiredFilename ?: $file->getClientName();
        $tempPath = $file->getTempName();
        $mimeType = $file->getMimeType() ?: 'application/octet-stream';

        return $this->sendMultipartUpload($tempPath, $remoteSubPath, $filename, $mimeType);
    }

    /**
     * Upload a local file located on the server disk directly to the remote server.
     *
     * @param string $localFullPath
     * @param string $remoteSubPath e.g. 'news', 'news/album', 'news/content'
     * @param string $desiredFilename
     * @param string|null $mimeType
     * @return array ['status' => 'success'|'error', 'filename' => ..., 'filePath' => ..., 'fullUrl' => ..., 'message' => ...]
     */
    public function uploadLocalFile(string $localFullPath, string $remoteSubPath, string $desiredFilename, ?string $mimeType = null): array
    {
        if (! file_exists($localFullPath)) {
            return [
                'status'  => 'error',
                'message' => 'ไม่พบไฟล์ในเครื่องที่ระบุ: ' . $localFullPath,
            ];
        }

        $detectedMime = $mimeType ?: (mime_content_type($localFullPath) ?: 'application/octet-stream');
        return $this->sendMultipartUpload($localFullPath, $remoteSubPath, $desiredFilename, $detectedMime);
    }

    /**
     * Delete a file from the remote upload server.
     *
     * @param string $remoteFilePath Relative path (e.g. 'news/sample.jpg') or full URL
     * @return bool
     */
    public function deleteFile(string $remoteFilePath): bool
    {
        if (empty($remoteFilePath)) {
            return true;
        }

        if (preg_match('#^https?://#i', $remoteFilePath)) {
            $base = rtrim($this->baseUrl, '/');
            if (str_starts_with($remoteFilePath, $base)) {
                $remoteFilePath = ltrim(substr($remoteFilePath, strlen($base)), '/');
            } else {
                $remoteFilePath = basename($remoteFilePath);
            }
        }

        $pathParts  = pathinfo($remoteFilePath);
        $remotePath = ($pathParts['dirname'] !== '.' && $pathParts['dirname'] !== '') ? $pathParts['dirname'] : '';
        $filename   = $pathParts['basename'] ?? '';

        if (empty($filename)) {
            return false;
        }

        try {
            $client   = Services::curlrequest();
            $jsonData = json_encode([
                'path'  => $remotePath,
                'files' => [$filename],
            ]);

            $response = $client->setBody($jsonData)->post($this->deleteUrl, [
                'headers'     => [
                    'Content-Type' => 'application/json',
                    'X-Auth-Token' => $this->token,
                ],
                'http_errors' => false,
                'verify'      => $this->verifyTls,
                'timeout'     => 30,
            ]);

            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);

            if ($statusCode === 200 && isset($body['status']) && ($body['status'] === 'success' || $body['status'] === 'partial_success')) {
                return true;
            }

            log_message('warning', "Remote file delete notice ({$remoteFilePath}): " . ($body['message'] ?? "Status {$statusCode}"));
            return false;
        } catch (\Throwable $e) {
            log_message('error', "Remote file delete exception ({$remoteFilePath}): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check connection to the remote upload server.
     *
     * @return array
     */
    public function pingServer(): array
    {
        try {
            $client = Services::curlrequest();
            $pingUrl = $this->uploadUrl . (str_contains($this->uploadUrl, '?') ? '&' : '?') . 'ping=1';
            $response = $client->get($pingUrl, [
                'headers'     => ['X-Auth-Token' => $this->token],
                'http_errors' => false,
                'verify'      => false,
                'timeout'     => 10,
            ]);

            return [
                'status'     => $response->getStatusCode() === 200 ? 'success' : 'warning',
                'statusCode' => $response->getStatusCode(),
                'response'   => trim($response->getBody()),
            ];
        } catch (\Throwable $e) {
            return [
                'status'  => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get the public URL for a given relative remote file path.
     *
     * @param string $remoteFilePath e.g. 'news/sample.jpg'
     * @return string
     */
    public function getFullUrl(string $remoteFilePath): string
    {
        if (empty($remoteFilePath)) {
            return '';
        }
        if (preg_match('#^https?://#i', $remoteFilePath)) {
            return $remoteFilePath;
        }
        return rtrim($this->baseUrl, '/') . '/' . ltrim($remoteFilePath, '/');
    }

    /**
     * Internal helper to send a single direct multipart POST to upload.php.
     */
    protected function sendMultipartUpload(string $localFilePath, string $remoteSubPath, string $filename, string $mimeType): array
    {
        if (empty($this->uploadUrl)) {
            return ['status' => 'error', 'message' => 'Upload server URL is not configured.'];
        }

        try {
            // 1. Try native cURL if available (most reliable for multipart file streams)
            if (function_exists('curl_init') && function_exists('curl_exec')) {
                $curlFile = new \CURLFile($localFilePath, $mimeType, $filename);
                $postData = [
                    'path'             => trim($remoteSubPath, '/'),
                    'filename'         => $filename,
                    'desired_filename' => $filename,
                    'file'             => $curlFile,
                ];

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $this->uploadUrl);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'X-Auth-Token: ' . $this->token,
                ]);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $this->verifyTls);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $this->verifyTls ? 2 : 0);
                curl_setopt($ch, CURLOPT_TIMEOUT, $this->verifyTls ? 10 : 120);
                if ($this->verifyTls) {
                    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 4);
                }

                $rawBody = curl_exec($ch);
                if ($this->verifyTls && $rawBody === false && curl_errno($ch) === CURLE_COULDNT_CONNECT) {
                    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
                    $rawBody = curl_exec($ch);
                }
                $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curlError = curl_error($ch);
                $curlCode = curl_errno($ch);
                curl_close($ch);

                if ($this->verifyTls && $rawBody === false) {
                    return ['status' => 'error', 'curlCode' => $curlCode, 'httpStatus' => $statusCode];
                }

                if ($rawBody !== false) {
                    $body = json_decode((string) $rawBody, true);
                    if ($statusCode === 200 && isset($body['status']) && $body['status'] === 'success') {
                        $savedFilename = $body['filename'] ?? $filename;
                        $relativePath  = trim($remoteSubPath, '/') . '/' . $savedFilename;

                        return [
                            'status'   => 'success',
                            'filename' => $savedFilename,
                            'filePath' => $relativePath,
                            'fullUrl'  => $this->getFullUrl($relativePath),
                        ];
                    }

                    $errorMessage = $body['message'] ?? ("Server Error (Status: {$statusCode}). Response: " . substr(strip_tags((string) $rawBody), 0, 200));
                    log_message('error', "RemoteUploadService native cURL failed for {$filename}: {$errorMessage}");

                    return [
                        'httpStatus' => $statusCode,
                        'status'  => 'error',
                        'message' => "อัปโหลดไฟล์ไปยังเซิร์ฟเวอร์ปลายทางไม่สำเร็จ: {$errorMessage}",
                    ];
                }

                log_message('warning', "Native cURL failed ({$curlError}), falling back to CI4 curlrequest");
            }

            // 2. Fallback via CodeIgniter 4 CURLRequest
            $client = Services::curlrequest();
            $curlFile = new \CURLFile($localFilePath, $mimeType, $filename);

            $postData = [
                'path'             => trim($remoteSubPath, '/'),
                'filename'         => $filename,
                'desired_filename' => $filename,
                'file'             => $curlFile,
            ];

            $headers = [
                'X-Auth-Token' => $this->token,
            ];

            $response = $client->post($this->uploadUrl, [
                'multipart'   => $postData,
                'headers'     => $headers,
                'http_errors' => false,
                'verify'      => $this->verifyTls,
                'timeout'     => 120,
            ]);

            $statusCode = $response->getStatusCode();
            $rawBody    = $response->getBody();
            $body       = json_decode($rawBody, true);

            if ($statusCode === 200 && isset($body['status']) && $body['status'] === 'success') {
                $savedFilename = $body['filename'] ?? $filename;
                $relativePath  = trim($remoteSubPath, '/') . '/' . $savedFilename;

                return [
                    'status'   => 'success',
                    'filename' => $savedFilename,
                    'filePath' => $relativePath,
                    'fullUrl'  => $this->getFullUrl($relativePath),
                ];
            }

            $errorMessage = $body['message'] ?? ("Server Error (Status: {$statusCode}). Response: " . substr(strip_tags($rawBody), 0, 200));
            log_message('error', "RemoteUploadService CI4 curl failed for {$filename}: {$errorMessage}");

            return [
                'status'  => 'error',
                'message' => "อัปโหลดไฟล์ไปยังเซิร์ฟเวอร์ปลายทางไม่สำเร็จ: {$errorMessage}",
            ];
        } catch (\Throwable $e) {
            log_message('error', "RemoteUploadService exception: " . $e->getMessage());
            return [
                'status'  => 'error',
                'message' => 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์อัปโหลด: ' . $e->getMessage(),
            ];
        }
    }
}

