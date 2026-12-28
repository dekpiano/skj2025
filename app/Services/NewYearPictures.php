<?php

namespace App\Services;

class NewYearPictures
{
    private RemoteUploadService $remote;

    public function __construct()
    {
        $this->remote = new RemoteUploadService(true);
    }

    // The existing picture column contains either legacy JPEG base64 or a JSON path pair.
    public function store(\GdImage $source): string
    {
        try {
            return $this->savePair($source, false);
        } catch (\Throwable $error) {
            log_message('error', 'New Year remote storage failed; using local files: {reason}', [
                'reason' => $error->getMessage(),
            ]);
            return $this->savePair($source, true);
        }
    }

    private function savePair(\GdImage $source, bool $local): string
    {
        if (!$local && !env('upload.server.token')) {
            throw new \RuntimeException('Missing upload configuration');
        }
        $name = bin2hex(random_bytes(16)) . '.jpg';
        $paths = $local ? ['local' => true] : [];
        $tmp = null;
        try {
            if (!$local) {
                $tmp = tempnam(WRITEPATH, 'skj-');
                if (!$tmp) {
                    throw new \RuntimeException('Cannot create image file');
                }
            }
            foreach (['originals' => 1200, 'thumbnails' => 320] as $folder => $limit) {
                $width = imagesx($source);
                $height = imagesy($source);
                $scale = min(1, $limit / max($width, $height));
                $w = max(1, (int) round($width * $scale));
                $h = max(1, (int) round($height * $scale));
                $image = imagecreatetruecolor($w, $h);
                imagefill($image, 0, 0, imagecolorallocate($image, 255, 255, 255));
                imagecopyresampled($image, $source, 0, 0, 0, 0, $w, $h, $width, $height);
                $destination = $tmp;
                if ($local) {
                    $dir = FCPATH . 'uploads/newyear2570/' . $folder;
                    if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
                        throw new \RuntimeException('Cannot create local image directory');
                    }
                    $paths[$folder] = 'newyear2570/' . $folder . '/' . $name;
                    $destination = $dir . '/' . $name;
                }
                if (!imagejpeg($image, $destination, 83)) {
                    throw new \RuntimeException('Image encoding failed');
                }
                if ($local) {
                    continue;
                }
                $this->uploadChecked($tmp, $folder, $name, $paths);
            }
            return json_encode($paths, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        } catch (\Throwable $e) {
            $this->remove(json_encode($paths));
            throw $e;
        } finally {
            if ($tmp && is_file($tmp)) {
                unlink($tmp);
            }
        }
    }

    private function uploadChecked(string $file, string $folder, string $name, array &$paths): void
    {
        $dir = 'newyear2570/' . $folder;
        $result = $this->remote->uploadLocalFile($file, $dir, $name, 'image/jpeg');
        if ($result['status'] !== 'success') {
            throw new \RuntimeException(sprintf('%s HTTP %d cURL %d', $folder,
                $result['httpStatus'] ?? 0, $result['curlCode'] ?? 0));
        }
        $path = $result['filePath'];
        if (!preg_match('~^' . $dir . '/[\w.-]+\.jpe?g$~iD', $path)) {
            throw new \RuntimeException('Unexpected image path');
        }
        $paths[$folder] = $path;
        $url = $this->remote->getFullUrl($path);
        $check = curl_init($url);
        curl_setopt_array($check, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8,
            CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        ]);
        $bytes = curl_exec($check);
        $status = curl_getinfo($check, CURLINFO_HTTP_CODE);
        $code = curl_errno($check);
        curl_close($check);
        if ($status !== 200 || $bytes !== file_get_contents($file)) {
            throw new \RuntimeException("Verify $folder HTTP $status cURL $code");
        }
    }

    public function syncLocal(string $value): string
    {
        $source = json_decode($value, true);
        if (!is_array($source) || empty($source['local'])) {
            throw new \RuntimeException('รายการนี้ไม่ได้ชี้ไปยังภาพสำรองบน Server หลัก');
        }
        $paths = [];
        $name = bin2hex(random_bytes(16)) . '.jpg';
        try {
            foreach (['originals', 'thumbnails'] as $folder) {
                $path = $source[$folder] ?? '';
                if (!preg_match('~^newyear2570/' . $folder . '/[a-f0-9]{32}\.jpg$~D', $path)) {
                    throw new \RuntimeException("พาธภาพสำรอง $folder ไม่ถูกต้อง");
                }
                $localFile = FCPATH . 'uploads/' . $path;
                if (!is_file($localFile) || !is_readable($localFile)) {
                    throw new \RuntimeException("ไม่พบไฟล์ภาพสำรอง $folder ที่ uploads/$path");
                }
                $this->uploadChecked($localFile, $folder, $name, $paths);
            }
            return json_encode($paths, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        } catch (\Throwable $e) {
            $this->remove(json_encode($paths));
            throw $e;
        }
    }

    public function display(array $row): array
    {
        $value = $row['picture'];
        if (!$value) {
            return $row;
        }
        if ($value[0] !== '{') {
            $row['picture'] = 'data:image/jpeg;base64,' . $value;
            return $row;
        }
        $paths = json_decode($value, true);
        if (!empty($paths['local'])) {
            $row['local'] = true;
            $row['picture'] = base_url('uploads/' . $paths['originals']);
            $row['thumbnail'] = base_url('uploads/' . $paths['thumbnails']);
            return $row;
        }
        $row['picture'] = $this->remote->getFullUrl($paths['originals']);
        $row['thumbnail'] = $this->remote->getFullUrl($paths['thumbnails']);
        return $row;
    }

    public function remove(?string $value): bool
    {
        if (!$value || $value[0] !== '{') {
            return true;
        }
        $ok = true;
        $paths = json_decode($value, true);
        $local = !empty($paths['local']);
        unset($paths['local']);
        foreach ($paths as $path) {
            if ($local) {
                if (!preg_match('~^newyear2570/(originals|thumbnails)/[a-f0-9]{32}\.jpg$~D', $path)) {
                    $ok = false;
                    continue;
                }
                $file = FCPATH . 'uploads/' . $path;
                if (is_file($file) && !@unlink($file)) {
                    $ok = false;
                }
                continue;
            }
            if (!preg_match('~^newyear2570/(originals|thumbnails)/[\w.-]+\.jpe?g$~iD', $path)
                || !$this->remote->deleteFile($path)) {
                log_message('error', 'New Year image cleanup failed: {path}', ['path' => $path]);
                $ok = false;
            }
        }
        return $ok;
    }
}
