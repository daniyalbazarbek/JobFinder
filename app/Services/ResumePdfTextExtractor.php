<?php

namespace App\Services;

use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ResumePdfTextExtractor
{
    public function extract(string $path): string
    {
        try {
            $result = Process::timeout(15)->run([
                'pdftotext', '-f', '1', '-l', '20', '-enc', 'UTF-8', '-nopgbrk', $path, '-',
            ]);
        } catch (Throwable) {
            throw new RuntimeException('extractor_unavailable');
        }

        if ($result->exitCode() === 127) {
            throw new RuntimeException('extractor_unavailable');
        }

        if ($result->failed()) {
            throw new RuntimeException('pdf_unreadable');
        }

        $text = trim($result->output());

        if ($text === '') {
            throw new RuntimeException('pdf_no_text');
        }

        return Str::limit($text, 24000, '');
    }
}
