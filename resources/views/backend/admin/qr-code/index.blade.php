@extends('templates.backend.master')

@section('page-title', 'QR Code Generator')
@section('page-link', route('admin.qr-code.index'))

@push('css')
    <style>
        .qr-workspace { align-items: stretch; }
        .qr-panel { height: 100%; }
        .qr-preview {
            min-height: 420px;
            display: grid;
            place-items: center;
            padding: 2rem;
            border: 1px solid var(--bs-border-color);
            border-radius: 14px;
            background: var(--bs-body-bg);
        }
        .qr-preview svg { width: min(100%, 360px); height: auto; display: block; }
        .qr-empty { max-width: 32ch; text-align: center; color: var(--bs-secondary-color); }
        .qr-empty iconify-icon { display: block; margin: 0 auto 1rem; font-size: 3rem; color: #2c5f5d; }
        .qr-actions .btn { min-height: 44px; }
        @media (max-width: 991.98px) { .qr-preview { min-height: 320px; } }
    </style>
@endpush

@section('content')
    <div class="row g-4 qr-workspace">
        <div class="col-lg-6">
            <div class="card qr-panel">
                <div class="card-body p-lg-4">
                    <h5 class="fw-semibold mb-2">Content</h5>
                    <p class="text-body-secondary mb-4">Enter a URL or plain text. The MBG logo is added automatically.</p>

                    <form action="{{ route('admin.qr-code.generate') }}" method="POST">
                        @csrf
                        <label for="content" class="form-label fw-semibold">URL or text</label>
                        <textarea id="content" name="content" rows="9" maxlength="2000"
                            class="form-control @error('content') is-invalid @enderror"
                            placeholder="https://malbaligaleria.com" required>{{ old('content', $content ?? '') }}</textarea>
                        <div class="d-flex justify-content-between mt-2">
                            <span class="form-text">Maximum 2,000 characters.</span>
                            <span class="form-text" id="content-count">0 / 2,000</span>
                        </div>
                        @error('content')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        @error('format')<div class="text-danger small mt-2">{{ $message }}</div>@enderror

                        <div class="d-flex flex-wrap gap-2 mt-4 qr-actions">
                            <button type="submit" name="format" value="preview" class="btn btn-primary">
                                <iconify-icon icon="solar:qr-code-linear" class="me-1"></iconify-icon>Generate preview
                            </button>
                            <button type="submit" name="format" value="svg" class="btn btn-outline-primary" @disabled(empty($previewSvg))>
                                <i class="ti ti-download me-1"></i>Download SVG
                            </button>
                            <button type="submit" name="format" value="png" class="btn btn-outline-primary" @disabled(empty($previewSvg))>
                                <i class="ti ti-download me-1"></i>Download PNG
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card qr-panel">
                <div class="card-body p-lg-4">
                    <h5 class="fw-semibold mb-3">Preview</h5>
                    <div class="qr-preview" aria-live="polite">
                        @if (!empty($previewSvg))
                            {!! $previewSvg !!}
                        @else
                            <div class="qr-empty">
                                <iconify-icon icon="solar:qr-code-linear" aria-hidden="true"></iconify-icon>
                                <p class="mb-0">Your QR code preview will appear here after it is generated.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const content = document.getElementById('content');
            const count = document.getElementById('content-count');
            const updateCount = () => count.textContent = `${content.value.length.toLocaleString()} / 2,000`;
            content.addEventListener('input', updateCount);
            updateCount();
        });
    </script>
@endpush
