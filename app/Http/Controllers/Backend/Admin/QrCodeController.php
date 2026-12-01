<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class QrCodeController extends Controller
{
    public function __construct(protected QrCodeService $qrCodeService) {}

    public function index()
    {
        return view('backend.admin.qr-code.index');
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
            'format' => ['required', 'in:preview,svg,png'],
        ]);

        try {
            if ($validated['format'] === 'png') {
                return response($this->qrCodeService->png($validated['content']), 200, [
                    'Content-Type' => 'image/png',
                    'Content-Disposition' => 'attachment; filename="mbg-qr-code.png"',
                ]);
            }

            $svg = $this->qrCodeService->svg($validated['content']);

            if ($validated['format'] === 'svg') {
                return response($svg, 200, [
                    'Content-Type' => 'image/svg+xml; charset=UTF-8',
                    'Content-Disposition' => 'attachment; filename="mbg-qr-code.svg"',
                ]);
            }

            return view('backend.admin.qr-code.index', [
                'content' => $validated['content'],
                'previewSvg' => $svg,
            ]);
        } catch (\Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'content' => 'This content is too complex to encode as a reliable QR code. Shorten it and try again.',
            ]);
        }
    }
}
